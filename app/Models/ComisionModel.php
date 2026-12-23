<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ComisionModel extends Model
{
    protected $table         = 'comision';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['reserva_id', 'estado_id', 'monto_base', 'porcentaje', 'monto_comision', 'registrado_por', 'registrado_en'];

    public function listado(array $filtros = []): array
    {
        $b = $this->db->table('comision co')
            ->select('co.*, e.codigo AS estado, e.nombre AS estado_nombre, r.codigo AS reserva_codigo, o.nombre AS oferta, p.nombre_fantasia AS pyme')
            ->join('estado e', 'e.id = co.estado_id')
            ->join('reserva r', 'r.id = co.reserva_id')
            ->join('oferta o', 'o.id = r.oferta_id')
            ->join('pyme p', 'p.id = o.pyme_id')
            ->orderBy('co.registrado_en', 'DESC');
        if (! empty($filtros['pyme'])) {
            $b->where('p.id', (int) $filtros['pyme']);
        }
        if (! empty($filtros['desde'])) {
            $b->where('co.registrado_en >=', $filtros['desde']);
        }
        if (! empty($filtros['hasta'])) {
            $b->where('co.registrado_en <=', $filtros['hasta'] . ' 23:59:59');
        }

        return $b->get()->getResultArray();
    }
}
