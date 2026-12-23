<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoriaModel;
use App\Models\ComunaModel;
use App\Models\EstadoModel;
use App\Models\PlanModel;
use App\Models\PymeModel;
use App\Models\SolicitudPymeModel;
use App\Models\UsuarioModel;

class Pymes extends BaseController
{
    public function index()
    {
        return view('admin/pymes/index', [
            'titulo' => 'Pymes · BioTour Gestión', 'encabezado' => 'Pymes', 'seccion' => 'pymes',
            'pymes'  => (new PymeModel())->listado(),
        ]);
    }

    /** Regiones de Chile (para el formulario de pyme). */
    private const REGIONES = [
        'Arica y Parinacota', 'Tarapaca', 'Antofagasta', 'Atacama', 'Coquimbo', 'Valparaiso',
        'Metropolitana', "O'Higgins", 'Maule', 'Nuble', 'Biobio', 'La Araucania', 'Los Rios',
        'Los Lagos', 'Aysen', 'Magallanes',
    ];

    public function nueva()
    {
        // Prellenado opcional desde una solicitud de alta ("Suma tu negocio").
        $prefill = [];
        $solicitudId = null;
        $desde = (int) $this->request->getGet('desde');
        if ($desde > 0) {
            $sol = (new SolicitudPymeModel())->find($desde);
            if ($sol && $sol['estado'] === 'pendiente') {
                $solicitudId = $desde;
                $prefill = [
                    'nombre_fantasia'    => $sol['nombre_fantasia'],
                    'razon_social'       => $sol['razon_social'],
                    'rut'                => $sol['rut'],
                    'tipo_contribuyente' => $sol['tipo_contribuyente'] ?? 'empresa',
                    'inicio_actividades' => (int) ($sol['inicio_actividades'] ?? 0),
                    'giro'               => $sol['giro'] ?? null,
                    'comprobante_ruta'   => $sol['comprobante_ruta'] ?? null,
                    'persona_tipo'       => $sol['persona_tipo'] ?? 'juridica',
                    'representante_legal' => $sol['representante_legal'] ?? null,
                    'rut_representante'  => $sol['rut_representante'] ?? null,
                    'categoria_id'       => (int) ($sol['categoria_id'] ?? 0),
                    'email'              => $sol['email'],
                    'telefono_contacto'  => $sol['telefono'],
                    'comuna_id'          => (int) ($sol['comuna_id'] ?? 0),
                    'direccion'          => $sol['direccion'] ?? null,
                    'descripcion'        => $sol['descripcion'],
                    'region'             => 'Biobio',
                ];
            }
        }

        return view('admin/pymes/form', [
            'titulo' => 'Nueva pyme', 'encabezado' => 'Nueva pyme', 'seccion' => 'pymes',
            'pyme'   => null, 'comunas' => (new ComunaModel())->todas(),
            'planes' => (new PlanModel())->orderBy('orden')->findAll(),
            'categorias' => (new CategoriaModel())->orderBy('orden', 'ASC')->findAll(),
            'regiones' => self::REGIONES,
            'prefill' => $prefill, 'solicitudId' => $solicitudId,
            'planInicial' => $this->planInicialId(),
        ]);
    }

    /**
     * Valida RUT (si la pyme se formaliza) y telefono. Devuelve el mensaje de
     * error o null si todo esta bien.
     */
    private function errorRutTelefono(bool $formaliza, string $rut, string $telefono): ?string
    {
        if ($formaliza && ! rut_valido($rut)) {
            return 'El RUT "' . trim($rut) . '" no es válido (ej: 76.123.456-0).';
        }
        if (! preg_match('/^[0-9+().\s-]{8,20}$/', $telefono) || preg_match_all('/\d/', $telefono) < 8) {
            return 'El teléfono no es válido. Usa solo números (al menos 8 dígitos).';
        }

        return null;
    }

    /** Plan inicial/basico por defecto: el de menor orden activo (ej. "Emprende", $0 ajustable). */
    private function planInicialId(): ?int
    {
        $p = (new PlanModel())->where('activo', 1)->orderBy('orden', 'ASC')->first();

        return $p ? (int) $p['id'] : null;
    }

    public function crear()
    {
        $reglas = [
            'nombre_fantasia'   => 'required|min_length[2]',
            'email'             => 'required|valid_email|is_unique[usuario.email]',
            'telefono_contacto' => 'required',
            'region'            => 'required',
            'comuna_id'         => 'required|is_natural_no_zero',
            'direccion'         => 'required',
            'descripcion'       => 'required|min_length[10]',
            'logo'              => 'permit_empty|is_image[logo]|max_size[logo,3072]',
        ];
        $mensajes = [
            'nombre_fantasia'   => ['required' => 'El nombre de fantasia es obligatorio.', 'min_length' => 'El nombre es muy corto.'],
            'email'             => ['required' => 'El correo es obligatorio.', 'valid_email' => 'El correo no es válido.', 'is_unique' => 'Ya existe una cuenta con ese correo.'],
            'telefono_contacto' => ['required' => 'El telefono es obligatorio.'],
            'region'            => ['required' => 'Elige la region.'],
            'comuna_id'         => ['required' => 'Elige la comuna.', 'is_natural_no_zero' => 'Elige la comuna.'],
            'direccion'         => ['required' => 'La direccion es obligatoria.'],
            'descripcion'       => ['required' => 'La descripcion es obligatoria.', 'min_length' => 'La descripcion debe tener al menos 10 caracteres.'],
            'logo'              => ['is_image' => 'El logo debe ser una imagen.', 'max_size' => 'El logo no puede superar 3 MB.'],
        ];
        if (! $this->validate($reglas, $mensajes)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        // Validar RUT y telefono ANTES de crear nada (el formulario publico ya lo hace).
        $tipo      = (string) $this->request->getPost('tipo_contribuyente') ?: 'empresa';
        $formaliza = $tipo !== 'no_formalizado';
        $rut       = trim((string) $this->request->getPost('rut'));
        $telefono  = trim((string) $this->request->getPost('telefono_contacto'));
        if ($err = $this->errorRutTelefono($formaliza, $rut, $telefono)) {
            return redirect()->back()->withInput()->with('error', $err);
        }
        $rut = $formaliza ? rut_formatear($rut) : ($rut ?: null);

        $usuarioModel = new UsuarioModel();
        $estadoModel  = new EstadoModel();

        // Crear acceso (cuenta con rol pyme). Contraseña temporal aleatoria.
        $temp = bin2hex(random_bytes(5));
        $usuarioId = $usuarioModel->insert([
            'rol_id'        => $usuarioModel->rolId('pyme'),
            'estado_id'     => $estadoModel->id('usuario', 'activo'),
            'nombre'        => $this->request->getPost('nombre_fantasia'),
            'email'         => strtolower(trim((string) $this->request->getPost('email'))),
            'telefono'      => $this->request->getPost('telefono_contacto'),
            'password_hash' => password_hash($temp, PASSWORD_DEFAULT),
            'creado_en'     => date('Y-m-d H:i:s'),
        ], true);

        $diasTrial = max(0, (int) ajuste('trial_dias', '14'));

        $pymeId = (new PymeModel())->insert([
            'usuario_id'        => $usuarioId,
            'estado_id'         => $estadoModel->id('pyme', 'activa'),
            'comuna_id'         => (int) $this->request->getPost('comuna_id'),
            'plan_id'           => $this->request->getPost('plan_id') ?: $this->planInicialId(),
            'nombre_fantasia'   => $this->request->getPost('nombre_fantasia'),
            'razon_social'      => $this->request->getPost('razon_social') ?: null,
            'rut'               => $rut,
            'tipo_contribuyente' => $tipo,
            'inicio_actividades' => $formaliza ? 1 : 0,
            'giro'              => $this->request->getPost('giro') ?: null,
            'comprobante_ruta'  => $this->request->getPost('comprobante_ruta') ?: null,
            'persona_tipo'      => $this->request->getPost('persona_tipo') === 'natural' ? 'natural' : 'juridica',
            'representante_legal' => $this->request->getPost('representante_legal') ?: null,
            'rut_representante' => $this->request->getPost('rut_representante') ?: null,
            'categoria_id'      => (int) $this->request->getPost('categoria_id') ?: null,
            'trial_fin'         => $diasTrial > 0 ? date('Y-m-d', strtotime("+{$diasTrial} days")) : null,
            'region'            => $this->request->getPost('region'),
            'telefono_contacto' => $this->request->getPost('telefono_contacto'),
            'direccion'         => $this->request->getPost('direccion'),
            'descripcion'       => $this->request->getPost('descripcion'),
            'web'               => $this->request->getPost('web') ?: null,
            'logo_ruta'         => subir_imagen($this->request->getFile('logo'), 'logos'),
            'aprobada_por'      => usuario_id(),
            'aprobada_en'       => date('Y-m-d H:i:s'),
        ], true);

        // La clave temporal NO se escribe en el log (seguridad); se muestra una
        // sola vez al admin en el mensaje de exito para que la comparta con la pyme.
        log_message('info', 'Invitacion pyme creada: ' . strtolower(trim((string) $this->request->getPost('email'))));

        // Si viene de una solicitud de alta, marcarla como aprobada.
        $solicitudId = (int) $this->request->getPost('solicitud_id');
        if ($solicitudId > 0) {
            $sm = new SolicitudPymeModel();
            $sol = $sm->find($solicitudId);
            if ($sol && $sol['estado'] === 'pendiente') {
                $sm->update($solicitudId, [
                    'estado' => 'aprobada', 'revisado_por' => usuario_id(), 'revisado_en' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        return redirect()->to(site_url('admin/pymes'))
            ->with('exito', "Pyme creada. Clave temporal de acceso: {$temp} — compartela con la pyme; no se vuelve a mostrar.");
    }

    public function editar(int $id)
    {
        $pyme = (new PymeModel())->conDetalle($id);
        if (! $pyme) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/pymes/form', [
            'titulo' => 'Editar pyme', 'encabezado' => 'Editar pyme', 'seccion' => 'pymes',
            'pyme'   => $pyme, 'comunas' => (new ComunaModel())->todas(),
            'planes' => (new PlanModel())->orderBy('orden')->findAll(),
            'categorias' => (new CategoriaModel())->orderBy('orden', 'ASC')->findAll(),
            'regiones' => self::REGIONES,
            'calificacion' => (new PymeModel())->calificacion($id),
        ]);
    }

    /** Aplica/levanta la sancion de la pyme (ninguna|amonestada|suspendida|restringida). */
    public function sancionar(int $id)
    {
        $model = new PymeModel();
        if (! $model->find($id)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $sancion = (string) $this->request->getPost('sancion');
        if (! in_array($sancion, ['ninguna', 'amonestada', 'suspendida', 'restringida'], true)) {
            $sancion = 'ninguna';
        }
        $sancionHasta = $sancion === 'ninguna' ? null : ($this->request->getPost('sancion_hasta') ?: null);
        if ($sancionHasta !== null && $sancionHasta < date('Y-m-d')) {
            return redirect()->to(site_url('admin/pymes/' . $id . '/editar'))->with('error', 'La fecha de termino de la sancion no puede estar en el pasado.');
        }
        $model->update($id, [
            'sancion'        => $sancion,
            'sancion_motivo' => $sancion === 'ninguna' ? null : ($this->request->getPost('sancion_motivo') ?: null),
            'sancion_hasta'  => $sancionHasta,
        ]);

        return redirect()->to(site_url('admin/pymes/' . $id . '/editar'))->with('exito', 'Estado de cuenta actualizado.');
    }

    public function actualizar(int $id)
    {
        $model = new PymeModel();
        $tipo      = (string) $this->request->getPost('tipo_contribuyente') ?: 'empresa';
        $formaliza = $tipo !== 'no_formalizado';
        $rut       = trim((string) $this->request->getPost('rut'));
        $telefono  = trim((string) $this->request->getPost('telefono_contacto'));
        if ($err = $this->errorRutTelefono($formaliza, $rut, $telefono)) {
            return redirect()->back()->withInput()->with('error', $err);
        }
        $nombre = trim((string) $this->request->getPost('nombre_fantasia'));
        if (mb_strlen($nombre) < 2) {
            return redirect()->back()->withInput()->with('error', 'El nombre de fantasía es obligatorio.');
        }
        $web = trim((string) $this->request->getPost('web'));
        if ($web !== '' && ! preg_match('#^https?://[^\s]+\.[^\s]+#i', $web)) {
            return redirect()->back()->withInput()->with('error', 'La web debe empezar con http:// o https:// y ser una dirección válida.');
        }
        $comunaId = (int) $this->request->getPost('comuna_id');
        if (\Config\Database::connect()->table('comuna')->where('id', $comunaId)->countAllResults() === 0) {
            return redirect()->back()->withInput()->with('error', 'La comuna seleccionada no es válida.');
        }
        $rut = $formaliza ? rut_formatear($rut) : ($rut ?: null);
        $datos = [
            'nombre_fantasia'   => $nombre,
            'razon_social'      => $this->request->getPost('razon_social') ?: null,
            'rut'               => $rut,
            'tipo_contribuyente' => $tipo,
            'inicio_actividades' => $formaliza ? 1 : 0,
            'giro'              => $this->request->getPost('giro') ?: null,
            'persona_tipo'      => $this->request->getPost('persona_tipo') === 'natural' ? 'natural' : 'juridica',
            'representante_legal' => $this->request->getPost('representante_legal') ?: null,
            'rut_representante' => $this->request->getPost('rut_representante') ?: null,
            'categoria_id'      => (int) $this->request->getPost('categoria_id') ?: null,
            'region'            => $this->request->getPost('region'),
            'telefono_contacto' => $this->request->getPost('telefono_contacto'),
            'direccion'         => $this->request->getPost('direccion'),
            'descripcion'       => $this->request->getPost('descripcion'),
            'web'               => $web ?: null,
            'comuna_id'         => (int) $this->request->getPost('comuna_id'),
            'plan_id'           => $this->request->getPost('plan_id') ?: null,
            'trial_fin'         => $this->request->getPost('trial_fin') ?: null,
        ];
        $logo = subir_imagen($this->request->getFile('logo'), 'logos');
        if ($logo !== null) {
            $datos['logo_ruta'] = $logo;
        }
        $model->update($id, $datos);

        return redirect()->to(site_url('admin/pymes'))->with('exito', 'Pyme actualizada.');
    }

    /**
     * Elimina una pyme SOLO si no tiene historial (sin publicaciones, ventas de
     * plan ni conversaciones). Si lo tiene, no se borra: se desactiva. Borra en
     * transaccion la pyme, sus datos dependientes vacios y su cuenta de acceso.
     */
    public function eliminar(int $id)
    {
        $model = new PymeModel();
        $pyme  = $model->find($id);
        if (! $pyme) {
            return redirect()->to(site_url('admin/pymes'))->with('error', 'Pyme no encontrada.');
        }
        $db       = db_connect();
        $ofertas  = $db->table('oferta')->where('pyme_id', $id)->countAllResults();
        $ventas   = $db->table('venta_plan')->where('pyme_id', $id)->countAllResults();
        $convs    = $db->table('conversacion')->where('pyme_id', $id)->countAllResults();
        if ($ofertas > 0 || $ventas > 0 || $convs > 0) {
            return redirect()->to(site_url('admin/pymes'))
                ->with('error', 'Esta pyme tiene publicaciones, ventas o conversaciones; no se puede borrar. Desactivala en su lugar.');
        }

        $usuarioId = (int) $pyme['usuario_id'];
        $db->transStart();
        $db->table('cuenta_bancaria')->where('pyme_id', $id)->delete();
        $db->table('solicitud_cambio')->where('pyme_id', $id)->delete();
        $model->delete($id);
        if ($usuarioId > 0) {
            (new UsuarioModel())->delete($usuarioId);
        }
        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->to(site_url('admin/pymes'))->with('error', 'No se pudo eliminar la pyme.');
        }

        return redirect()->to(site_url('admin/pymes'))->with('exito', 'Pyme eliminada.');
    }

    /** Activa/desactiva (nunca borra). */
    public function cambiarEstado(int $id)
    {
        $model = new PymeModel();
        $estadoModel = new EstadoModel();
        $pyme = $model->find($id);
        $actual = $estadoModel->find($pyme['estado_id']);
        $nuevo = ($actual['codigo'] ?? '') === 'activa' ? 'inactiva' : 'activa';
        $model->update($id, ['estado_id' => $estadoModel->id('pyme', $nuevo)]);

        return redirect()->to(site_url('admin/pymes'))->with('exito', 'Estado actualizado a ' . $nuevo . '.');
    }

    /**
     * Cumplimiento SII (Ley 21.713 / Resolucion 115): prestadores que declararon
     * NO tener inicio de actividades. Base para la Declaracion Jurada F1966.
     * Con ?csv=1 descarga el listado para informar al SII.
     */
    public function sii()
    {
        $filas = (new PymeModel())
            ->select('pyme.id, pyme.nombre_fantasia, pyme.razon_social, pyme.rut, pyme.tipo_contribuyente, u.creado_en, u.email, u.telefono')
            ->join('usuario u', 'u.id = pyme.usuario_id', 'left')
            ->where('pyme.tipo_contribuyente', 'no_formalizado')
            ->orderBy('pyme.id', 'DESC')
            ->findAll();

        if ($this->request->getGet('csv')) {
            $nombre = 'biotour_f1966_' . date('Y-m-d') . '.csv';
            $salida = fopen('php://temp', 'r+');
            fputcsv($salida, ['ID', 'Nombre fantasia', 'Razon social', 'RUT', 'Tipo', 'Email', 'Telefono', 'Registrado']);
            foreach ($filas as $f) {
                fputcsv($salida, csv_fila_segura([
                    $f['id'], $f['nombre_fantasia'], $f['razon_social'], $f['rut'],
                    $f['tipo_contribuyente'], $f['email'], $f['telefono'], $f['creado_en'],
                ]));
            }
            rewind($salida);
            $csv = stream_get_contents($salida);
            fclose($salida);

            return $this->response
                ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
                ->setHeader('Content-Disposition', 'attachment; filename="' . $nombre . '"')
                ->setBody("\xEF\xBB\xBF" . $csv);
        }

        return view('admin/pymes/sii', [
            'titulo' => 'Cumplimiento SII', 'encabezado' => 'Cumplimiento SII (F1966)', 'seccion' => 'pymes',
            'filas' => $filas,
        ]);
    }

    /** Descarga protegida del comprobante de inicio de actividades de una pyme. */
    public function comprobante(int $id)
    {
        $pyme = (new PymeModel())->find($id);
        $ruta = $pyme['comprobante_ruta'] ?? '';
        if ($ruta === '' || ! is_file(WRITEPATH . $ruta)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->response->download(WRITEPATH . $ruta, null);
    }
}
