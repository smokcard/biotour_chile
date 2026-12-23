<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Politica de cancelacion por oferta (flexible | moderada | estricta), una de
 * las tres politicas estandar de BioTour. Se muestra en la ficha antes de
 * reservar. Aditiva: por defecto 'flexible', no toca datos existentes.
 */
class OfertaPoliticaCancelacion extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('politica_cancelacion', 'oferta')) {
            $this->forge->addColumn('oferta', [
                'politica_cancelacion' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'default'    => 'flexible',
                    'after'      => 'disponible',
                ],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('politica_cancelacion', 'oferta')) {
            $this->forge->dropColumn('oferta', 'politica_cancelacion');
        }
    }
}
