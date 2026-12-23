<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Models\MensajeriaModel;
use App\Models\UsuarioModel;
use App\Models\ViajeroModel;

/**
 * Panel del VIAJERO: sus reservas, calendario, cancelacion y calificacion.
 * Integrado del modulo del grupo B y adaptado a nuestro login por roles
 * (usa usuario_id() en lugar de usuarios hardcodeados). Protegido con rol:viajero.
 */
class Cuenta extends BaseController
{
    /** Paises ofrecidos en el perfil (evita valores inventados como "xyz"). */
    private const PAISES = [
        'Chile', 'Argentina', 'Bolivia', 'Brasil', 'Colombia', 'Ecuador', 'Paraguay',
        'Perú', 'Uruguay', 'Venezuela', 'México', 'Estados Unidos', 'Canadá', 'España',
        'Alemania', 'Francia', 'Italia', 'Reino Unido', 'Países Bajos', 'Australia', 'Otro',
    ];

    public function index()
    {
        return redirect()->to(site_url('cuenta/reservas'));
    }

    public function reservas()
    {
        $db        = \Config\Database::connect();
        $viajeroId = (int) usuario_id();
        $filtro    = (string) ($this->request->getGet('estado') ?? 'todas');

        // Cancela las pendientes cuyo plazo de pago ya vencio (estado real sin cron).
        (new \App\Models\ReservaModel())->expirarVencidas();

        $todas = $db->table('reserva r')
            ->select('r.*, o.nombre AS alojamiento, o.unidad_precio, c.nombre AS comuna, p.nombre_fantasia AS anfitrion, p.telefono_contacto AS telefono, e.nombre AS estado_nombre, res.id AS resena_id, res.estrellas, res.comentario AS resena_texto, res.estado_id AS resena_estado_id')
            ->join('oferta o', 'o.id = r.oferta_id')
            ->join('comuna c', 'c.id = o.comuna_id')
            ->join('pyme p', 'p.id = o.pyme_id')
            ->join('estado e', 'e.id = r.estado_id')
            ->join('resena res', "res.reserva_id = r.id AND res.tipo = 'viajero_a_oferta'", 'left')
            ->where('r.viajero_id', $viajeroId)
            ->where('r.estado_id !=', 14) // Ocultar canceladas
            ->orderBy('r.fecha_inicio', 'DESC') // por fecha de la reserva (mas recientes primero)
            ->orderBy('r.id', 'DESC')
            ->get()
            ->getResultArray();

        // Estado del pago (ultimo comprobante) por reserva, para mostrar el CTA correcto.
        $ids = array_map(static fn ($r) => (int) $r['id'], $todas);
        if ($ids !== []) {
            $pagos = [];
            foreach ($db->table('pago pg')->select('pg.reserva_id, e.codigo AS estado')
                ->join('estado e', 'e.id = pg.estado_id', 'left')
                ->whereIn('pg.reserva_id', $ids)->orderBy('pg.id', 'ASC')->get()->getResultArray() as $pg) {
                $pagos[(int) $pg['reserva_id']] = $pg['estado']; // gana el ultimo (mas reciente)
            }
            foreach ($todas as &$r) {
                $r['pago_estado'] = $pagos[(int) $r['id']] ?? null;
            }
            unset($r);
        }

        $filtradas = array_filter($todas, static function ($r) use ($filtro) {
            $est = (int) $r['estado_id'];
            if ($filtro === 'lista') {
                return in_array($est, [11, 13], true);
            }
            if ($filtro === 'pendiente') {
                return in_array($est, [9, 10], true);
            }

            return true;
        });
        // Si el filtro "pendiente" queda vacio, conserva visibles las aprobadas
        // para que el viajero no pierda la reserva al cambiar su estado.
        $mostrarAprobadas = false;
        if ($filtro === 'pendiente' && $filtradas === []) {
            $filtradas = array_filter($todas, static fn ($r) => in_array((int) $r['estado_id'], [11, 13], true));
            $mostrarAprobadas = $filtradas !== [];
        }

        // Paginacion de la lista (el calendario sigue usando todas las reservas).
        $filtradas = array_values($filtradas);
        $porPagina = 10;
        $total     = count($filtradas);
        $paginas   = max(1, (int) ceil($total / $porPagina));
        $pagina    = min($paginas, max(1, (int) $this->request->getGet('page')));
        $visibles  = array_slice($filtradas, ($pagina - 1) * $porPagina, $porPagina);

        return view('cuenta/reservas', [
            'titulo'     => 'Mis Reservas · BioTour',
            'panelBadge' => 'Panel del Viajero',
            'seccion'    => 'reservas',
            'nav'        => $this->nav(),
            'reservas'   => $visibles,
            'todas'      => $todas,
            'filtro'     => $filtro,
            'mostrarAprobadas' => $mostrarAprobadas,
            'eventos'    => $this->eventos($todas),
            'pagina'     => $pagina,
            'paginas'    => $paginas,
            'total'      => $total,
        ]);
    }

    // ---------- Favoritos ----------

    /** Pagina con las ofertas marcadas como favoritas. */
    public function favoritos()
    {
        $ids = (new \App\Models\FavoritoModel())->idsDe((int) usuario_id());
        $ofertas = [];
        if ($ids !== []) {
            [$ofertas] = (new \App\Models\OfertaModel())->buscar(['ids' => $ids], 1, 100);
            // Conserva el orden (favorito mas reciente primero).
            $porId = [];
            foreach ($ofertas as $o) {
                $porId[(int) $o['id']] = $o;
            }
            $ofertas = [];
            foreach ($ids as $id) {
                if (isset($porId[$id])) {
                    $ofertas[] = $porId[$id];
                }
            }
        }

        return view('cuenta/favoritos', [
            'titulo'     => 'Mis Favoritos · BioTour',
            'panelBadge' => 'Panel del Viajero',
            'seccion'    => 'favoritos',
            'nav'        => $this->nav(),
            'ofertas'    => $ofertas,
        ]);
    }

    /** JSON con los ids de oferta favoritas (para marcar los corazones). */
    public function favoritosIds()
    {
        return $this->response->setJSON([
            'ok'  => true,
            'ids' => (new \App\Models\FavoritoModel())->idsDe((int) usuario_id()),
        ]);
    }

    /** Alterna un favorito (AJAX). Devuelve el nuevo estado y un token CSRF fresco. */
    public function favoritosAlternar()
    {
        $ofertaId = (int) $this->request->getPost('oferta_id');
        $modelo   = new \App\Models\FavoritoModel();
        $usuarioId = (int) usuario_id();

        if ($ofertaId <= 0) {
            return $this->response->setStatusCode(400)->setJSON(['ok' => false, 'csrf' => csrf_hash()]);
        }

        $favorito = $modelo->existe($usuarioId, $ofertaId);
        if ($favorito) {
            $modelo->quitar($usuarioId, $ofertaId);
            $favorito = false;
        } else {
            $modelo->agregar($usuarioId, $ofertaId);
            $favorito = true;
        }

        return $this->response->setJSON([
            'ok'       => true,
            'oferta_id'=> $ofertaId,
            'favorito' => $favorito,
            'csrf'     => csrf_hash(),
        ]);
    }

    /** Comprobante imprimible de una reserva propia (vista para guardar como PDF). */
    public function comprobante(string $codigo)
    {
        $db        = \Config\Database::connect();
        $viajeroId = (int) usuario_id();

        $reserva = $db->table('reserva r')
            ->select('r.*, o.nombre AS alojamiento, o.unidad_precio, c.nombre AS comuna, p.nombre_fantasia AS anfitrion, e.nombre AS estado_nombre, e.codigo AS estado_cod')
            ->join('oferta o', 'o.id = r.oferta_id')
            ->join('comuna c', 'c.id = o.comuna_id')
            ->join('pyme p', 'p.id = o.pyme_id')
            ->join('estado e', 'e.id = r.estado_id')
            ->where('r.codigo', $codigo)
            ->where('r.viajero_id', $viajeroId)
            ->get()->getRowArray();

        if (! $reserva) {
            return redirect()->to(site_url('cuenta/reservas'))->with('error', 'No encontramos ese comprobante en tu cuenta.');
        }

        return view('cuenta/comprobante', [
            'titulo'  => 'Comprobante ' . $reserva['codigo'] . ' · BioTour',
            'reserva' => $reserva,
            'viajero' => usuario_actual()['nombre'] ?? '',
        ]);
    }

    /** Pagina de pago de una reserva aprobada: datos bancarios de la pyme + subir comprobante. */
    public function pagar(string $codigo)
    {
        $db        = \Config\Database::connect();
        $viajeroId = (int) usuario_id();

        $reserva = $db->table('reserva r')
            ->select('r.id, r.codigo, r.estado_id, r.monto_total, r.expira_en, o.nombre AS alojamiento, o.pyme_id, p.nombre_fantasia AS anfitrion')
            ->join('oferta o', 'o.id = r.oferta_id')
            ->join('pyme p', 'p.id = o.pyme_id')
            ->where('r.codigo', $codigo)
            ->where('r.viajero_id', $viajeroId)
            ->get()->getRowArray();

        if (! $reserva) {
            return redirect()->to(site_url('cuenta/reservas'))->with('error', 'No encontramos esa reserva en tu cuenta.');
        }
        // El pago se habilita antes de la aprobacion y se bloquea al cambiar el estado.
        if (! in_array((int) $reserva['estado_id'], [9, 10], true)) {
            return redirect()->to(site_url('cuenta/reservas'))->with('error', 'El pago solo está disponible antes de la aprobación.');
        }

        $pago = $db->table('pago pg')->select('e.codigo AS estado, pg.subido_en, pg.motivo_rechazo')
            ->join('estado e', 'e.id = pg.estado_id', 'left')
            ->where('pg.reserva_id', (int) $reserva['id'])
            ->orderBy('pg.id', 'DESC')->get()->getRowArray();

        return view('cuenta/pagar', [
            'titulo'     => 'Pagar reserva ' . $reserva['codigo'] . ' · BioTour',
            'panelBadge' => 'Panel del Viajero',
            'seccion'    => 'reservas',
            'nav'        => $this->nav(),
            'reserva'    => $reserva,
            'pago'       => $pago,
            'cuentas'    => (new \App\Models\CuentaBancariaModel())->dePyme((int) $reserva['pyme_id']),
        ]);
    }

    /** Recibe el comprobante de transferencia del viajero (reserva pendiente, antes de aprobar). */
    public function subirComprobante(string $codigo)
    {
        $db        = \Config\Database::connect();
        $viajeroId = (int) usuario_id();

        $reserva = $db->table('reserva')->where('codigo', $codigo)->where('viajero_id', $viajeroId)->get()->getRowArray();
        if (! $reserva) {
            return redirect()->to(site_url('cuenta/reservas'))->with('error', 'No encontramos esa reserva en tu cuenta.');
        }
        // La misma regla que pagar(): el comprobante solo se sube antes de la aprobacion (tambien por acceso directo).
        if (! in_array((int) $reserva['estado_id'], [9, 10], true)) {
            return redirect()->to(site_url('cuenta/reservas'))->with('error', 'El comprobante solo se puede subir antes de la aprobación.');
        }
        $previo = $db->table('pago')->where('reserva_id', (int) $reserva['id'])->whereIn('estado_id', [15, 16])->get()->getRowArray();
        if ($previo) {
            return redirect()->to(site_url('cuenta/reservas'))->with('error', 'Ya registramos un comprobante para esta reserva.');
        }

        $ruta = subir_imagen($this->request->getFile('comprobante'), 'comprobantes', 3145728, true);
        if (! $ruta) {
            return redirect()->back()->with('error', 'Adjunta una imagen valida del comprobante (JPG, PNG o WEBP, max 3 MB).');
        }

        $hash = @hash_file('sha256', ruta_privada_absoluta($ruta)) ?: str_repeat('0', 64);
        $db->table('pago')->insert([
            'reserva_id'       => (int) $reserva['id'],
            'estado_id'        => 15, // por_validar
            'monto'            => (int) $reserva['monto_total'],
            'comprobante_ruta' => $ruta,
            'comprobante_hash' => $hash,
            'subido_en'        => date('Y-m-d H:i:s'),
        ]);

        // Aviso push al anfitrion (si tiene la app). Nunca rompe el flujo.
        $uid = (int) ($db->table('pyme p')->select('p.usuario_id')->join('oferta o', 'o.pyme_id = p.id')
            ->where('o.id', (int) $reserva['oferta_id'])->get()->getRow('usuario_id') ?? 0);
        if ($uid > 0) {
            (new \App\Libraries\ServicioPush())->enviarAUsuario(
                $uid,
                'Comprobante de pago recibido',
                'Reserva ' . $codigo . ' · revisa y valida el pago',
                ['tipo' => 'pago', 'codigo' => $codigo]
            );
        }

        return redirect()->to(site_url('cuenta/reservas'))
            ->with('exito', 'Comprobante recibido. El anfitrion lo validara y confirmara tu pago.');
    }

    public function cancelar()
    {
        $db        = \Config\Database::connect();
        $codigo    = (string) $this->request->getPost('cancelar_codigo');
        $viajeroId = (int) usuario_id();

        $db->table('reserva')
            ->where('codigo', $codigo)
            ->where('viajero_id', $viajeroId)
            ->whereIn('estado_id', [9, 10])
            ->update(['estado_id' => 14]); // 14 = cancelada

        return redirect()->to(site_url('cuenta/reservas'))
            ->with('exito', "La solicitud {$codigo} fue cancelada correctamente.");
    }

    public function calificar()
    {
        $db         = \Config\Database::connect();
        $viajeroId  = (int) usuario_id();
        $codigo     = trim((string) $this->request->getPost('codigo'));
        $comentario = trim((string) $this->request->getPost('comentario'));

        $rules = [
            'codigo'     => ['label' => 'Código de reserva', 'rules' => 'required|max_length[12]'],
            'estrellas'  => ['label' => 'Calificación', 'rules' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[5]'],
            'comentario' => ['label' => 'Comentario', 'rules' => 'permit_empty|max_length[1000]'],
        ];
        $messages = [
            'estrellas' => [
                'required'              => 'Debes seleccionar una calificación de 1 a 5 estrellas.',
                'greater_than_equal_to' => 'La calificación mínima es 1 estrella.',
                'less_than_equal_to'    => 'La calificación máxima es 5 estrellas.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            return redirect()->back()->withInput()
                ->with('errors', $this->validator->getErrors())
                ->with('error', 'Revisa los campos de tu calificación antes de enviar.');
        }

        $estrellas = (int) $this->request->getPost('estrellas');

        // Solo reservas completadas (13) del viajero actual
        $reserva = $db->table('reserva')
            ->where('codigo', $codigo)
            ->where('viajero_id', $viajeroId)
            ->where('estado_id', 13)
            ->get()
            ->getRowArray();

        if (! $reserva) {
            return redirect()->to(site_url('cuenta/reservas'))
                ->with('error', 'Solo puedes calificar reservas completadas que pertenezcan a tu cuenta.');
        }

        $builderResena = $db->table('resena');
        $existente     = $builderResena
            ->where('reserva_id', $reserva['id'])
            ->where('tipo', 'viajero_a_oferta')
            ->get()
            ->getRowArray();

        if ($existente) {
            $resenaId = (int) $existente['id'];
            $builderResena->where('id', $resenaId)->update([
                'autor_id'     => $viajeroId,
                'estado_id'    => 20, // Pendiente de moderacion
                'estrellas'    => $estrellas,
                'comentario'   => $comentario !== '' ? $comentario : null,
                'revisada_por' => null,
                'revisada_en'  => null,
            ]);
        } else {
            $resenaId = (int) $builderResena->insert([
                'reserva_id' => $reserva['id'],
                'autor_id'   => $viajeroId,
                'tipo'       => 'viajero_a_oferta',
                'estado_id'  => 20,
                'estrellas'  => $estrellas,
                'comentario' => $comentario !== '' ? $comentario : null,
                'creada_en'  => date('Y-m-d H:i:s'),
            ], true);
        }

        // Fotos de la resena (opcional, hasta 3). Se guardan en public (se ven en la ficha).
        $fotos = $this->request->getFileMultiple('fotos');
        $guardadas = 0;
        foreach ($fotos ?? [] as $foto) {
            if ($guardadas >= 3) {
                break;
            }
            if (! $foto || ! $foto->isValid()) {
                continue;
            }
            $ruta = subir_imagen($foto, 'resenas');
            if ($ruta !== null) {
                $db->table('resena_evidencia')->insert(['resena_id' => $resenaId, 'ruta' => $ruta]);
                $guardadas++;
            }
        }

        $extra = $guardadas > 0 ? " con {$guardadas} foto(s)" : '';

        return redirect()->to(site_url('cuenta/reservas'))
            ->with('exito', "Gracias por calificar la reserva {$codigo} con {$estrellas} estrella(s){$extra}. Quedó pendiente de moderación.");
    }

    /** Ficha editable del perfil del viajero. */
    public function perfil()
    {
        $usuarioId     = (int) usuario_id();
        $usuarioModel  = new UsuarioModel();
        $usuario       = $usuarioModel->find($usuarioId);
        $perfil        = (new ViajeroModel())->asegurar($usuarioId);
        $codigoRef     = $usuarioModel->asegurarCodigoReferido($usuarioId);

        return view('cuenta/perfil', [
            'titulo'        => 'Mi perfil · BioTour',
            'panelBadge'    => 'Panel del Viajero',
            'seccion'       => 'perfil',
            'nav'           => $this->nav(),
            'usuario'       => $usuario,
            'perfil'        => $perfil,
            'codigoRef'     => $codigoRef,
            'enlaceRef'     => site_url('registro') . '?ref=' . $codigoRef,
            'totalReferidos' => $usuarioModel->totalReferidos($usuarioId),
            'paises'        => self::PAISES,
        ]);
    }

    public function guardarPerfil()
    {
        $usuarioId = (int) usuario_id();

        $reglas = [
            'nombre'           => 'required|min_length[2]|max_length[100]',
            'apellidos'        => 'permit_empty|max_length[100]',
            'telefono'         => 'permit_empty|max_length[20]',
            'pais'             => 'permit_empty|in_list[' . implode(',', self::PAISES) . ']',
            'ciudad'           => 'permit_empty|max_length[80]|regex_match[/^[\p{L}\s.\x27-]{2,80}$/u]',
            'fecha_nacimiento' => 'permit_empty|valid_date[Y-m-d]',
            'foto'             => 'permit_empty|is_image[foto]|max_size[foto,3072]',
        ];
        $mensajes = [
            'nombre'           => ['required' => 'El nombre es obligatorio.', 'min_length' => 'El nombre es muy corto.', 'max_length' => 'El nombre es demasiado largo.'],
            'apellidos'        => ['max_length' => 'Los apellidos son demasiado largos.'],
            'telefono'         => ['max_length' => 'El teléfono es demasiado largo.'],
            'pais'             => ['in_list' => 'Elige un país de la lista.'],
            'ciudad'           => ['max_length' => 'La ciudad no puede superar 80 caracteres.', 'regex_match' => 'La ciudad solo puede tener letras.'],
            'fecha_nacimiento' => ['valid_date' => 'La fecha de nacimiento no es válida.'],
            'foto'             => ['is_image' => 'La foto debe ser una imagen.', 'max_size' => 'La foto no puede superar 3 MB.'],
        ];
        if (! $this->validate($reglas, $mensajes)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        // El telefono (si viene) debe parecer un numero.
        $telefono = trim((string) $this->request->getPost('telefono'));
        if ($telefono !== '' && ! preg_match('/^[0-9+()\s-]{7,20}$/', $telefono)) {
            return redirect()->back()->withInput()->with('error', 'El teléfono no es válido.');
        }
        // La fecha de nacimiento no puede ser futura ni anterior a 1900.
        $fechaNac = trim((string) $this->request->getPost('fecha_nacimiento'));
        if ($fechaNac !== '' && ($fechaNac > date('Y-m-d') || $fechaNac < '1900-01-01')) {
            return redirect()->back()->withInput()->with('error', 'La fecha de nacimiento no es válida.');
        }

        $usuarioModel = new UsuarioModel();
        $viajeroModel = new ViajeroModel();
        $viajeroModel->asegurar($usuarioId);
        $perfil = $viajeroModel->porUsuario($usuarioId);

        // Sin etiquetas HTML en el nombre que se muestra a los anfitriones.
        $nombre    = trim(strip_tags((string) $this->request->getPost('nombre')));
        $apellidos = trim(strip_tags((string) $this->request->getPost('apellidos')));

        $usuarioModel->update($usuarioId, [
            'nombre'    => $nombre,
            'apellidos' => $apellidos,
            'telefono'  => $telefono ?: null,
        ]);

        // Foto nueva (opcional): reemplaza el avatar actual.
        $nuevaFoto = subir_imagen($this->request->getFile('foto'), 'avatares');

        $viajeroModel->update($perfil['id'], [
            'pais'              => trim((string) $this->request->getPost('pais')) ?: null,
            'ciudad'            => trim((string) $this->request->getPost('ciudad')) ?: null,
            'fecha_nacimiento'  => $fechaNac ?: null,
            'recibir_novedades' => $this->request->getPost('novedades') ? 1 : 0,
            'avatar_ruta'       => $nuevaFoto ?: ($perfil['avatar_ruta'] ?? null),
        ]);

        // Refresca la sesion (nombre y avatar que muestra el panel).
        $u = usuario_actual();
        $u['nombre'] = trim($nombre . ' ' . $apellidos);
        $u['avatar'] = $nuevaFoto ?: ($perfil['avatar_ruta'] ?? null);
        session()->set('usuario', $u);

        return redirect()->to(site_url('cuenta/perfil'))->with('exito', 'Tus datos se actualizaron correctamente.');
    }

    /** Cambia la contrasena del viajero (verifica la actual). */
    public function cambiarPassword()
    {
        $err = (new UsuarioModel())->cambiarPassword(
            (int) usuario_id(),
            (string) $this->request->getPost('password_actual'),
            (string) $this->request->getPost('password_nueva'),
            (string) $this->request->getPost('password_repetir')
        );

        return redirect()->to(site_url('cuenta/perfil'))
            ->with($err ? 'error' : 'exito', $err ?? 'Tu contraseña fue actualizada.');
    }

    // ------------------------------------------------------------------
    // Mensajeria interna con el emprendedor (nunca se expone el telefono)
    // ------------------------------------------------------------------

    public function mensajes()
    {
        return view('cuenta/mensajes', [
            'titulo'        => 'Mensajes · BioTour',
            'panelBadge'    => 'Panel del Viajero',
            'seccion'       => 'mensajes',
            'nav'           => $this->nav(),
            'conversaciones' => (new MensajeriaModel())->conversacionesDeViajero((int) usuario_id()),
            'lado'          => 'viajero',
            'base'          => 'cuenta/mensajes',
            'activaId'      => 0,
            'activa'        => null,
        ]);
    }

    /** Inicia (o retoma) la conversacion con el emprendedor de una oferta. */
    public function iniciarMensaje()
    {
        $ofertaId = (int) $this->request->getPost('oferta_id');
        $oferta   = db_connect()->table('oferta')->select('id, pyme_id, nombre')->where('id', $ofertaId)->get()->getRowArray();
        if (! $oferta) {
            return redirect()->to(site_url('cuenta/reservas'))->with('error', 'No encontramos esa oferta.');
        }
        $id = (new MensajeriaModel())->buscarOcrear((int) usuario_id(), (int) $oferta['pyme_id'], (int) $oferta['id'], (string) $oferta['nombre']);

        return redirect()->to(site_url('cuenta/mensajes/' . $id));
    }

    public function conversacion(int $id)
    {
        $men  = new MensajeriaModel();
        $conv = $men->conversacion($id);
        if (! $conv || (int) $conv['viajero_id'] !== (int) usuario_id()) {
            return redirect()->to(site_url('cuenta/mensajes'))->with('error', 'Esa conversación no está disponible.');
        }
        $men->marcarLeidos($id, (int) usuario_id());
        $pyme = db_connect()->table('pyme')->select('nombre_fantasia')->where('id', (int) $conv['pyme_id'])->get()->getRowArray();

        return view('cuenta/mensajes', [
            'titulo'        => 'Conversación · BioTour',
            'panelBadge'    => 'Panel del Viajero',
            'seccion'       => 'mensajes',
            'nav'           => $this->nav(),
            'conversaciones' => $men->conversacionesDeViajero((int) usuario_id()),
            'lado'          => 'viajero',
            'base'          => 'cuenta/mensajes',
            'activaId'      => $id,
            'activa'        => [
                'titular'      => ($pyme['nombre_fantasia'] ?? 'Emprendedor'),
                'contraparte'  => $conv['asunto'] ?: 'Conversación en BioTour',
                'hilo'         => $men->hilo($id),
                'yo'           => (int) usuario_id(),
                'accionEnviar' => site_url('cuenta/mensajes/' . $id),
            ],
        ]);
    }

    public function enviarMensaje(int $id)
    {
        $men  = new MensajeriaModel();
        $conv = $men->conversacion($id);
        if (! $conv || (int) $conv['viajero_id'] !== (int) usuario_id()) {
            return redirect()->to(site_url('cuenta/mensajes'))->with('error', 'Esa conversación no está disponible.');
        }
        $cuerpo  = trim((string) $this->request->getPost('cuerpo'));
        $adjunto = subir_imagen($this->request->getFile('adjunto'), 'mensajes', 3145728, true);
        if ($cuerpo === '' && $adjunto === null) {
            return redirect()->to(site_url('cuenta/mensajes/' . $id))->with('error', 'Escribe un mensaje o adjunta una foto.');
        }
        if (mb_strlen($cuerpo) > 1000) {
            return redirect()->to(site_url('cuenta/mensajes/' . $id))->with('error', 'El mensaje no puede superar 1000 caracteres.');
        }
        $men->enviar($id, (int) usuario_id(), $cuerpo, $adjunto);

        return redirect()->to(site_url('cuenta/mensajes/' . $id));
    }

    // ------------------------------------------------------------------

    private function nav(): array
    {
        return [
            ['cuenta/reservas', 'Mis reservas', 'calendar-days', 'reservas'],
            ['cuenta/favoritos', 'Favoritos', 'heart', 'favoritos'],
            ['cuenta/mensajes', 'Mensajes', 'message-circle', 'mensajes'],
            ['cuenta/perfil', 'Mi perfil', 'user-round', 'perfil'],
            ['buscar', 'Explorar', 'compass', 'explorar'],
        ];
    }

    /** Mapa dia->evento para el calendario del viajero. */
    private function eventos(array $todas): array
    {
        $eventos = [];
        foreach ($todas as $res) {
            $inicio = strtotime(substr((string) $res['fecha_inicio'], 0, 10) . ' 00:00:00');
            $fin    = strtotime(substr((string) $res['fecha_fin'], 0, 10) . ' 00:00:00');
            if ($inicio === false || $fin === false || $fin < $inicio) {
                continue;
            }
            $esLista = in_array((int) $res['estado_id'], [11, 13], true);
            for ($ts = $inicio; $ts <= $fin; $ts += 86400) {
                $tramo = ($ts === $inicio) ? 'Entrada' : (($ts === $fin) ? 'Salida' : 'Estadía');
                $eventos[date('Y-m-d', $ts)] = [
                    'codigo'       => $res['codigo'],
                    'alojamiento'  => $res['alojamiento'],
                    'nombre_corto' => mb_strimwidth((string) $res['alojamiento'], 0, 16, '…'),
                    'estado'       => $esLista ? 'lista' : 'pendiente',
                    'tramo'        => $tramo,
                    'rango'        => date('d/m/Y', $inicio) . ' al ' . date('d/m/Y', $fin),
                ];
            }
        }

        return $eventos;
    }
}
