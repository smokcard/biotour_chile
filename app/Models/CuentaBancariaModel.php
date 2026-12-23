<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class CuentaBancariaModel extends Model
{
    protected $table         = 'cuenta_bancaria';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['pyme_id', 'banco', 'tipo_cuenta', 'numero_cuenta', 'titular', 'rut_titular', 'email_transferencia', 'activa'];

    public function dePyme(int $pymeId): array
    {
        return $this->where('pyme_id', $pymeId)->where('activa', 1)->findAll();
    }
}
