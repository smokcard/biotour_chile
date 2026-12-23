<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Lectura de pagos para el panel de administracion (solo consulta).
 * El flujo de validacion de pagos pertenece al modulo de reservas del otro
 * grupo; aqui solo se listan para operar. El comprobante es privado: nunca se
 * expone su ruta, solo si existe.
 */
class PagoModel extends Model
{
    protected $table      = 'pago';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    /** Consulta base del admin: pago + reserva + oferta + viajero + estado. */
    private function adminBase()
    {
        return $this->db->table('pago pg')
            ->select('pg.id, pg.monto, pg.subido_en, pg.validado_en, pg.motivo_rechazo,
                      (pg.comprobante_ruta IS NOT NULL AND pg.comprobante_ruta <> "") AS tiene_comprobante,
                      r.codigo AS reserva, o.nombre AS oferta, u.nombre AS viajero,
                      e.codigo AS estado_cod, e.nombre AS estado', false)
            ->join('reserva r', 'r.id = pg.reserva_id', 'left')
            ->join('oferta o', 'o.id = r.oferta_id', 'left')
            ->join('usuario u', 'u.id = r.viajero_id', 'left')
            ->join('estado e', 'e.id = pg.estado_id', 'left');
    }

    /** Listado paginado, filtrable por codigo de estado del pago. */
    public function adminLista(?string $estadoCod, int $porPagina, int $pagina): array
    {
        if (! $this->db->tableExists('pago')) {
            return [];
        }
        $b = $this->adminBase()->orderBy('pg.id', 'DESC');
        if ($estadoCod) {
            $b->where('e.codigo', $estadoCod);
        }

        return $b->limit($porPagina, max(0, ($pagina - 1) * $porPagina))->get()->getResultArray();
    }

    /** Total de pagos (para la paginacion), con el mismo filtro. */
    public function adminContar(?string $estadoCod): int
    {
        if (! $this->db->tableExists('pago')) {
            return 0;
        }
        $b = $this->db->table('pago pg')->join('estado e', 'e.id = pg.estado_id', 'left');
        if ($estadoCod) {
            $b->where('e.codigo', $estadoCod);
        }

        return $b->countAllResults();
    }
}
