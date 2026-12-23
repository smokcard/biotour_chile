<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class CategoriaModel extends Model
{
    protected $table         = 'categoria';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['padre_id', 'nombre', 'slug', 'icono', 'orden'];

    /** Categorias para la fila de chips de la home. */
    public function chips(): array
    {
        return $this->whereIn('slug', [
            'rio-y-lagos', 'montana', 'nieve', 'playas', 'trekking', 'termas', 'vinas',
            'gastronomia', 'cultura', 'aventura', 'relax', 'ciudad', 'familia',
            'piscina', 'centro-de-eventos',
        ])->orderBy('orden')->findAll();
    }

    public function todas(): array
    {
        return $this->orderBy('orden')->orderBy('nombre')->findAll();
    }

    public function porSlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first();
    }

    /** Arbol padre/hijos para el admin. */
    public function arbol(): array
    {
        $todas = $this->todas();
        $porPadre = [];
        foreach ($todas as $c) {
            $porPadre[$c['padre_id'] ?? 0][] = $c;
        }

        return $porPadre;
    }
}
