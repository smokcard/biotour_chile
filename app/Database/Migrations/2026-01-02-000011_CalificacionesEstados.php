<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Estados de cuenta (sancion) para pymes y usuarios, y calificacion del viajero.
 * sancion: ninguna | amonestada | suspendida | restringida. Aditiva: por defecto
 * "ninguna", no toca datos existentes.
 */
class CalificacionesEstados extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('sancion', 'pyme')) {
            $this->forge->addColumn('pyme', [
                'sancion'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'ninguna'],
                'sancion_motivo' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'sancion_hasta'  => ['type' => 'DATE', 'null' => true],
            ]);
        }
        if (! $this->db->fieldExists('sancion', 'usuario')) {
            $this->forge->addColumn('usuario', [
                'sancion'        => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'ninguna'],
                'sancion_motivo' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
                'sancion_hasta'  => ['type' => 'DATE', 'null' => true],
                'calificacion'   => ['type' => 'DECIMAL', 'constraint' => '2,1', 'null' => true],
            ]);
        }
    }

    public function down(): void
    {
        foreach (['sancion', 'sancion_motivo', 'sancion_hasta'] as $c) {
            if ($this->db->fieldExists($c, 'pyme')) {
                $this->forge->dropColumn('pyme', $c);
            }
        }
        foreach (['sancion', 'sancion_motivo', 'sancion_hasta', 'calificacion'] as $c) {
            if ($this->db->fieldExists($c, 'usuario')) {
                $this->forge->dropColumn('usuario', $c);
            }
        }
    }
}
