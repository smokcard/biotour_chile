<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class MediaModel extends Model
{
    protected $table         = 'media';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = ['oferta_id', 'subido_por', 'tipo', 'ruta', 'ruta_webp', 'ruta_thumb_blur', 'orden'];

    public function deOferta(int $ofertaId): array
    {
        return $this->where('oferta_id', $ofertaId)->orderBy('orden')->findAll();
    }

    public function reordenar(array $idsEnOrden): void
    {
        foreach ($idsEnOrden as $orden => $id) {
            $this->update((int) $id, ['orden' => $orden]);
        }
    }
}
