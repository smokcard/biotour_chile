<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class BannerModel extends Model
{
    protected $table         = 'banner';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['oferta_id', 'titulo', 'imagen_ruta', 'orden', 'activo', 'vigente_desde', 'vigente_hasta'];

    /** Banners activos y vigentes, limitados (slider del hero: maximo 5). */
    public function activos(int $limite = 5): array
    {
        $hoy = date('Y-m-d');

        return $this->where('activo', 1)
            ->groupStart()->where('vigente_desde IS NULL')->orWhere('vigente_desde <=', $hoy)->groupEnd()
            ->groupStart()->where('vigente_hasta IS NULL')->orWhere('vigente_hasta >=', $hoy)->groupEnd()
            ->orderBy('orden')->findAll(max(1, $limite));
    }

    /** Cantidad de banners activos (para no superar el tope del slider). */
    public function contarActivos(?int $excluirId = null): int
    {
        $b = $this->where('activo', 1);
        if ($excluirId !== null) {
            $b->where('id !=', $excluirId);
        }

        return $b->countAllResults();
    }
}
