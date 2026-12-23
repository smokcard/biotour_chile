<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Libraries\Imagenes\ProcesadorImagen;
use App\Models\EstadoModel;
use App\Models\MediaModel;
use App\Models\MensajeriaModel;
use App\Models\PymeModel;
use App\Models\ReporteModel;
use App\Models\ResenaModel;
use App\Models\UsuarioModel;

/**
 * Panel del EMPRENDEDOR (anfitrion): reservas recibidas, aprobar/rechazar,
 * calendario y publicar alojamiento. Integrado del modulo del grupo B y
 * adaptado a nuestro login por roles (la pyme sale de usuario_id(), sin login
 * aparte ni ids hardcodeados). Protegido con rol:pyme. Las fotos se suben con
 * nuestro ProcesadorImagen (WebP + miniatura difuminada + marca de agua).
 */
class Emprendedor extends BaseController
{
    public function index()
    {
        return redirect()->to(site_url('emprendedor/reservas'));
    }

    public function reservas()
    {
        $pyme = $this->pyme();
        if (! $pyme) {
            return redirect()->to(site_url('/'))->with('error', 'No encontramos tu pyme.');
        }
        $db     = \Config\Database::connect();
        $pymeId = (int) $pyme['id'];
        $filtro = (string) ($this->request->getGet('estado') ?? 'todas');

        // Cancela las pendientes cuyo plazo de pago ya vencio (estado real sin cron).
        (new \App\Models\ReservaModel())->expirarVencidas();

        $todas = $db->table('reserva r')
            ->select('r.*, o.nombre AS alojamiento, u.nombre AS cli_nombre, u.apellidos AS cli_apellidos, u.telefono AS cli_telefono, u.email AS cli_email, e.nombre AS estado_nombre, res.id AS resena_id, res.estrellas AS resena_estrellas, res.comentario AS resena_comentario, res.estado_id AS resena_estado_id, res.creada_en AS resena_creada_en, eres.nombre AS resena_estado_nombre')
            ->join('oferta o', 'o.id = r.oferta_id')
            ->join('usuario u', 'u.id = r.viajero_id', 'left')
            ->join('estado e', 'e.id = r.estado_id')
            ->join('resena res', "res.reserva_id = r.id AND res.tipo = 'viajero_a_oferta'", 'left')
            ->join('estado eres', 'eres.id = res.estado_id', 'left')
            ->where('o.pyme_id', $pymeId)
            ->orderBy('r.creado_en', 'DESC')
            ->get()
            ->getResultArray();

        $filtradas = array_values(array_filter($todas, static function ($r) use ($filtro) {
            $est = (int) $r['estado_id'];
            if ($filtro === 'pendiente') {
                return in_array($est, [9, 10], true);
            }
            if ($filtro === 'aprobada') {
                return in_array($est, [11, 13], true);
            }
            if ($filtro === 'rechazada') {
                return $est === 14;
            }

            return true;
        }));

        // Paginacion de la lista (el calendario sigue usando todas las reservas).
        $porPagina = 10;
        $total     = count($filtradas);
        $paginas   = max(1, (int) ceil($total / $porPagina));
        $pagina    = min($paginas, max(1, (int) $this->request->getGet('page')));
        $pagina    = $pagina ?: 1;
        $visibles  = array_slice($filtradas, ($pagina - 1) * $porPagina, $porPagina);

        return view('emprendedor/reservas', [
            'titulo'     => 'Panel Emprendedor · BioTour',
            'panelBadge' => 'Panel del Emprendedor',
            'seccion'    => 'reservas',
            'nav'        => $this->nav(),
            'pyme'       => $pyme,
            'reservas'   => $visibles,
            'todas'      => $todas,
            'filtro'     => $filtro,
            'eventos'    => $this->eventos($todas),
            'pagina'     => $pagina,
            'paginas'    => $paginas,
            'total'      => $total,
        ]);
    }

    public function cambiarEstado()
    {
        $pyme = $this->pyme();
        if (! $pyme) {
            return redirect()->to(site_url('/'))->with('error', 'No encontramos tu pyme.');
        }
        $db     = \Config\Database::connect();
        $codigo = (string) $this->request->getPost('codigo_reserva');
        $accion = (string) $this->request->getPost('accion_reserva');

        // Solo reservas de ofertas de ESTA pyme (seguridad)
        $reserva = $db->table('reserva r')
            ->select('r.id, r.estado_id, r.fecha_inicio, r.fecha_fin, r.personas, r.codigo_confirmacion,
                      o.nombre AS oferta, c.nombre AS comuna, u.email AS viajero_email, u.nombre AS viajero_nombre')
            ->join('oferta o', 'o.id = r.oferta_id')
            ->join('comuna c', 'c.id = o.comuna_id', 'left')
            ->join('usuario u', 'u.id = r.viajero_id', 'left')
            ->where('r.codigo', $codigo)
            ->where('o.pyme_id', (int) $pyme['id'])
            ->get()->getRowArray();

        if (! $reserva) {
            return redirect()->to(site_url('emprendedor/reservas'))->with('error', 'Esa reserva no pertenece a tu emprendimiento.');
        }

        // Estados: 9/10 pendiente · 11 aprobada · 13 completada · 14 rechazada.
        $estActual = (int) $reserva['estado_id'];

        if ($accion === 'aprobar') {
            // Solo desde pendiente o rechazada; nunca una ya aprobada o completada.
            if (! in_array($estActual, [9, 10, 14], true)) {
                return redirect()->to(site_url('emprendedor/reservas'))
                    ->with('error', "La reserva {$codigo} no se puede aprobar en su estado actual.");
            }
            $db->table('reserva')->where('id', (int) $reserva['id'])->update([
                'estado_id' => 11, // reservada / aprobada
            ]);

            $this->avisarViajeroConfirmada($reserva, $codigo);

            return redirect()->to(site_url('emprendedor/reservas'))
                ->with('exito', "Reserva {$codigo} aprobada.");
        }

        // Rechazar / anular: solo pendiente o aprobada. Una estadia completada no se deshace.
        if (! in_array($estActual, [9, 10, 11], true)) {
            return redirect()->to(site_url('emprendedor/reservas'))
                ->with('error', "La reserva {$codigo} ya finalizo y no se puede anular.");
        }

        $db->table('reserva')->where('id', (int) $reserva['id'])->update(['estado_id' => 14]); // cancelada/rechazada

        $msg = $estActual === 11 ? "Reserva {$codigo} anulada." : "Reserva {$codigo} rechazada.";

        return redirect()->to(site_url('emprendedor/reservas'))->with('exito', $msg);
    }

    /** Correo de confirmacion al viajero (con enlace a Google Calendar). */
    private function avisarViajeroConfirmada(array $reserva, string $codigo): void
    {
        if (empty($reserva['viajero_email'])) {
            return;
        }

        $calendarUrl = google_calendar_link(
            'Reserva BioTour · ' . ($reserva['oferta'] ?? ''),
            (string) $reserva['fecha_inicio'],
            (string) $reserva['fecha_fin'],
            'Código ' . $codigo . ' · Palabra clave: ' . ($reserva['codigo_confirmacion'] ?? ''),
            (string) ($reserva['comuna'] ?? '')
        );

        (new \App\Libraries\ServicioCorreo())->enviar(
            $reserva['viajero_email'],
            '¡Tu reserva fue confirmada! · BioTour',
            'reserva_confirmada_viajero',
            [
                'viajero'     => $reserva['viajero_nombre'] ?? '',
                'oferta'      => $reserva['oferta'] ?? '',
                'codigo'      => $codigo,
                'fechaInicio' => $reserva['fecha_inicio'],
                'fechaFin'    => $reserva['fecha_fin'],
                'personas'    => (int) $reserva['personas'],
                'palabra'     => $reserva['codigo_confirmacion'] ?? '',
                'calendarUrl' => $calendarUrl,
                'url'         => site_url('cuenta/reservas'),
            ]
        );
    }

    public function publicar()
    {
        $db         = \Config\Database::connect();
        $comunas    = $db->table('comuna')->orderBy('nombre', 'ASC')->get()->getResultArray();
        $categorias = $db->table('categoria')->orderBy('orden', 'ASC')->get()->getResultArray();
        $etiquetas  = $db->table('etiqueta')->orderBy('nombre', 'ASC')->get()->getResultArray();

        return view('emprendedor/publicar', [
            'titulo'     => 'Publicar oferta · BioTour',
            'panelBadge' => 'Panel del Emprendedor',
            'seccion'    => 'publicar',
            'nav'        => $this->nav(),
            'comunas'    => $comunas,
            'categorias' => $categorias,
            'etiquetas'  => $etiquetas,
        ]);
    }

    public function guardarPublicacion()
    {
        $pyme = $this->pyme();
        if (! $pyme) {
            return redirect()->to(site_url('/'))->with('error', 'No encontramos tu pyme.');
        }
        $db        = \Config\Database::connect();
        $pymeId    = (int) $pyme['id'];
        $usuarioId = (int) usuario_id();

        $nombre    = trim(strip_tags((string) $this->request->getPost('nombre_lugar')));
        $capacidad = (int) $this->request->getPost('capacidad');
        $precio    = (int) $this->request->getPost('precio_base');
        $comunaId  = (int) ($this->request->getPost('comuna_id') ?: 11);
        $catId     = (int) ($this->request->getPost('categoria_id') ?: 14);
        $desc      = trim(strip_tags((string) $this->request->getPost('descripcion')));
        $unidad    = (string) $this->request->getPost('unidad_precio');
        $direccion = trim((string) $this->request->getPost('direccion_exacta'));
        // Punto marcado en el mapa (solo si cae dentro de Chile continental).
        $latRaw = trim((string) $this->request->getPost('latitud'));
        $lngRaw = trim((string) $this->request->getPost('longitud'));
        $latOk  = (is_numeric($latRaw) && (float) $latRaw <= -17 && (float) $latRaw >= -56) ? (float) $latRaw : null;
        $lngOk  = (is_numeric($lngRaw) && (float) $lngRaw <= -66 && (float) $lngRaw >= -76) ? (float) $lngRaw : null;
        // Si mandaron coordenadas pero caen fuera de rango, se avisa (no se guardan en silencio).
        if (($latRaw !== '' && $latOk === null) || ($lngRaw !== '' && $lngOk === null)) {
            return redirect()->back()->withInput()->with('error', 'Las coordenadas no son válidas. Marca el punto en el mapa.');
        }

        if (mb_strlen($nombre) < 3 || mb_strlen($nombre) > 120) {
            return redirect()->back()->withInput()->with('error', 'El nombre debe tener entre 3 y 120 caracteres.');
        }
        if (! in_array($unidad, ['noche', 'persona', 'dia', 'actividad'], true)) {
            return redirect()->back()->withInput()->with('error', 'La unidad de precio no es válida.');
        }
        if (mb_strlen($desc) < 10) {
            return redirect()->back()->withInput()->with('error', 'La descripción debe tener al menos 10 caracteres.');
        }
        if (mb_strlen($desc) > 2000) {
            return redirect()->back()->withInput()->with('error', 'La descripción no puede superar 2000 caracteres.');
        }
        if ($capacidad < 1 || $capacidad > 30) {
            return redirect()->back()->withInput()->with('error', 'La capacidad debe estar entre 1 y 30 personas.');
        }
        if ($precio < 1000 || $precio > 10000000) {
            return redirect()->back()->withInput()->with('error', 'El precio debe estar entre $1.000 y $10.000.000.');
        }
        // La comuna y la categoria deben existir (evita el error de llave foranea).
        if ($db->table('comuna')->where('id', $comunaId)->countAllResults() === 0) {
            return redirect()->back()->withInput()->with('error', 'La comuna seleccionada no es válida.');
        }
        if ($db->table('categoria')->where('id', $catId)->countAllResults() === 0) {
            return redirect()->back()->withInput()->with('error', 'La categoría seleccionada no es válida.');
        }

        $publicada = (new EstadoModel())->id('oferta', 'publicada') ?? 7;
        $slug      = url_title($nombre, '-', true) . '-' . substr(uniqid(), -4);

        $db->table('oferta')->insert([
            'pyme_id'       => $pymeId,
            'categoria_id'  => $catId,
            'comuna_id'     => $comunaId,
            'estado_id'     => $publicada,
            'slug'          => $slug,
            'nombre'        => $nombre,
            'descripcion'   => $desc !== '' ? $desc : 'Alojamiento rural publicado en BioTour.',
            'capacidad'     => $capacidad,
            'precio_base'   => $precio,
            'unidad_precio' => $unidad,
            'direccion_exacta' => $direccion !== '' ? $direccion : null,
            'latitud'       => $latOk,
            'longitud'      => $lngOk,
            'es_ejemplo'    => 0,
            'creado_en'     => date('Y-m-d H:i:s'),
        ]);
        $ofertaId = (int) $db->insertID();

        foreach ((array) $this->request->getPost('etiquetas') as $etqId) {
            $db->table('oferta_etiqueta')->insert(['oferta_id' => $ofertaId, 'etiqueta_id' => (int) $etqId]);
        }

        foreach ((array) $this->request->getPost('dias_ocupados') as $fecha) {
            $db->table('disponibilidad')->insert([
                'oferta_id' => $ofertaId, 'fecha' => $fecha,
                'cupos_total' => 1, 'cupos_ocupados' => 1, 'bloqueada' => 1,
            ]);
        }

        // Fotos: pipeline propio (WebP + miniatura difuminada + marca de agua BioTour)
        $cfg       = config('Biotour');
        $proc      = new ProcesadorImagen(WRITEPATH . 'media', $cfg->maxBytesFoto);
        $mediaMod  = new MediaModel();
        $orden     = 0;
        $subidas   = 0;
        foreach ((array) $this->request->getFileMultiple('fotos') as $foto) {
            if (! $foto || ! $foto->isValid() || $foto->hasMoved()) {
                continue;
            }
            $res = $proc->procesar($foto, 'ofertas');
            if (! ($res['ok'] ?? false)) {
                continue;
            }
            $mediaMod->insert([
                'oferta_id'       => $ofertaId,
                'subido_por'      => $usuarioId,
                'tipo'            => 'foto',
                'ruta'            => $res['ruta'],
                'ruta_webp'       => $res['ruta_webp'],
                'ruta_thumb_blur' => $res['ruta_thumb_blur'],
                'orden'           => $orden++,
            ]);
            $subidas++;
        }

        $aviso = $subidas > 0 ? " con {$subidas} foto(s)" : '';

        return redirect()->to(site_url('emprendedor/reservas'))
            ->with('exito', "¡Alojamiento \"{$nombre}\" publicado en BioTour{$aviso}! Ya aparece en el buscador.");
    }

    // ------------------------------------------------------------------
    // Mis publicaciones (editar, pausar/activar)
    // ------------------------------------------------------------------

    public function ofertas()
    {
        $pyme = $this->pyme();
        if (! $pyme) {
            return redirect()->to(site_url('/'))->with('error', 'No encontramos tu pyme.');
        }

        return view('emprendedor/ofertas', [
            'titulo'     => 'Mis publicaciones · BioTour',
            'panelBadge' => 'Panel del Emprendedor',
            'seccion'    => 'ofertas',
            'nav'        => $this->nav(),
            'pyme'       => $pyme,
            'ofertas'    => $this->ofertasDePyme((int) $pyme['id']),
        ]);
    }

    public function editarOferta(int $id)
    {
        $pyme = $this->pyme();
        if (! $pyme) {
            return redirect()->to(site_url('/'))->with('error', 'No encontramos tu pyme.');
        }
        $ofertas = $this->ofertasDePyme((int) $pyme['id'], $id);
        if (! $ofertas) {
            return redirect()->to(site_url('emprendedor/ofertas'))->with('error', 'Esa publicacion no es de tu emprendimiento.');
        }
        $db = \Config\Database::connect();

        return view('emprendedor/oferta_editar', [
            'titulo'     => 'Editar publicacion · BioTour',
            'panelBadge' => 'Panel del Emprendedor',
            'seccion'    => 'ofertas',
            'nav'        => $this->nav(),
            'oferta'     => $ofertas[0],
            'comunas'    => $db->table('comuna')->orderBy('nombre')->get()->getResultArray(),
            'categorias' => $db->table('categoria')->orderBy('orden')->get()->getResultArray(),
        ]);
    }

    public function actualizarOferta(int $id)
    {
        $pyme = $this->pyme();
        if (! $pyme || ! $this->ofertasDePyme((int) $pyme['id'], $id)) {
            return redirect()->to(site_url('emprendedor/ofertas'))->with('error', 'Esa publicacion no es de tu emprendimiento.');
        }
        $r      = $this->request;
        $nombre = trim(strip_tags((string) $r->getPost('nombre')));
        if (mb_strlen($nombre) < 3 || mb_strlen($nombre) > 120) {
            return redirect()->back()->withInput()->with('error', 'El nombre debe tener entre 3 y 120 caracteres.');
        }
        $precio    = (int) $r->getPost('precio_base');
        $capacidad = (int) $r->getPost('capacidad');
        $desc      = trim(strip_tags((string) $r->getPost('descripcion')));
        $unidad    = (string) $r->getPost('unidad_precio');
        if ($capacidad < 1 || $capacidad > 30) {
            return redirect()->back()->withInput()->with('error', 'La capacidad debe estar entre 1 y 30 personas.');
        }
        if (! in_array($unidad, ['noche', 'persona', 'dia', 'actividad'], true)) {
            return redirect()->back()->withInput()->with('error', 'La unidad de precio no es válida.');
        }
        if (mb_strlen($desc) < 10) {
            return redirect()->back()->withInput()->with('error', 'La descripción debe tener al menos 10 caracteres.');
        }
        if (mb_strlen($desc) > 2000) {
            return redirect()->back()->withInput()->with('error', 'La descripción no puede superar 2000 caracteres.');
        }
        if ($precio < 1000 || $precio > 10000000) {
            return redirect()->back()->withInput()->with('error', 'El precio debe estar entre $1.000 y $10.000.000.');
        }
        $comunaId = (int) ($r->getPost('comuna_id') ?: 11);
        $catId    = (int) ($r->getPost('categoria_id') ?: 14);
        // La comuna y la categoria deben existir (evita el error de llave foranea / 500).
        $db = \Config\Database::connect();
        if ($db->table('comuna')->where('id', $comunaId)->countAllResults() === 0) {
            return redirect()->back()->withInput()->with('error', 'La comuna seleccionada no es válida.');
        }
        if ($db->table('categoria')->where('id', $catId)->countAllResults() === 0) {
            return redirect()->back()->withInput()->with('error', 'La categoría seleccionada no es válida.');
        }

        $db->table('oferta')->where('id', $id)->update([
            'nombre'        => $nombre,
            'descripcion'   => $desc,
            'precio_base'   => $precio,
            'capacidad'     => $capacidad,
            'unidad_precio' => $unidad,
            'comuna_id'     => $comunaId,
            'categoria_id'  => $catId,
            'disponible'    => $r->getPost('disponible') ? 1 : 0,
        ]);

        // Fotos nuevas (opcional)
        $this->subirFotosOferta($id);

        return redirect()->to(site_url('emprendedor/ofertas'))->with('exito', "Publicación \"{$nombre}\" actualizada.");
    }

    public function cambiarEstadoOferta(int $id)
    {
        $pyme = $this->pyme();
        if (! $pyme || ! $this->ofertasDePyme((int) $pyme['id'], $id)) {
            return redirect()->to(site_url('emprendedor/ofertas'))->with('error', 'Esa publicacion no es de tu emprendimiento.');
        }
        $accion = (string) $this->request->getPost('accion');
        // Solo se aceptan dos acciones; cualquier otra se rechaza (no se publica por defecto).
        if (! in_array($accion, ['pausar', 'activar'], true)) {
            return redirect()->to(site_url('emprendedor/ofertas'))->with('error', 'Acción no válida.');
        }
        $codigo   = $accion === 'pausar' ? 'inactiva' : 'publicada';
        $estadoId = (new EstadoModel())->id('oferta', $codigo) ?? ($accion === 'pausar' ? 8 : 7);
        \Config\Database::connect()->table('oferta')->where('id', $id)->update(['estado_id' => $estadoId]);

        $msg = $accion === 'pausar' ? 'Publicación pausada: ya no aparece en el buscador.' : 'Publicación activada: ya vuelve a aparecer.';

        return redirect()->to(site_url('emprendedor/ofertas'))->with('exito', $msg);
    }

    // ------------------------------------------------------------------
    // Estadisticas de la pyme
    // ------------------------------------------------------------------

    public function estadisticas()
    {
        $pyme = $this->pyme();
        if (! $pyme) {
            return redirect()->to(site_url('/'))->with('error', 'No encontramos tu pyme.');
        }
        $pymeId = (int) $pyme['id'];
        $rep    = new ReporteModel();
        $db     = \Config\Database::connect();

        $pendientes = (int) $db->table('reserva r')->join('oferta o', 'o.id = r.oferta_id')
            ->where('o.pyme_id', $pymeId)->whereIn('r.estado_id', [9, 10])->countAllResults();

        return view('emprendedor/estadisticas', [
            'titulo'     => 'Estadisticas · BioTour',
            'panelBadge' => 'Panel del Emprendedor',
            'seccion'    => 'estadisticas',
            'nav'        => $this->nav(),
            'pyme'       => $pyme,
            'kpis'       => $rep->kpis($pymeId),
            'ventasMes'  => $rep->ventasPorMes($pymeId),
            'pendientes' => $pendientes,
            'calif'      => (new PymeModel())->calificacion($pymeId),
        ]);
    }

    // ------------------------------------------------------------------
    // Resenas recibidas
    // ------------------------------------------------------------------

    public function resenas()
    {
        $pyme = $this->pyme();
        if (! $pyme) {
            return redirect()->to(site_url('/'))->with('error', 'No encontramos tu pyme.');
        }
        $pymeId = (int) $pyme['id'];

        $resenas = \Config\Database::connect()->table('resena r')
            ->select('r.id, r.estrellas, r.comentario, r.respuesta, r.respuesta_en, r.creada_en, u.nombre AS autor, o.nombre AS oferta, e.codigo AS estado')
            ->join('estado e', 'e.id = r.estado_id')
            ->join('usuario u', 'u.id = r.autor_id')
            ->join('reserva rv', 'rv.id = r.reserva_id')
            ->join('oferta o', 'o.id = rv.oferta_id')
            ->where('o.pyme_id', $pymeId)
            ->where('r.tipo', 'viajero_a_oferta')
            ->where('e.codigo', 'publicada')
            ->orderBy('r.creada_en', 'DESC')
            ->get()->getResultArray();

        return view('emprendedor/resenas', [
            'titulo'     => 'Resenas · BioTour',
            'panelBadge' => 'Panel del Emprendedor',
            'seccion'    => 'resenas',
            'nav'        => $this->nav(),
            'pyme'       => $pyme,
            'resenas'    => $resenas,
            'calif'      => (new PymeModel())->calificacion($pymeId),
        ]);
    }

    /** Ofertas de la pyme (una o todas) con estado, comuna y categoria + imagen principal. */
    private function ofertasDePyme(int $pymeId, ?int $id = null): array
    {
        $db = \Config\Database::connect();
        $b  = $db->table('oferta o')
            ->select('o.*, e.codigo AS estado_cod, e.nombre AS estado_nombre, c.nombre AS comuna, cat.nombre AS categoria')
            ->join('estado e', 'e.id = o.estado_id')
            ->join('comuna c', 'c.id = o.comuna_id', 'left')
            ->join('categoria cat', 'cat.id = o.categoria_id', 'left')
            ->where('o.pyme_id', $pymeId);
        $filas = $id !== null
            ? array_filter([$b->where('o.id', $id)->get()->getRowArray()])
            : $b->orderBy('o.creado_en', 'DESC')->get()->getResultArray();
        $filas = array_values($filas);

        if ($filas !== []) {
            $ids   = array_map(static fn ($o) => (int) $o['id'], $filas);
            $media = $db->table('media')->select('oferta_id, ruta')->whereIn('oferta_id', $ids)
                ->where('tipo', 'foto')->orderBy('orden', 'ASC')->get()->getResultArray();
            $prin = [];
            foreach ($media as $m) {
                $prin[(int) $m['oferta_id']] ??= $m['ruta'];
            }
            foreach ($filas as &$o) {
                $o['imagen'] = isset($prin[(int) $o['id']]) ? site_url('media/ofertas/' . basename($prin[(int) $o['id']])) : null;
            }
        }

        return $filas;
    }

    /** Sube fotos adicionales a una oferta (campo multipart fotos[]). */
    private function subirFotosOferta(int $ofertaId): void
    {
        $cfg   = config('Biotour');
        $proc  = new ProcesadorImagen(WRITEPATH . 'media', $cfg->maxBytesFoto);
        $media = new MediaModel();
        $orden = (int) \Config\Database::connect()->table('media')->selectMax('orden')
            ->where('oferta_id', $ofertaId)->get()->getRow('orden');

        foreach ((array) $this->request->getFileMultiple('fotos') as $foto) {
            if (! $foto || ! $foto->isValid() || $foto->hasMoved()) {
                continue;
            }
            $res = $proc->procesar($foto, 'ofertas');
            if ($res['ok'] ?? false) {
                $media->insert([
                    'oferta_id'       => $ofertaId,
                    'subido_por'      => (int) usuario_id(),
                    'tipo'            => 'foto',
                    'ruta'            => $res['ruta'],
                    'ruta_webp'       => $res['ruta_webp'],
                    'ruta_thumb_blur' => $res['ruta_thumb_blur'],
                    'orden'           => ++$orden,
                ]);
            }
        }
    }

    // ------------------------------------------------------------------
    // Mensajeria interna con los viajeros
    // ------------------------------------------------------------------

    public function mensajes()
    {
        $pyme = $this->pyme();
        if (! $pyme) {
            return redirect()->to(site_url('/'))->with('error', 'No encontramos tu pyme.');
        }

        return view('emprendedor/mensajes', [
            'titulo'        => 'Mensajes · BioTour',
            'panelBadge'    => 'Panel del Emprendedor',
            'seccion'       => 'mensajes',
            'nav'           => $this->nav(),
            'conversaciones' => (new MensajeriaModel())->conversacionesDePyme((int) $pyme['id'], (int) usuario_id()),
            'lado'          => 'pyme',
            'base'          => 'emprendedor/mensajes',
            'activaId'      => 0,
            'activa'        => null,
        ]);
    }

    public function conversacion(int $id)
    {
        $pyme = $this->pyme();
        $men  = new MensajeriaModel();
        $conv = $men->conversacion($id);
        if (! $pyme || ! $conv || (int) $conv['pyme_id'] !== (int) $pyme['id']) {
            return redirect()->to(site_url('emprendedor/mensajes'))->with('error', 'Esa conversación no está disponible.');
        }
        $men->marcarLeidos($id, (int) usuario_id());
        $viajero = db_connect()->table('usuario')->select('nombre, apellidos')->where('id', (int) $conv['viajero_id'])->get()->getRowArray();

        return view('emprendedor/mensajes', [
            'titulo'        => 'Conversación · BioTour',
            'panelBadge'    => 'Panel del Emprendedor',
            'seccion'       => 'mensajes',
            'nav'           => $this->nav(),
            'conversaciones' => $men->conversacionesDePyme((int) $pyme['id'], (int) usuario_id()),
            'lado'          => 'pyme',
            'base'          => 'emprendedor/mensajes',
            'activaId'      => $id,
            'activa'        => [
                'titular'      => trim(($viajero['nombre'] ?? 'Viajero') . ' ' . ($viajero['apellidos'] ?? '')),
                'contraparte'  => $conv['asunto'] ?: 'Conversación en BioTour',
                'hilo'         => $men->hilo($id),
                'yo'           => (int) usuario_id(),
                'accionEnviar' => site_url('emprendedor/mensajes/' . $id),
            ],
        ]);
    }

    public function enviarMensaje(int $id)
    {
        $pyme = $this->pyme();
        $men  = new MensajeriaModel();
        $conv = $men->conversacion($id);
        if (! $pyme || ! $conv || (int) $conv['pyme_id'] !== (int) $pyme['id']) {
            return redirect()->to(site_url('emprendedor/mensajes'))->with('error', 'Esa conversación no está disponible.');
        }
        $cuerpo  = trim((string) $this->request->getPost('cuerpo'));
        $adjunto = subir_imagen($this->request->getFile('adjunto'), 'mensajes', 3145728, true);
        if ($cuerpo === '' && $adjunto === null) {
            return redirect()->to(site_url('emprendedor/mensajes/' . $id))->with('error', 'Escribe un mensaje o adjunta una foto.');
        }
        if (mb_strlen($cuerpo) > 1000) {
            return redirect()->to(site_url('emprendedor/mensajes/' . $id))->with('error', 'El mensaje no puede superar 1000 caracteres.');
        }
        $men->enviar($id, (int) usuario_id(), $cuerpo, $adjunto);

        return redirect()->to(site_url('emprendedor/mensajes/' . $id));
    }

    /** La pyme responde (o edita/borra su respuesta) a una resena recibida. */
    public function responderResena()
    {
        $pyme = $this->pyme();
        if (! $pyme) {
            return redirect()->to(site_url('/'))->with('error', 'No encontramos tu pyme.');
        }
        $resenaId = (int) $this->request->getPost('resena_id');
        $texto    = trim((string) $this->request->getPost('respuesta'));

        // La resena debe pertenecer a una oferta de esta pyme.
        $esSuya = \Config\Database::connect()->table('resena r')
            ->join('reserva rv', 'rv.id = r.reserva_id')
            ->join('oferta o', 'o.id = rv.oferta_id')
            ->where('r.id', $resenaId)
            ->where('o.pyme_id', (int) $pyme['id'])
            ->countAllResults() > 0;
        if (! $esSuya) {
            return redirect()->to(site_url('emprendedor/resenas'))->with('error', 'Esa resena no esta disponible.');
        }
        if (mb_strlen($texto) > 1000) {
            return redirect()->to(site_url('emprendedor/resenas'))->with('error', 'La respuesta es demasiado larga (máximo 1000 caracteres).');
        }
        $quitar = $this->request->getPost('accion') === 'quitar';
        // Solo el boton "Quitar respuesta" (con confirmacion) borra; un texto vacio
        // enviado por error no elimina nada, pide escribir algo.
        if (! $quitar && $texto === '') {
            return redirect()->to(site_url('emprendedor/resenas'))->with('error', 'Escribe una respuesta antes de publicarla.');
        }
        (new ResenaModel())->update($resenaId, [
            'respuesta'    => $quitar ? null : $texto,
            'respuesta_en' => $quitar ? null : date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('emprendedor/resenas'))
            ->with('exito', $quitar ? 'Respuesta eliminada.' : 'Tu respuesta se publicó bajo la reseña.');
    }

    // ------------------------------------------------------------------
    // Mi cuenta (datos de la pyme + contrasena)
    // ------------------------------------------------------------------

    public function perfil()
    {
        $pyme = $this->pyme();
        if (! $pyme) {
            return redirect()->to(site_url('/'))->with('error', 'No encontramos tu pyme.');
        }

        return view('emprendedor/perfil', [
            'titulo'     => 'Mi cuenta · BioTour',
            'panelBadge' => 'Panel del Emprendedor',
            'seccion'    => 'perfil',
            'nav'        => $this->nav(),
            'pyme'       => $pyme,
            'usuario'    => (new UsuarioModel())->find((int) usuario_id()),
            'comunas'    => (new \App\Models\ComunaModel())->todas(),
        ]);
    }

    /** La pyme edita sus propios datos (no los tributarios/legales del admin). */
    public function actualizarPerfil()
    {
        $pyme = $this->pyme();
        if (! $pyme) {
            return redirect()->to(site_url('/'))->with('error', 'No encontramos tu pyme.');
        }
        if (! $this->validate([
            'telefono_contacto' => 'required',
            'direccion'         => 'required|max_length[200]',
            'descripcion'       => 'required|min_length[10]|max_length[2000]',
            'comuna_id'         => 'required|is_natural_no_zero|is_not_unique[comuna.id]',
            'web'               => 'permit_empty|max_length[255]|valid_url_strict',
            'logo'              => 'permit_empty|is_image[logo]|mime_in[logo,image/jpeg,image/png,image/webp]|max_size[logo,3072]',
        ], [
            'telefono_contacto' => ['required' => 'El teléfono es obligatorio.'],
            'direccion'         => ['required' => 'La dirección es obligatoria.', 'max_length' => 'La dirección no puede superar 200 caracteres.'],
            'descripcion'       => ['required' => 'La descripción es obligatoria.', 'min_length' => 'La descripción debe tener al menos 10 caracteres.', 'max_length' => 'La descripción no puede superar 2000 caracteres.'],
            'comuna_id'         => ['required' => 'Elige la comuna.', 'is_natural_no_zero' => 'Elige la comuna.', 'is_not_unique' => 'La comuna seleccionada no es válida.'],
            'web'               => ['valid_url_strict' => 'La web debe empezar con http:// o https://.'],
            'logo'              => ['is_image' => 'El logo debe ser una imagen.', 'mime_in' => 'El logo debe ser JPG, PNG o WebP.', 'max_size' => 'El logo no puede superar 3 MB.'],
        ])) {
            return redirect()->to(site_url('emprendedor/perfil'))->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        // El telefono debe parecer un numero (digitos, +, espacios, guiones, parentesis).
        $telefono = trim((string) $this->request->getPost('telefono_contacto'));
        if (! preg_match('/^[0-9+()\s-]{7,20}$/', $telefono)) {
            return redirect()->to(site_url('emprendedor/perfil'))->withInput()->with('error', 'El teléfono no es válido.');
        }

        // Punto del mapa: solo si cae dentro de Chile continental.
        $latRaw = trim((string) $this->request->getPost('latitud'));
        $lngRaw = trim((string) $this->request->getPost('longitud'));
        $latOk  = (is_numeric($latRaw) && (float) $latRaw <= -17 && (float) $latRaw >= -56) ? (float) $latRaw : null;
        $lngOk  = (is_numeric($lngRaw) && (float) $lngRaw <= -66 && (float) $lngRaw >= -76) ? (float) $lngRaw : null;
        // Si mandaron coordenadas fuera de rango, se avisa (no se dice "guardado" en falso).
        if (($latRaw !== '' && $latOk === null) || ($lngRaw !== '' && $lngOk === null)) {
            return redirect()->to(site_url('emprendedor/perfil'))->withInput()->with('error', 'Las coordenadas no son válidas. Marca el punto en el mapa.');
        }

        $datos = [
            'telefono_contacto' => $telefono,
            'direccion'         => trim((string) $this->request->getPost('direccion')),
            'descripcion'       => trim((string) $this->request->getPost('descripcion')),
            'comuna_id'         => (int) $this->request->getPost('comuna_id'),
            'web'               => trim((string) $this->request->getPost('web')) ?: null,
            'latitud'           => $latOk,
            'longitud'          => $lngOk,
        ];
        $logo = subir_imagen($this->request->getFile('logo'), 'logos');
        if ($logo !== null) {
            $datos['logo_ruta'] = $logo;
        }
        (new PymeModel())->update((int) $pyme['id'], $datos);

        return redirect()->to(site_url('emprendedor/perfil'))->with('exito', 'Los datos de tu negocio se actualizaron.');
    }

    /** Cambia la contrasena de la pyme (verifica la actual). */
    public function cambiarPassword()
    {
        $err = (new UsuarioModel())->cambiarPassword(
            (int) usuario_id(),
            (string) $this->request->getPost('password_actual'),
            (string) $this->request->getPost('password_nueva'),
            (string) $this->request->getPost('password_repetir')
        );

        return redirect()->to(site_url('emprendedor/perfil'))
            ->with($err ? 'error' : 'exito', $err ?? 'Tu contraseña fue actualizada.');
    }

    // ------------------------------------------------------------------

    /** Pyme del usuario en sesion (null si no tiene). */
    private function pyme(): ?array
    {
        return (new PymeModel())->porUsuario((int) usuario_id());
    }

    private function nav(): array
    {
        return [
            ['emprendedor/reservas', 'Reservas', 'calendar-check', 'reservas'],
            ['emprendedor/ofertas', 'Mis publicaciones', 'list', 'ofertas'],
            ['emprendedor/estadisticas', 'Estadísticas', 'bar-chart-3', 'estadisticas'],
            ['emprendedor/resenas', 'Reseñas', 'star', 'resenas'],
            ['emprendedor/mensajes', 'Mensajes', 'message-circle', 'mensajes'],
            ['emprendedor/publicar', 'Publicar', 'plus-square', 'publicar'],
            ['emprendedor/perfil', 'Mi cuenta', 'user-round', 'perfil'],
        ];
    }

    /** Mapa dia->evento para el calendario del anfitrion. */
    private function eventos(array $todas): array
    {
        $eventos = [];
        foreach ($todas as $res) {
            $estId = (int) $res['estado_id'];
            if ($estId === 14) {
                continue;
            }
            $inicio = strtotime(substr((string) $res['fecha_inicio'], 0, 10) . ' 00:00:00');
            $fin    = strtotime(substr((string) $res['fecha_fin'], 0, 10) . ' 00:00:00');
            if ($inicio === false || $fin === false || $fin < $inicio) {
                continue;
            }
            $esAprob = in_array($estId, [11, 13], true);
            $cliente = trim(($res['cli_nombre'] ?? 'Viajero') . ' ' . ($res['cli_apellidos'] ?? ''));
            for ($ts = $inicio; $ts <= $fin; $ts += 86400) {
                $tramo = ($ts === $inicio) ? 'Entrada' : (($ts === $fin) ? 'Salida' : 'Estadía');
                $eventos[date('Y-m-d', $ts)] = [
                    'codigo'       => $res['codigo'],
                    'alojamiento'  => $res['alojamiento'],
                    'cliente'      => $cliente,
                    'nombre_corto' => mb_strimwidth((string) $res['alojamiento'], 0, 16, '…'),
                    'estado'       => $esAprob ? 'aprobada' : 'pendiente',
                    'tramo'        => $tramo,
                    'rango'        => date('d/m/Y', $inicio) . ' al ' . date('d/m/Y', $fin),
                ];
            }
        }

        return $eventos;
    }
}
