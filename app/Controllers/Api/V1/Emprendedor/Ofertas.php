<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1\Emprendedor;

use App\Libraries\ApiTransform;
use App\Libraries\Imagenes\ProcesadorImagen;
use App\Models\EstadoModel;
use App\Models\MediaModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Ofertas (publicaciones) de la pyme en la API v1 (rol pyme). Crear, editar,
 * pausar/activar y subir fotos de las propias publicaciones. Las fotos pasan por
 * el pipeline del proyecto (WebP + miniatura difuminada + marca de agua BioTour).
 */
class Ofertas extends BaseEmprendedor
{
    private const UNIDADES = ['noche', 'persona', 'dia', 'actividad'];

    /** Listado de las publicaciones de la pyme (todas, en cualquier estado). */
    public function index(): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }

        $filas = $this->consulta((int) $pyme['id']);
        $this->adjuntarImagen($filas);

        return $this->exito(ApiTransform::ofertasMias($filas), 200, ['meta' => ['total' => count($filas)]]);
    }

    /** Detalle de una publicacion propia (incluye galeria). */
    public function ver(int $id): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }

        $filas = $this->consulta((int) $pyme['id'], $id);
        if (! $filas) {
            return $this->noEncontrado('Esa publicacion no es de tu emprendimiento.');
        }
        $oferta = $filas[0];

        $salida = ApiTransform::ofertaMia($oferta);
        $salida['imagenes'] = array_values(array_filter(array_map(
            static fn ($m) => ApiTransform::imagenUrl($m['ruta'] ?? null),
            (new MediaModel())->where('oferta_id', $id)->orderBy('orden', 'ASC')->findAll()
        )));
        // Etiquetas (servicios/caracteristicas) actuales, para preseleccionar al editar.
        $salida['etiqueta_ids'] = array_map(
            static fn ($r) => (int) $r['etiqueta_id'],
            \Config\Database::connect()->table('oferta_etiqueta')
                ->select('etiqueta_id')->where('oferta_id', $id)->get()->getResultArray()
        );

        return $this->exito($salida);
    }

    /** Crea una publicacion nueva (estado publicada). Acepta JSON o multipart. */
    public function crear(): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }

        $nombre = trim((string) $this->dato('nombre', ''));
        if ($nombre === '') {
            return $this->validacion(['nombre' => 'Escribe el nombre de la experiencia o alojamiento.']);
        }
        $precio    = (int) $this->dato('precio_base', 0);
        $capacidad = (int) $this->dato('capacidad', 1);
        if ($precio < 1000) {
            return $this->validacion(['precio_base' => 'El precio debe ser al menos $1.000.']);
        }

        $unidad = in_array($this->dato('unidad_precio'), self::UNIDADES, true) ? $this->dato('unidad_precio') : 'noche';
        $db     = \Config\Database::connect();

        $publicada = (new EstadoModel())->id('oferta', 'publicada') ?? 7;
        $slug      = url_title($nombre, '-', true) . '-' . substr(uniqid(), -4);

        $db->table('oferta')->insert([
            'pyme_id'       => (int) $pyme['id'],
            'categoria_id'  => (int) ($this->dato('categoria_id') ?: 14),
            'comuna_id'     => (int) ($this->dato('comuna_id') ?: 11),
            'estado_id'     => $publicada,
            'slug'          => $slug,
            'nombre'        => $nombre,
            'descripcion'   => trim((string) $this->dato('descripcion', '')) ?: 'Experiencia publicada en BioTour.',
            'capacidad'     => max(1, $capacidad),
            'precio_base'   => $precio,
            'unidad_precio' => $unidad,
            'disponible'    => 1,
            'es_ejemplo'    => 0,
            'creado_en'     => date('Y-m-d H:i:s'),
        ]);
        $ofertaId = (int) $db->insertID();

        foreach ((array) $this->dato('etiquetas', []) as $etqId) {
            if ((int) $etqId > 0) {
                $db->table('oferta_etiqueta')->insert(['oferta_id' => $ofertaId, 'etiqueta_id' => (int) $etqId]);
            }
        }

        $subidas = $this->guardarFotos($ofertaId);

        $filas = $this->consulta((int) $pyme['id'], $ofertaId);
        $this->adjuntarImagen($filas);

        return $this->exito([
            'oferta' => $filas ? ApiTransform::ofertaMia($filas[0]) : null,
            'fotos'  => $subidas,
            'mensaje' => 'Publicacion creada. Ya aparece en el buscador.',
        ], 201);
    }

    /** Edita campos de una publicacion propia. */
    public function actualizar(int $id): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }
        if (! $this->consulta((int) $pyme['id'], $id)) {
            return $this->noEncontrado('Esa publicacion no es de tu emprendimiento.');
        }

        $cambios = [];
        if (($v = $this->dato('nombre')) !== null && trim((string) $v) !== '') {
            $cambios['nombre'] = trim((string) $v);
        }
        if (($v = $this->dato('descripcion')) !== null) {
            $cambios['descripcion'] = trim((string) $v);
        }
        if (($v = $this->dato('precio_base')) !== null) {
            if ((int) $v < 1000) {
                return $this->validacion(['precio_base' => 'El precio debe ser al menos $1.000.']);
            }
            $cambios['precio_base'] = (int) $v;
        }
        if (($v = $this->dato('capacidad')) !== null) {
            $cambios['capacidad'] = max(1, (int) $v);
        }
        if (($v = $this->dato('unidad_precio')) !== null && in_array($v, self::UNIDADES, true)) {
            $cambios['unidad_precio'] = $v;
        }
        if (($v = $this->dato('comuna_id')) !== null && (int) $v > 0) {
            $cambios['comuna_id'] = (int) $v;
        }
        if (($v = $this->dato('categoria_id')) !== null && (int) $v > 0) {
            $cambios['categoria_id'] = (int) $v;
        }
        if (($v = $this->dato('disponible')) !== null) {
            $cambios['disponible'] = ($v === true || $v === 1 || $v === '1') ? 1 : 0;
        }

        // Etiquetas (servicios/caracteristicas): si viene el arreglo, se reemplaza el set.
        $etiquetas       = $this->dato('etiquetas');
        $cambiaEtiquetas = is_array($etiquetas);

        if ($cambios === [] && ! $cambiaEtiquetas) {
            return $this->validacion(['cuerpo' => 'No enviaste ningun campo para actualizar.']);
        }

        $db = \Config\Database::connect();
        if ($cambios !== []) {
            $db->table('oferta')->where('id', $id)->update($cambios);
        }
        if ($cambiaEtiquetas) {
            $db->table('oferta_etiqueta')->where('oferta_id', $id)->delete();
            foreach ($etiquetas as $etqId) {
                if ((int) $etqId > 0) {
                    $db->table('oferta_etiqueta')->insert(['oferta_id' => $id, 'etiqueta_id' => (int) $etqId]);
                }
            }
        }

        $filas = $this->consulta((int) $pyme['id'], $id);
        $this->adjuntarImagen($filas);

        return $this->exito(['oferta' => ApiTransform::ofertaMia($filas[0]), 'mensaje' => 'Publicacion actualizada.']);
    }

    /** Sube fotos adicionales a una publicacion propia (multipart: fotos[]). */
    public function fotos(int $id): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }
        if (! $this->consulta((int) $pyme['id'], $id)) {
            return $this->noEncontrado('Esa publicacion no es de tu emprendimiento.');
        }

        $subidas = $this->guardarFotos($id);
        if ($subidas === 0) {
            return $this->validacion(['fotos' => 'No recibimos ninguna foto valida (campo "fotos[]").']);
        }

        return $this->exito(['fotos' => $subidas, 'mensaje' => "Se subieron {$subidas} foto(s)."]);
    }

    /** Pausa (inactiva) una publicacion para que no aparezca en el buscador. */
    public function pausar(int $id): ResponseInterface
    {
        return $this->cambiarEstado($id, 'inactiva', 8, 'Publicacion pausada.');
    }

    /** Reactiva (publica) una publicacion pausada. */
    public function activar(int $id): ResponseInterface
    {
        return $this->cambiarEstado($id, 'publicada', 7, 'Publicacion activada.');
    }

    // ------------------------------------------------------------------

    private function cambiarEstado(int $id, string $codigo, int $porDefecto, string $mensaje): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }
        if (! $this->consulta((int) $pyme['id'], $id)) {
            return $this->noEncontrado('Esa publicacion no es de tu emprendimiento.');
        }

        $estadoId = (new EstadoModel())->id('oferta', $codigo) ?? $porDefecto;
        \Config\Database::connect()->table('oferta')->where('id', $id)->update(['estado_id' => $estadoId]);

        return $this->exito(['id' => $id, 'estado' => $codigo, 'mensaje' => $mensaje]);
    }

    /** Ofertas de la pyme (una o todas) con estado, comuna y categoria. */
    private function consulta(int $pymeId, ?int $id = null): array
    {
        $b = \Config\Database::connect()->table('oferta o')
            ->select('o.*, e.codigo AS estado_cod, e.nombre AS estado_nombre,
                      c.nombre AS comuna, cat.nombre AS categoria')
            ->join('estado e', 'e.id = o.estado_id')
            ->join('comuna c', 'c.id = o.comuna_id', 'left')
            ->join('categoria cat', 'cat.id = o.categoria_id', 'left')
            ->where('o.pyme_id', $pymeId);

        if ($id !== null) {
            $row = $b->where('o.id', $id)->get()->getRowArray();

            return $row ? [$row] : [];
        }

        return $b->orderBy('o.creado_en', 'DESC')->get()->getResultArray();
    }

    /** Adjunta la ruta de la imagen principal (menor orden) a cada fila. */
    private function adjuntarImagen(array &$filas): void
    {
        if ($filas === []) {
            return;
        }
        $ids = array_map(static fn ($o) => (int) $o['id'], $filas);
        $media = \Config\Database::connect()->table('media')
            ->select('oferta_id, ruta, orden')
            ->whereIn('oferta_id', $ids)
            ->where('tipo', 'foto')
            ->orderBy('orden', 'ASC')
            ->get()->getResultArray();

        $principal = [];
        foreach ($media as $m) {
            $oid = (int) $m['oferta_id'];
            if (! isset($principal[$oid])) {
                $principal[$oid] = $m['ruta'];
            }
        }
        foreach ($filas as &$o) {
            $o['imagen_ruta'] = $principal[(int) $o['id']] ?? null;
        }
    }

    /** Procesa y guarda las fotos recibidas (campo multipart fotos[]). */
    private function guardarFotos(int $ofertaId): int
    {
        $cfg   = config('Biotour');
        $proc  = new ProcesadorImagen(WRITEPATH . 'media', $cfg->maxBytesFoto);
        $media = new MediaModel();

        $orden = (int) \Config\Database::connect()->table('media')
            ->selectMax('orden')->where('oferta_id', $ofertaId)->get()->getRow('orden');
        $subidas = 0;

        foreach ((array) $this->request->getFileMultiple('fotos') as $foto) {
            if (! $foto || ! $foto->isValid() || $foto->hasMoved()) {
                continue;
            }
            $res = $proc->procesar($foto, 'ofertas');
            if (! ($res['ok'] ?? false)) {
                continue;
            }
            $media->insert([
                'oferta_id'       => $ofertaId,
                'subido_por'      => (int) $this->usuarioId(),
                'tipo'            => 'foto',
                'ruta'            => $res['ruta'],
                'ruta_webp'       => $res['ruta_webp'],
                'ruta_thumb_blur' => $res['ruta_thumb_blur'],
                'orden'           => ++$orden,
            ]);
            $subidas++;
        }

        return $subidas;
    }
}
