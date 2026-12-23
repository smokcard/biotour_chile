<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Favoritos del viajero (tabla favorito: usuario_id + oferta_id, PK compuesta).
 * No tiene id autoincremental, por eso se opera por el query builder.
 */
class FavoritoModel extends Model
{
    protected $table      = 'favorito';
    protected $primaryKey = 'usuario_id';
    protected $returnType = 'array';

    /** ¿El usuario tiene marcada esta oferta como favorita? */
    public function existe(int $usuarioId, int $ofertaId): bool
    {
        return $this->db->table('favorito')
            ->where('usuario_id', $usuarioId)
            ->where('oferta_id', $ofertaId)
            ->countAllResults() > 0;
    }

    /** Agrega el favorito (idempotente: no duplica). Devuelve true si quedo marcado. */
    public function agregar(int $usuarioId, int $ofertaId): bool
    {
        if ($this->existe($usuarioId, $ofertaId)) {
            return true;
        }

        return $this->db->table('favorito')->insert([
            'usuario_id' => $usuarioId,
            'oferta_id'  => $ofertaId,
            'creado_en'  => date('Y-m-d H:i:s'),
        ]);
    }

    /** Quita el favorito. */
    public function quitar(int $usuarioId, int $ofertaId): void
    {
        $this->db->table('favorito')
            ->where('usuario_id', $usuarioId)
            ->where('oferta_id', $ofertaId)
            ->delete();
    }

    /** ids de oferta favoritas del usuario. */
    public function idsDe(int $usuarioId): array
    {
        $rows = $this->db->table('favorito')
            ->select('oferta_id')
            ->where('usuario_id', $usuarioId)
            ->orderBy('creado_en', 'DESC')
            ->get()->getResultArray();

        return array_map(static fn ($r) => (int) $r['oferta_id'], $rows);
    }
}
