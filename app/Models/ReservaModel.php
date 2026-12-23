<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Lectura de reservas para las vistas (cuenta del viajero y panel de la pyme).
 * La tabla "reserva" es provisional (modulo del otro grupo): se consulta solo
 * para mostrar y se protege con tableExists.
 */
class ReservaModel extends Model
{
    protected $table      = 'reserva';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    private function base()
    {
        return $this->db->table('reserva r')
            ->select('r.codigo, r.fecha_inicio, r.fecha_fin, r.personas, r.monto_total, r.codigo_confirmacion, r.creado_en,
                      o.nombre AS oferta, o.slug AS oferta_slug, e.codigo AS estado_cod, e.nombre AS estado')
            ->join('oferta o', 'o.id = r.oferta_id')
            ->join('estado e', 'e.id = r.estado_id')
            ->orderBy('r.id', 'DESC');
    }

    /**
     * Cancela las reservas pendientes (9/10) cuyo plazo de pago ya vencio.
     * Se llama de forma perezosa al listar, asi el estado es real sin depender
     * de un cron. Devuelve cuantas expiro.
     */
    public function expirarVencidas(): int
    {
        if (! $this->db->tableExists('reserva')) {
            return 0;
        }
        // expira_en < ahora excluye solo las que tienen plazo (NULL no compara).
        $this->db->table('reserva')
            ->whereIn('estado_id', [9, 10])
            ->where('expira_en <', date('Y-m-d H:i:s'))
            ->update(['estado_id' => 14]); // cancelada: vencio el plazo de pago

        return $this->db->affectedRows();
    }

    /* -------- Panel de administracion (solo lectura) -------- */

    /** Consulta base para el admin: incluye pyme y viajero. */
    private function adminBase()
    {
        return $this->db->table('reserva r')
            ->select('r.id, r.codigo, r.codigo_confirmacion, r.fecha_inicio, r.fecha_fin, r.personas,
                      r.monto_total, r.origen, r.expira_en, r.creado_en,
                      o.nombre AS oferta, o.slug AS oferta_slug, p.nombre_fantasia AS pyme,
                      u.nombre AS viajero, u.email AS viajero_email,
                      e.codigo AS estado_cod, e.nombre AS estado')
            ->join('oferta o', 'o.id = r.oferta_id', 'left')
            ->join('pyme p', 'p.id = o.pyme_id', 'left')
            ->join('usuario u', 'u.id = r.viajero_id', 'left')
            ->join('estado e', 'e.id = r.estado_id', 'left');
    }

    /** Listado paginado para el admin, filtrable por codigo de estado. */
    public function adminLista(?string $estadoCod, int $porPagina, int $pagina): array
    {
        if (! $this->db->tableExists('reserva')) {
            return [];
        }
        $this->expirarVencidas();
        $b = $this->adminBase()->orderBy('r.id', 'DESC');
        if ($estadoCod) {
            $b->where('e.codigo', $estadoCod);
        }

        return $b->limit($porPagina, max(0, ($pagina - 1) * $porPagina))->get()->getResultArray();
    }

    /** Total de reservas (para la paginacion), con el mismo filtro. */
    public function adminContar(?string $estadoCod): int
    {
        if (! $this->db->tableExists('reserva')) {
            return 0;
        }
        $b = $this->db->table('reserva r')->join('estado e', 'e.id = r.estado_id', 'left');
        if ($estadoCod) {
            $b->where('e.codigo', $estadoCod);
        }

        return $b->countAllResults();
    }

    /** Detalle de una reserva para el admin (o null). */
    public function adminDetalle(int $id): ?array
    {
        if (! $this->db->tableExists('reserva')) {
            return null;
        }

        return $this->adminBase()->where('r.id', $id)->get()->getRowArray() ?: null;
    }

    /** Reservas de un viajero. */
    public function delViajero(int $viajeroId): array
    {
        if (! $this->db->tableExists('reserva')) {
            return [];
        }
        $this->expirarVencidas();

        return $this->base()->where('r.viajero_id', $viajeroId)->get()->getResultArray();
    }

    /** Reservas de las ofertas de una pyme. */
    public function dePyme(int $pymeId): array
    {
        if (! $this->db->tableExists('reserva')) {
            return [];
        }
        $this->expirarVencidas();

        return $this->base()->where('o.pyme_id', $pymeId)->get()->getResultArray();
    }

    /** Consulta base para la API (incluye id de oferta y comuna, para la app). */
    private function baseApi()
    {
        return $this->db->table('reserva r')
            ->select('r.id, r.codigo, r.fecha_inicio, r.fecha_fin, r.personas, r.monto_total,
                      r.codigo_confirmacion, r.estado_id, r.expira_en, r.creado_en,
                      o.id AS oferta_id, o.nombre AS oferta, o.slug AS oferta_slug, o.unidad_precio,
                      c.nombre AS comuna, e.codigo AS estado_cod, e.nombre AS estado')
            ->join('oferta o', 'o.id = r.oferta_id')
            ->join('comuna c', 'c.id = o.comuna_id', 'left')
            ->join('estado e', 'e.id = r.estado_id')
            ->orderBy('r.id', 'DESC');
    }

    /** Reservas del viajero para la API, con la imagen principal de cada oferta. */
    public function apiLista(int $viajeroId): array
    {
        if (! $this->db->tableExists('reserva')) {
            return [];
        }
        $rows = $this->baseApi()->where('r.viajero_id', $viajeroId)->get()->getResultArray();
        $this->adjuntarImagen($rows);

        return $rows;
    }

    /** Detalle de UNA reserva del viajero (o null si no es suya). */
    public function apiDetalle(string $codigo, int $viajeroId): ?array
    {
        if (! $this->db->tableExists('reserva')) {
            return null;
        }
        $row = $this->baseApi()
            ->where('r.codigo', $codigo)
            ->where('r.viajero_id', $viajeroId)
            ->get()->getRowArray();
        if (! $row) {
            return null;
        }
        $rows = [$row];
        $this->adjuntarImagen($rows);

        return $rows[0];
    }

    /**
     * ¿El rango [inicio, fin) se solapa con otra reserva activa de la misma oferta?
     * Estados que ocupan: 9 pendiente, 10 por_validar, 11 reservada, 13 completada.
     */
    public function rangoOcupado(int $ofertaId, string $inicio, string $fin): bool
    {
        if (! $this->db->tableExists('reserva')) {
            return false;
        }

        return $this->db->table('reserva')
            ->where('oferta_id', $ofertaId)
            ->whereIn('estado_id', [9, 10, 11, 13])
            ->where('fecha_inicio <', $fin)   // empieza antes de que termine la nueva
            ->where('fecha_fin >', $inicio)   // termina despues de que empieza la nueva
            ->countAllResults() > 0;
    }

    /** Rangos ocupados futuros de una oferta (para avisar en el formulario). */
    public function ocupadasFuturas(int $ofertaId): array
    {
        if (! $this->db->tableExists('reserva')) {
            return [];
        }

        return $this->db->table('reserva')
            ->select('fecha_inicio, fecha_fin')
            ->where('oferta_id', $ofertaId)
            ->whereIn('estado_id', [9, 10, 11, 13])
            ->where('fecha_fin >=', date('Y-m-d'))
            ->orderBy('fecha_inicio', 'ASC')
            ->get()->getResultArray();
    }

    /** Adjunta la URL relativa de la imagen principal (media.orden mas bajo). */
    private function adjuntarImagen(array &$reservas): void
    {
        if ($reservas === []) {
            return;
        }
        $ids = array_column($reservas, 'oferta_id');
        $media = $this->db->table('media')->whereIn('oferta_id', $ids)->orderBy('orden')->get()->getResultArray();
        $porOferta = [];
        foreach ($media as $m) {
            $porOferta[$m['oferta_id']] ??= $m['ruta'];
        }
        foreach ($reservas as &$r) {
            $r['imagen_ruta'] = $porOferta[$r['oferta_id']] ?? null;
        }
    }
}
