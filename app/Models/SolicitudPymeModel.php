<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class SolicitudPymeModel extends Model
{
    protected $table         = 'solicitud_pyme';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'nombre_fantasia', 'razon_social', 'rut', 'email', 'telefono', 'comuna_id',
        'descripcion', 'estado', 'comentario', 'creado_en', 'revisado_por', 'revisado_en',
        'tipo_contribuyente', 'inicio_actividades', 'giro', 'comprobante_ruta',
        'persona_tipo', 'representante_legal', 'rut_representante', 'categoria_id', 'direccion',
    ];

    /** Solicitudes pendientes, con el nombre de la comuna (LEFT JOIN: puede no tener). */
    public function pendientes(): array
    {
        return $this->db->table('solicitud_pyme s')
            ->select('s.*, c.nombre AS comuna')
            ->join('comuna c', 'c.id = s.comuna_id', 'left')
            ->where('s.estado', 'pendiente')
            ->orderBy('s.creado_en', 'DESC')
            ->get()->getResultArray();
    }

    public function contarPendientes(): int
    {
        return $this->where('estado', 'pendiente')->countAllResults();
    }
}
