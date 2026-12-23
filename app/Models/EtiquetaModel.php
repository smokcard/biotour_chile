<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class EtiquetaModel extends Model
{
    protected $table         = 'etiqueta';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['nombre'];

    public function todas(): array
    {
        return $this->orderBy('nombre')->findAll();
    }
}
