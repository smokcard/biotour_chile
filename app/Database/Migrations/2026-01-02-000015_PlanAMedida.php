<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Plan "a medida" (precio personalizado): cuando a_medida = 1, la pagina de
 * planes muestra "Conversemos" en lugar de un precio. Aditiva.
 */
class PlanAMedida extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('a_medida', 'plan')) {
            $this->forge->addColumn('plan', [
                'a_medida' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0, 'after' => 'precio_mensual'],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('a_medida', 'plan')) {
            $this->forge->dropColumn('plan', 'a_medida');
        }
    }
}
