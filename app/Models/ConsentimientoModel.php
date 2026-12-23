<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ConsentimientoModel extends Model
{
    protected $table         = 'consentimiento';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['usuario_id', 'tipo', 'version', 'aceptado_en', 'revocado_en'];

    /** Version vigente de la politica (se guarda version y fecha). */
    public const VERSION_VIGENTE = '2026-01';

    public function registrar(int $usuarioId, string $tipo = 'datos_personales'): void
    {
        $this->insert([
            'usuario_id'  => $usuarioId,
            'tipo'        => $tipo,
            'version'     => self::VERSION_VIGENTE,
            'aceptado_en' => date('Y-m-d H:i:s'),
        ]);
    }
}
