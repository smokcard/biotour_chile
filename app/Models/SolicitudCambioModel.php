<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class SolicitudCambioModel extends Model
{
    protected $table         = 'solicitud_cambio';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['pyme_id', 'estado_id', 'entidad', 'entidad_id', 'datos_anteriores', 'datos_nuevos', 'solicitado_por', 'solicitado_en', 'revisado_por', 'revisado_en', 'comentario'];

    public function pendientes(): array
    {
        return $this->listado('pendiente');
    }

    public function listado(?string $estadoCodigo = null): array
    {
        $b = $this->db->table('solicitud_cambio sc')
            ->select('sc.*, e.codigo AS estado, p.nombre_fantasia AS pyme, u.nombre AS solicitante')
            ->join('estado e', 'e.id = sc.estado_id')
            ->join('pyme p', 'p.id = sc.pyme_id')
            ->join('usuario u', 'u.id = sc.solicitado_por')
            ->orderBy('sc.solicitado_en', 'DESC');
        if ($estadoCodigo) {
            $b->where('e.codigo', $estadoCodigo);
        }

        return $b->get()->getResultArray();
    }
}
