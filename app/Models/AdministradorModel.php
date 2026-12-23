<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Perfil del equipo administrador BioTour (1:1 con usuario).
 */
class AdministradorModel extends Model
{
    protected $table         = 'administrador';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['usuario_id', 'cargo', 'creado_en'];

    public function porUsuario(int $usuarioId): ?array
    {
        return $this->where('usuario_id', $usuarioId)->first();
    }

    public function asegurar(int $usuarioId, string $cargo = 'Administradora'): array
    {
        $perfil = $this->porUsuario($usuarioId);
        if ($perfil) {
            return $perfil;
        }
        $this->insert(['usuario_id' => $usuarioId, 'cargo' => $cargo, 'creado_en' => date('Y-m-d H:i:s')]);

        return $this->porUsuario($usuarioId) ?? [];
    }
}
