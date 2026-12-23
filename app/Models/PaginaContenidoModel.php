<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class PaginaContenidoModel extends Model
{
    protected $table         = 'pagina_contenido';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['tipo', 'slug', 'titulo', 'resumen', 'cuerpo', 'imagen_ruta', 'estado_id', 'publicado_en', 'creado_en'];

    public function publicadasDe(string $tipo): array
    {
        return $this->db->table('pagina_contenido pc')
            ->select('pc.*')
            ->join('estado e', 'e.id = pc.estado_id', 'left')
            ->where('pc.tipo', $tipo)
            ->groupStart()->where('e.codigo', 'publicada')->orWhere('pc.estado_id IS NULL')->groupEnd()
            ->orderBy('pc.publicado_en', 'DESC')
            ->get()->getResultArray();
    }

    public function porSlug(string $slug): ?array
    {
        return $this->where('slug', $slug)->first();
    }

    /**
     * Pieza PUBLICADA por tipo y slug (misma regla de visibilidad que
     * publicadasDe: estado "publicada" o sin estado). Devuelve null si no existe,
     * no es de ese tipo o aun esta en borrador, para no exponer borradores por la
     * API publica adivinando el slug.
     */
    public function publicadaPorSlug(string $tipo, string $slug): ?array
    {
        return $this->db->table('pagina_contenido pc')
            ->select('pc.*')
            ->join('estado e', 'e.id = pc.estado_id', 'left')
            ->where('pc.tipo', $tipo)
            ->where('pc.slug', $slug)
            ->groupStart()->where('e.codigo', 'publicada')->orWhere('pc.estado_id IS NULL')->groupEnd()
            ->get()->getRowArray() ?: null;
    }
}
