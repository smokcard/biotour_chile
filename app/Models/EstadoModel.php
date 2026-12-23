<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class EstadoModel extends Model
{
    protected $table         = 'estado';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['entidad', 'codigo', 'nombre'];

    private array $cache = [];

    /** id del estado por (entidad, codigo). */
    public function id(string $entidad, string $codigo): ?int
    {
        $clave = $entidad . '|' . $codigo;
        if (! isset($this->cache[$clave])) {
            $row = $this->where('entidad', $entidad)->where('codigo', $codigo)->first();
            // MySQL devuelve los numeros como texto: forzar int (el tipo de retorno es ?int).
            $this->cache[$clave] = isset($row['id']) ? (int) $row['id'] : null;
        }

        return $this->cache[$clave];
    }

    public function deEntidad(string $entidad): array
    {
        return $this->where('entidad', $entidad)->findAll();
    }
}
