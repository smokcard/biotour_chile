<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class OfertaModel extends Model
{
    protected $table         = 'oferta';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'pyme_id', 'categoria_id', 'comuna_id', 'estado_id', 'slug', 'nombre', 'descripcion',
        'capacidad', 'precio_base', 'unidad_precio', 'latitud', 'longitud', 'direccion_exacta',
        'disponible', 'politica_cancelacion', 'es_ejemplo', 'creado_en',
    ];

    /** Consulta base con join de comuna, categoria, estado y rating. */
    private function baseConsulta()
    {
        $b = $this->db->table('oferta o')
            ->select('o.*, c.nombre AS comuna, c.slug AS comuna_slug, cat.nombre AS categoria, cat.slug AS categoria_slug, cat.icono AS categoria_icono, est.codigo AS estado')
            ->join('comuna c', 'c.id = o.comuna_id')
            ->join('categoria cat', 'cat.id = o.categoria_id')
            ->join('estado est', 'est.id = o.estado_id')
            // Oculta en el portal las ofertas de pymes suspendidas o restringidas.
            ->join('pyme pys', 'pys.id = o.pyme_id', 'left')
            ->where("(pys.sancion IS NULL OR pys.sancion NOT IN ('suspendida','restringida'))", null, false);

        // Modo pre-produccion: oculta las ofertas de ejemplo si el admin lo activa.
        if (ajuste('ocultar_ejemplos', '0') === '1') {
            $b->where('o.es_ejemplo', 0);
        }

        return $b;
    }

    /**
     * Busca ofertas publicadas con filtros. Devuelve [datos, total].
     *
     * @param array $f categoria, comuna, precio_min, precio_max, personas, etiqueta, texto, orden, ids
     */
    public function buscar(array $f = [], int $pagina = 1, int $porPagina = 9): array
    {
        $b = $this->baseConsulta()->where('est.codigo', 'publicada');

        if (! empty($f['categoria'])) {
            $b->where('cat.slug', $f['categoria']);
        }
        if (! empty($f['comuna'])) {
            $b->where('c.slug', $f['comuna']);
        }
        if (! empty($f['precio_min'])) {
            $b->where('o.precio_base >=', (int) $f['precio_min']);
        }
        if (! empty($f['precio_max'])) {
            $b->where('o.precio_base <=', (int) $f['precio_max']);
        }
        if (! empty($f['personas'])) {
            $b->where('o.capacidad >=', (int) $f['personas']);
        }
        if (! empty($f['texto'])) {
            $b->groupStart()->like('o.nombre', $f['texto'])->orLike('o.descripcion', $f['texto'])->groupEnd();
        }
        if (! empty($f['etiqueta'])) {
            $b->join('oferta_etiqueta oe', 'oe.oferta_id = o.id')
              ->join('etiqueta et', 'et.id = oe.etiqueta_id')
              ->where('et.nombre', $f['etiqueta']);
        }
        if (isset($f['ids']) && is_array($f['ids'])) {
            if ($f['ids'] === []) {
                return [[], 0];
            }
            $b->whereIn('o.id', $f['ids']);
        }

        // Total antes de paginar
        $total = (clone $b)->countAllResults(false);

        // Orden
        switch ($f['orden'] ?? 'relevancia') {
            case 'precio_asc':  $b->orderBy('o.precio_base', 'ASC'); break;
            case 'precio_desc': $b->orderBy('o.precio_base', 'DESC'); break;
            case 'cercania':
                if (isset($f['lat'], $f['lng'])) {
                    $b->orderBy('distancia_km', 'ASC');
                }
                break;
            default: $b->orderBy('o.creado_en', 'DESC');
        }

        $b->limit($porPagina, max(0, ($pagina - 1) * $porPagina));
        $datos = $b->get()->getResultArray();
        $this->adjuntarMedia($datos);

        return [$datos, $total];
    }

    /** Ordena por cercania (Haversine en SQL). La ubicacion no se almacena. */
    public function cercaDe(float $lat, float $lng, int $limite = 12): array
    {
        // Haversine: 6371 km. Compatible con SQLite y MySQL (funciones estandar).
        $expr = '(6371 * acos( cos(radians(' . $lat . ')) * cos(radians(o.latitud)) * '
            . 'cos(radians(o.longitud) - radians(' . $lng . ')) + '
            . 'sin(radians(' . $lat . ')) * sin(radians(o.latitud)) ))';
        $b = $this->baseConsulta()
            ->select($expr . ' AS distancia_km', false)
            ->where('est.codigo', 'publicada')
            ->where('o.latitud IS NOT NULL')
            ->orderBy('distancia_km', 'ASC')
            ->limit($limite);
        try {
            $datos = $b->get()->getResultArray();
        } catch (\Throwable $e) {
            // Algunos SQLite no traen funciones trigonometricas: usar orden normal.
            log_message('warning', 'cercaDe sin funciones math: ' . $e->getMessage());

            return $this->destacadas($limite);
        }
        $this->adjuntarMedia($datos);

        return $datos;
    }

    public function destacadas(int $limite = 8): array
    {
        $b = $this->baseConsulta()->where('est.codigo', 'publicada')->orderBy('o.creado_en', 'DESC')->limit($limite);
        $datos = $b->get()->getResultArray();
        $this->adjuntarMedia($datos);

        return $datos;
    }

    /** Servicios (etiquetas) de un conjunto de ofertas: [oferta_id => [nombre, ...]]. */
    public function etiquetasDe(array $ids): array
    {
        if ($ids === []) {
            return [];
        }
        $rows = $this->db->table('oferta_etiqueta oe')
            ->select('oe.oferta_id, e.nombre')
            ->join('etiqueta e', 'e.id = oe.etiqueta_id')
            ->whereIn('oe.oferta_id', $ids)
            ->orderBy('e.nombre')
            ->get()->getResultArray();
        $out = [];
        foreach ($rows as $r) {
            $out[(int) $r['oferta_id']][] = $r['nombre'];
        }

        return $out;
    }

    /**
     * Ficha completa para la API (por id): media, servicios, rating y nombre del
     * operador. NO incluye telefono del emprendedor (contacto solo por la app).
     */
    public function porId(int $id): ?array
    {
        $oferta = $this->baseConsulta()
            ->select('p.nombre_fantasia AS pyme_nombre')
            ->join('pyme p', 'p.id = o.pyme_id', 'left')
            ->where('o.id', $id)
            ->whereIn('est.codigo', ['publicada', 'inactiva'])
            ->get()->getRowArray();
        if (! $oferta) {
            return null;
        }
        $oferta['media'] = $this->db->table('media')->where('oferta_id', $oferta['id'])->orderBy('orden')->get()->getResultArray();
        $oferta['etiquetas'] = $this->db->table('etiqueta e')
            ->select('e.nombre')
            ->join('oferta_etiqueta oe', 'oe.etiqueta_id = e.id')
            ->where('oe.oferta_id', $oferta['id'])
            ->get()->getResultArray();
        $oferta['rating'] = $this->ratingDe((int) $oferta['id']);

        return $oferta;
    }

    public function porSlug(string $slug): ?array
    {
        $oferta = $this->baseConsulta()->where('o.slug', $slug)->get()->getRowArray();
        if (! $oferta) {
            return null;
        }
        $oferta['media'] = $this->db->table('media')->where('oferta_id', $oferta['id'])->orderBy('orden')->get()->getResultArray();
        $oferta['etiquetas'] = $this->db->table('etiqueta e')
            ->select('e.nombre')
            ->join('oferta_etiqueta oe', 'oe.etiqueta_id = e.id')
            ->where('oe.oferta_id', $oferta['id'])
            ->get()->getResultArray();
        $oferta['rating'] = $this->ratingDe((int) $oferta['id']);

        return $oferta;
    }

    /** Media (primera imagen) para un conjunto de ofertas. */
    private function adjuntarMedia(array &$ofertas): void
    {
        if ($ofertas === []) {
            return;
        }
        $ids = array_column($ofertas, 'id');
        $rows = $this->db->table('media')->whereIn('oferta_id', $ids)->orderBy('orden')->get()->getResultArray();
        $porOferta = [];
        foreach ($rows as $m) {
            $porOferta[$m['oferta_id']] ??= $m;
        }
        foreach ($ofertas as &$o) {
            $o['media_principal'] = $porOferta[$o['id']] ?? null;
            $o['rating'] = $this->ratingDe((int) $o['id']);
        }
    }

    /** Rating promedio de resenas publicadas, o null si no hay (no se inventa). */
    public function ratingDe(int $ofertaId): ?array
    {
        if (! $this->db->tableExists('resena') || ! $this->db->tableExists('reserva')) {
            return null;
        }
        $row = $this->db->table('resena r')
            ->select('AVG(r.estrellas) AS prom, COUNT(*) AS n')
            ->join('reserva rv', 'rv.id = r.reserva_id')
            ->join('estado e', 'e.id = r.estado_id')
            ->where('rv.oferta_id', $ofertaId)
            ->where('r.tipo', 'viajero_a_oferta')
            ->where('e.codigo', 'publicada')
            ->where('rv.estado_id !=', 14) // excluir resenas de reservas canceladas
            ->get()->getRowArray();
        if (! $row || (int) $row['n'] === 0) {
            return null;
        }

        return ['promedio' => round((float) $row['prom'], 1), 'total' => (int) $row['n']];
    }

    /**
     * Sugerencias de lugares para el viajero (basadas en sus intereses, sin IA).
     * Si no hay intereses, devuelve una seleccion variada de publicadas.
     *
     * @param string[] $categoriaSlugs slugs de categoria de interes
     * @param int[]    $excluir        ids a excluir
     */
    public function sugeridas(array $categoriaSlugs = [], int $limite = 6, array $excluir = []): array
    {
        $b = $this->baseConsulta()->where('est.codigo', 'publicada');
        if ($categoriaSlugs !== []) {
            $b->whereIn('cat.slug', $categoriaSlugs);
        }
        if ($excluir !== []) {
            $b->whereNotIn('o.id', $excluir);
        }
        $b->orderBy('o.creado_en', 'DESC')->limit($limite);
        $datos = $b->get()->getResultArray();

        // Respaldo: si los intereses no arrojan suficientes, completar con publicadas.
        if (count($datos) < $limite && $categoriaSlugs !== []) {
            $faltan = $limite - count($datos);
            $ya = array_merge($excluir, array_column($datos, 'id'));
            $extra = $this->baseConsulta()->where('est.codigo', 'publicada');
            if ($ya !== []) {
                $extra->whereNotIn('o.id', $ya);
            }
            $datos = array_merge($datos, $extra->orderBy('o.creado_en', 'DESC')->limit($faltan)->get()->getResultArray());
        }
        $this->adjuntarMedia($datos);

        return $datos;
    }

    /**
     * Ofertas publicadas EN EL MISMO LUGAR (comuna), excluyendo la actual.
     * Permite filtrar por categorias incluidas (catIn) o excluidas (catNotIn) via slug.
     *
     * @param string[] $catIn    slugs de categoria a incluir (vacio = cualquiera)
     * @param string[] $catNotIn slugs de categoria a excluir
     */
    public function cercaEnComuna(int $comunaId, int $excluirId, int $limite = 4, array $catIn = [], array $catNotIn = []): array
    {
        $b = $this->baseConsulta()
            ->where('est.codigo', 'publicada')
            ->where('o.comuna_id', $comunaId)
            ->where('o.id !=', $excluirId);
        if ($catIn !== []) {
            $b->whereIn('cat.slug', $catIn);
        }
        if ($catNotIn !== []) {
            $b->whereNotIn('cat.slug', $catNotIn);
        }
        $b->orderBy('o.creado_en', 'DESC')->limit($limite);
        $datos = $b->get()->getResultArray();
        $this->adjuntarMedia($datos);

        return $datos;
    }

    /** Todas las ofertas de una pyme (cualquier estado), para su panel. */
    public function dePyme(int $pymeId): array
    {
        $datos = $this->baseConsulta()->where('o.pyme_id', $pymeId)->orderBy('o.creado_en', 'DESC')->get()->getResultArray();
        $this->adjuntarMedia($datos);

        return $datos;
    }

    /** Ofertas relacionadas (misma comuna o categoria), excluyendo la actual. */
    public function relacionadas(int $ofertaId, ?int $comunaId, ?int $categoriaId, int $limite = 4): array
    {
        $b = $this->baseConsulta()
            ->where('est.codigo', 'publicada')
            ->where('o.id !=', $ofertaId)
            ->groupStart()
                ->where('o.comuna_id', $comunaId)
                ->orWhere('o.categoria_id', $categoriaId)
            ->groupEnd()
            ->orderBy('o.comuna_id = ' . (int) $comunaId, 'DESC', false)
            ->limit($limite);
        $datos = $b->get()->getResultArray();
        $this->adjuntarMedia($datos);

        return $datos;
    }
}
