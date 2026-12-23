<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Disponibilidad de la oferta (disponible / no disponible) para mostrarla en el
 * portal. Aditiva: por defecto 1 (disponible), no toca datos existentes.
 */
class OfertaDisponible extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('disponible', 'oferta')) {
            $this->forge->addColumn('oferta', [
                'disponible' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1, 'after' => 'direccion_exacta'],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('disponible', 'oferta')) {
            $this->forge->dropColumn('oferta', 'disponible');
        }
    }
}
