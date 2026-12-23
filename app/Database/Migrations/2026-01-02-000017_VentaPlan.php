<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Registro de ventas/suscripciones de planes por parte de las pymes.
 * Alimenta los reportes del panel de administracion y, mas adelante, el
 * cobro de planes con Mercado Pago.
 */
class VentaPlan extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('venta_plan')) {
            return;
        }

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'auto_increment' => true],
            'pyme_id'    => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'plan_id'    => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true],
            'monto'      => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'default' => 0],
            'estado'     => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pagado'], // pagado | pendiente | anulado
            'medio_pago' => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'manual'], // manual | mercado_pago | getnet
            'referencia' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],       // id de transaccion del medio de pago
            'periodo'    => ['type' => 'CHAR', 'constraint' => 7, 'null' => true],            // AAAA-MM del cobro
            'creado_en'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('pyme_id');
        $this->forge->addKey('plan_id');
        $this->forge->createTable('venta_plan', true);
    }

    public function down(): void
    {
        $this->forge->dropTable('venta_plan', true);
    }
}
