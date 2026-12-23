<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ParametroModel extends Model
{
    protected $table         = 'parametro';
    protected $primaryKey    = 'clave';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['clave', 'valor', 'descripcion'];
    protected $useAutoIncrement = false;

    public function obtener(string $clave, ?string $defecto = null): ?string
    {
        $row = $this->find($clave);

        return $row['valor'] ?? $defecto;
    }

    public function guardar(string $clave, string $valor): void
    {
        if ($this->find($clave)) {
            $this->update($clave, ['valor' => $valor]);
        } else {
            $this->insert(['clave' => $clave, 'valor' => $valor]);
        }
    }

    public function todos(): array
    {
        return $this->orderBy('clave')->findAll();
    }
}
