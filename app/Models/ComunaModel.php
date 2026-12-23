<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class ComunaModel extends Model
{
    protected $table         = 'comuna';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['nombre', 'slug', 'imagen_ruta', 'habilitada'];

    public function todas(): array
    {
        return $this->orderBy('habilitada', 'DESC')->orderBy('nombre', 'ASC')->findAll();
    }

    public function habilitadas(): array
    {
        return $this->where('habilitada', 1)->orderBy('nombre')->findAll();
    }

    public function porSlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first();
    }
}
