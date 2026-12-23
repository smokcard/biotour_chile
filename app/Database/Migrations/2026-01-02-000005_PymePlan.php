<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Vincula cada pyme con su plan de membresia (plan_id). Solo las pymes del plan
 * maximo ("Socio BioTour") pueden aparecer en el banner del hero. Ver Config/Biotour.
 */
class PymePlan extends Migration
{
    public function up(): void
    {
        if ($this->db->fieldExists('plan_id', 'pyme')) {
            return;
        }
        // Sin FK dura (igual que reserva.codigo_confirmacion) para portabilidad MySQL/SQLite.
        $this->forge->addColumn('pyme', [
            'plan_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true, 'after' => 'comuna_id'],
        ]);
    }

    public function down(): void
    {
        if ($this->db->fieldExists('plan_id', 'pyme')) {
            $this->forge->dropColumn('pyme', 'plan_id');
        }
    }
}
