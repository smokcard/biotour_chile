<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Piscina y Centro de eventos pasan a ser CATEGORIAS (una cabaña/recinto puede
 * tener publicaciones de "Día de piscina" o "Centro de eventos"). Se quitan como
 * etiquetas si no estaban en uso. Aditiva.
 */
class CategoriasServicios extends Migration
{
    public function up(): void
    {
        // Quita las etiquetas duplicadas solo si no estan asignadas a ninguna oferta.
        foreach (['Piscina', 'Centro de eventos'] as $nombre) {
            $e = $this->db->table('etiqueta')->where('nombre', $nombre)->get()->getRow();
            if ($e && $this->db->table('oferta_etiqueta')->where('etiqueta_id', $e->id)->countAllResults() === 0) {
                $this->db->table('etiqueta')->where('id', $e->id)->delete();
            }
        }

        // Agrega las categorias si no existen.
        $categorias = [
            ['slug' => 'piscina', 'nombre' => 'Piscina', 'icono' => 'waves', 'orden' => 20],
            ['slug' => 'centro-de-eventos', 'nombre' => 'Centro de eventos', 'icono' => 'party-popper', 'orden' => 21],
        ];
        foreach ($categorias as $c) {
            if (! $this->db->table('categoria')->where('slug', $c['slug'])->get()->getRow()) {
                $this->db->table('categoria')->insert($c);
            }
        }
    }

    public function down(): void
    {
        // No se revierte: las categorias podrian tener ofertas asociadas.
    }
}
