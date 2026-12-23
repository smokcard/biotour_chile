<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Models\ConsentimientoModel;
use App\Models\EstadoModel;
use App\Models\UsuarioModel;
use App\Models\ViajeroModel;
use League\OAuth2\Client\Provider\GenericProvider;
use League\OAuth2\Client\Provider\Google;

class Auth extends BaseController
{
    // ---------- Registro ----------
    public function registro()
    {
        if (autenticado()) {
            return redirect()->to(site_url('/'));
        }

        return $this->render('portal/auth/registro', [
            'titulo'          => 'Crear cuenta · BioTour',
            'googleActivo'    => config('Biotour')->googleConfigurado(),
            'facebookActivo'  => config('Biotour')->facebookConfigurado(),
            'redirect'        => $this->request->getGet('redirect'),
            'ref'             => $this->request->getGet('ref'),
        ]);
    }

    public function procesarRegistro()
    {
        $reglas = [
            'nombre'     => 'required|min_length[2]|max_length[100]',
            'apellidos'  => 'required|min_length[2]|max_length[100]',
            'email'      => 'required|valid_email|is_unique[usuario.email]',
            'telefono'   => 'permit_empty|max_length[20]',
            'pais'       => 'required|max_length[60]',
            'password'   => 'required|min_length[8]',
            'password2'  => 'required|matches[password]',
            'consentimiento' => 'required',
            'foto'       => 'permit_empty|is_image[foto]|max_size[foto,3072]',
        ];
        $mensajes = [
            'email'          => ['is_unique' => 'Ya existe una cuenta con ese correo.'],
            'consentimiento' => ['required' => 'Debes aceptar la politica de privacidad.'],
            'password2'      => ['matches' => 'Las contraseñas no coinciden.'],
            'apellidos'      => ['required' => 'Ingresa tus apellidos.'],
            'pais'           => ['required' => 'Selecciona tu pais de origen.'],
        ];
        if (! $this->validate($reglas, $mensajes)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $usuarioModel = new UsuarioModel();
        $estadoModel  = new EstadoModel();

        // Programa de referidos: si llego por el enlace de otro usuario, se registra.
        $refCodigo = (string) $this->request->getPost('ref');
        $referidor = $refCodigo !== '' ? $usuarioModel->porCodigoReferido($refCodigo) : null;

        $id = $usuarioModel->insert([
            'rol_id'        => $usuarioModel->rolId('viajero'),
            'estado_id'     => $estadoModel->id('usuario', 'activo'),
            'nombre'        => trim((string) $this->request->getPost('nombre')),
            'apellidos'     => trim((string) $this->request->getPost('apellidos')),
            'email'         => strtolower(trim((string) $this->request->getPost('email'))),
            'telefono'      => trim((string) $this->request->getPost('telefono')) ?: null,
            'password_hash' => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'referido_por'  => $referidor ? (int) $referidor['id'] : null,
            'creado_en'     => date('Y-m-d H:i:s'),
        ], true);

        // Cada usuario tiene su propio codigo de referido.
        $usuarioModel->asegurarCodigoReferido((int) $id);

        (new ConsentimientoModel())->registrar((int) $id);

        // Perfil del viajero (tabla separada) con los datos del registro.
        $viajeroModel = new ViajeroModel();
        $viajeroModel->asegurar((int) $id);
        $perfil = $viajeroModel->porUsuario((int) $id);
        $viajeroModel->update($perfil['id'], [
            'pais'              => trim((string) $this->request->getPost('pais')) ?: 'Chile',
            'ciudad'            => trim((string) $this->request->getPost('ciudad')) ?: null,
            'fecha_nacimiento'  => $this->request->getPost('fecha_nacimiento') ?: null,
            'avatar_ruta'       => subir_imagen($this->request->getFile('foto'), 'avatares'),
            'recibir_novedades' => $this->request->getPost('novedades') ? 1 : 0,
        ]);

        $this->iniciarSesion($usuarioModel->conRol((int) $id));

        return redirect()->to($this->destino())->with('exito', 'Bienvenido a BioTour.');
    }

    // ---------- Login ----------
    public function login()
    {
        if (autenticado()) {
            return redirect()->to($this->destino());
        }
        $esAdmin = str_starts_with(uri_string(), 'admin');

        return $this->render('portal/auth/login', [
            'titulo'       => 'Iniciar sesión · BioTour',
            'googleActivo' => config('Biotour')->googleConfigurado(),
            'facebookActivo' => config('Biotour')->facebookConfigurado(),
            'redirect'     => $this->request->getGet('redirect'),
            'esAdmin'      => $esAdmin,
        ]);
    }

    public function procesarLogin()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $pass  = (string) $this->request->getPost('password');
        $model = new UsuarioModel();
        $usuario = $model->porEmail($email);

        if ($usuario && $model->estaBloqueado($usuario)) {
            return redirect()->back()->withInput()->with('error', 'Cuenta bloqueada temporalmente por intentos fallidos. Intenta en unos minutos.');
        }

        if (! $usuario || empty($usuario['password_hash']) || ! password_verify($pass, $usuario['password_hash'])) {
            if ($usuario) {
                $model->registrarFallo($usuario);
            }

            return redirect()->back()->withInput()->with('error', 'Correo o contraseña incorrectos.');
        }

        $model->reiniciarIntentos((int) $usuario['id']);

        if ($model->estaInactiva($usuario)) {
            return redirect()->back()->withInput()->with('error', 'Tu cuenta esta desactivada. Contacta a BioTour.');
        }

        // Cuenta suspendida: no permite iniciar sesion hasta la fecha de revision.
        if (($usuario['sancion'] ?? 'ninguna') === 'suspendida'
            && (empty($usuario['sancion_hasta']) || $usuario['sancion_hasta'] >= date('Y-m-d'))) {
            return redirect()->back()->withInput()->with('error', 'Tu cuenta esta suspendida temporalmente. Escribe a BioTour para regularizar tu situacion.');
        }

        $this->iniciarSesion($model->conRol((int) $usuario['id']));

        return redirect()->to($this->destino())->with('exito', 'Sesion iniciada.');
    }

    public function logout()
    {
        $esAdmin = str_starts_with(uri_string(), 'admin');
        session()->remove('usuario');
        session()->regenerate(true);

        return redirect()->to($esAdmin ? site_url('admin/login') : site_url('/'))->with('exito', 'Sesion cerrada.');
    }

    // ---------- Recuperacion de contraseña ----------
    public function recuperar()
    {
        return $this->render('portal/auth/recuperar', ['titulo' => 'Recuperar contraseña · BioTour']);
    }

    public function procesarRecuperar()
    {
        $email = strtolower(trim((string) $this->request->getPost('email')));
        $model = new UsuarioModel();
        $usuario = $model->porEmail($email);
        if ($usuario) {
            $token = bin2hex(random_bytes(32));
            $model->update($usuario['id'], [
                'token_recuperacion' => $token,
                'token_expira'       => date('Y-m-d H:i:s', time() + 3600),
            ]);
            $enlace = site_url('restablecer/' . $token);
            // Envia el correo real si hay SMTP configurado; si no, lo registra en el log.
            (new \App\Libraries\ServicioCorreo())->enviar(
                $email,
                'Restablecer tu contraseña · BioTour',
                'recuperar_password',
                ['url' => $enlace]
            );
            log_message('info', 'Recuperacion para ' . $email . ': ' . $enlace);
        }

        // Respuesta identica exista o no el correo (no revelar cuentas)
        return redirect()->to(site_url('recuperar'))->with('exito', 'Si el correo existe, enviaremos instrucciones para restablecer la contraseña.');
    }

    public function restablecer(string $token)
    {
        $usuario = (new UsuarioModel())->where('token_recuperacion', $token)->first();
        if (! $usuario || strtotime($usuario['token_expira'] ?? '2000-01-01') < time()) {
            return redirect()->to(site_url('recuperar'))->with('error', 'El enlace no es valido o expiro.');
        }

        return $this->render('portal/auth/restablecer', ['titulo' => 'Nueva contraseña · BioTour', 'token' => $token]);
    }

    public function procesarRestablecer(string $token)
    {
        $model = new UsuarioModel();
        $usuario = $model->where('token_recuperacion', $token)->first();
        if (! $usuario || strtotime($usuario['token_expira'] ?? '2000-01-01') < time()) {
            return redirect()->to(site_url('recuperar'))->with('error', 'El enlace no es valido o expiro.');
        }
        if (! $this->validate(['password' => 'required|min_length[8]', 'password2' => 'required|matches[password]'])) {
            return redirect()->back()->with('error', 'La contraseña debe tener al menos 8 caracteres y coincidir.');
        }
        $model->update($usuario['id'], [
            'password_hash'      => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'token_recuperacion' => null,
            'token_expira'       => null,
        ]);

        return redirect()->to(site_url('login'))->with('exito', 'Contraseña actualizada. Ya puedes iniciar sesion.');
    }

    // ---------- Google OAuth 2.0 ----------
    public function google()
    {
        $cfg = config('Biotour');
        if (! $cfg->googleConfigurado()) {
            return redirect()->to(site_url('login'))->with('error', 'El inicio con Google no esta configurado.');
        }
        $provider = $this->googleProvider();
        session()->set('oauth_redirect', $this->request->getGet('redirect'));
        $url = $provider->getAuthorizationUrl(['scope' => ['openid', 'email', 'profile']]);
        session()->set('oauth2state', $provider->getState());

        return redirect()->to($url);
    }

    public function googleCallback()
    {
        $cfg = config('Biotour');
        if (! $cfg->googleConfigurado()) {
            return redirect()->to(site_url('login'));
        }
        $estado = $this->request->getGet('state');
        if (! $estado || $estado !== session('oauth2state')) {
            session()->remove('oauth2state');

            return redirect()->to(site_url('login'))->with('error', 'Validacion de seguridad fallida. Intenta de nuevo.');
        }

        try {
            $provider = $this->googleProvider();
            $token = $provider->getAccessToken('authorization_code', ['code' => $this->request->getGet('code')]);
            $g = $provider->getResourceOwner($token)->toArray();
        } catch (\Throwable $e) {
            log_message('error', 'Google OAuth: ' . $e->getMessage());

            return redirect()->to(site_url('login'))->with('error', 'No se pudo iniciar con Google.');
        }

        $model = new UsuarioModel();
        $estadoModel = new EstadoModel();
        $usuario = $model->porGoogleId($g['sub'] ?? '') ?? $model->porEmail(strtolower($g['email'] ?? ''));

        if (! $usuario) {
            // Google (scope profile) entrega: given_name, family_name, name, email, picture.
            $partes = preg_split('/\s+/', trim((string) ($g['name'] ?? '')), 2) ?: [];
            $nombre    = $g['given_name']  ?? ($partes[0] ?? 'Usuario');
            $apellidos = $g['family_name'] ?? ($partes[1] ?? '');
            $id = $model->insert([
                'rol_id'    => $model->rolId('viajero'),
                'estado_id' => $estadoModel->id('usuario', 'activo'),
                'nombre'    => $nombre,
                'apellidos' => $apellidos,
                'email'     => strtolower($g['email'] ?? ('google_' . ($g['sub'] ?? '') . '@sin-correo.local')),
                'google_id' => $g['sub'] ?? null,
                'creado_en' => date('Y-m-d H:i:s'),
            ], true);
            (new ConsentimientoModel())->registrar((int) $id);
            // Perfil de viajero con la foto de Google (URL) y pais por defecto.
            $viajeroModel = new ViajeroModel();
            $viajeroModel->asegurar((int) $id);
            $perfil = $viajeroModel->porUsuario((int) $id);
            $viajeroModel->update($perfil['id'], [
                'avatar_ruta' => $g['picture'] ?? null, // URL de Google (se muestra tal cual)
                'pais'        => 'Chile',
            ]);
            $usuario = $model->find($id);
        } elseif (empty($usuario['google_id']) && ! empty($g['sub'])) {
            $model->update($usuario['id'], ['google_id' => $g['sub']]);
        }

        $this->iniciarSesion($model->conRol((int) $usuario['id']));
        $redir = session('oauth_redirect');
        session()->remove('oauth_redirect');

        return redirect()->to($redir ? site_url(ltrim($redir, '/')) : site_url('/'))->with('exito', 'Sesion iniciada con Google.');
    }

    // ---------- Facebook Login ----------
    public function facebook()
    {
        $cfg = config('Biotour');
        if (! $cfg->facebookConfigurado()) {
            return redirect()->to(site_url('login'))->with('error', 'El inicio con Facebook no esta configurado.');
        }
        $provider = $this->facebookProvider();
        session()->set('oauth_redirect', $this->request->getGet('redirect'));
        $url = $provider->getAuthorizationUrl();
        session()->set('oauth2state', $provider->getState());

        return redirect()->to($url);
    }

    public function facebookCallback()
    {
        $cfg = config('Biotour');
        if (! $cfg->facebookConfigurado()) {
            return redirect()->to(site_url('login'));
        }
        $estado = $this->request->getGet('state');
        if (! $estado || $estado !== session('oauth2state')) {
            session()->remove('oauth2state');

            return redirect()->to(site_url('login'))->with('error', 'Validacion de seguridad fallida. Intenta de nuevo.');
        }

        try {
            $provider = $this->facebookProvider();
            $token = $provider->getAccessToken('authorization_code', ['code' => $this->request->getGet('code')]);
            $f = $provider->getResourceOwner($token)->toArray();
        } catch (\Throwable $e) {
            log_message('error', 'Facebook OAuth: ' . $e->getMessage());

            return redirect()->to(site_url('login'))->with('error', 'No se pudo iniciar con Facebook.');
        }

        $model = new UsuarioModel();
        $estadoModel = new EstadoModel();
        $fbId  = (string) ($f['id'] ?? '');
        $email = strtolower((string) ($f['email'] ?? ''));
        $usuario = ($fbId !== '' ? $model->porFacebookId($fbId) : null) ?? ($email !== '' ? $model->porEmail($email) : null);

        if (! $usuario) {
            // Facebook (public_profile) entrega: id, name, first_name, last_name, picture; email con el permiso email.
            $id = $model->insert([
                'rol_id'      => $model->rolId('viajero'),
                'estado_id'   => $estadoModel->id('usuario', 'activo'),
                'nombre'      => $f['first_name'] ?? ($f['name'] ?? 'Usuario'),
                'apellidos'   => $f['last_name'] ?? '',
                'email'       => $email ?: ('facebook_' . $fbId . '@sin-correo.local'),
                'facebook_id' => $fbId ?: null,
                'creado_en'   => date('Y-m-d H:i:s'),
            ], true);
            (new ConsentimientoModel())->registrar((int) $id);
            $viajeroModel = new ViajeroModel();
            $viajeroModel->asegurar((int) $id);
            $perfil = $viajeroModel->porUsuario((int) $id);
            $viajeroModel->update($perfil['id'], [
                'avatar_ruta' => $f['picture']['data']['url'] ?? null, // URL de Facebook (se muestra tal cual)
                'pais'        => 'Chile',
            ]);
            $usuario = $model->find($id);
        } elseif (empty($usuario['facebook_id']) && $fbId !== '') {
            $model->update($usuario['id'], ['facebook_id' => $fbId]);
        }

        $this->iniciarSesion($model->conRol((int) $usuario['id']));
        $redir = session('oauth_redirect');
        session()->remove('oauth_redirect');

        return redirect()->to($redir ? site_url(ltrim($redir, '/')) : site_url('/'))->with('exito', 'Sesion iniciada con Facebook.');
    }

    // ---------- Helpers ----------
    private function facebookProvider(): GenericProvider
    {
        $cfg = config('Biotour');

        return new GenericProvider([
            'clientId'                => $cfg->facebookClientId,
            'clientSecret'            => $cfg->facebookClientSecret,
            'redirectUri'             => $cfg->facebookRedirectUri,
            'urlAuthorize'            => 'https://www.facebook.com/v19.0/dialog/oauth',
            'urlAccessToken'          => 'https://graph.facebook.com/v19.0/oauth/access_token',
            'urlResourceOwnerDetails' => 'https://graph.facebook.com/v19.0/me?fields=id,name,first_name,last_name,email,picture.type(large)',
            'scopes'                  => ['email', 'public_profile'],
            'scopeSeparator'          => ',',
        ]);
    }

    private function googleProvider(): Google
    {
        $cfg = config('Biotour');

        return new Google([
            'clientId'     => $cfg->googleClientId,
            'clientSecret' => $cfg->googleClientSecret,
            'redirectUri'  => $cfg->googleRedirectUri,
        ]);
    }

    private function iniciarSesion(array $usuario): void
    {
        // Avatar del viajero (sube de Google/Facebook o del perfil) para el panel.
        $avatar = null;
        if (($usuario['rol'] ?? '') === 'viajero') {
            $perfil = (new ViajeroModel())->porUsuario((int) $usuario['id']);
            $avatar = $perfil['avatar_ruta'] ?? null;
        }

        session()->regenerate(true); // regeneracion de sesion al autenticar
        session()->set('usuario', [
            'id'     => (int) $usuario['id'],
            'nombre' => trim(($usuario['nombre'] ?? '') . ' ' . ($usuario['apellidos'] ?? '')),
            'email'  => $usuario['email'],
            'rol'    => $usuario['rol'],
            'avatar' => $avatar,
        ]);
    }

    private function destino(): string
    {
        $redir = $this->request->getPost('redirect') ?: $this->request->getGet('redirect');
        if ($redir) {
            return site_url(ltrim((string) $redir, '/'));
        }

        if (es_rol('administradora')) {
            return site_url('admin');
        }
        if (es_rol('pyme')) {
            return site_url('emprendedor/reservas');
        }
        if (es_rol('viajero')) {
            return site_url('cuenta/reservas');
        }

        return site_url('/');
    }
}
