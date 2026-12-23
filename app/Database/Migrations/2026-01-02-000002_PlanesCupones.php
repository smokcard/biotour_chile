<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Planes de beneficios (membresias) y cupones de descuento.
 *
 * NOTA: "plan" es una tabla PROVISIONAL de beneficios para el viajero
 * (en revision con BioTour; aun no es modelo de cobro definitivo).
 * Los cupones se aplican sobre el monto de una reserva.
 * Ver docs/TODO.md y docs/CAMBIOS_BD.md.
 */
class PlanesCupones extends Migration
{
    public function up(): void
    {
        // plan (beneficios / membresias) - PROVISIONAL
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'slug'           => ['type' => 'VARCHAR', 'constraint' => 60],
            'nombre'         => ['type' => 'VARCHAR', 'constraint' => 80],
            'descripcion'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'precio_mensual' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'destacado'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'activo'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'orden'          => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 0],
            'creado_en'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('plan');

        // plan_beneficio (lineas de beneficio de cada plan)
        $this->forge->addField([
            'id'      => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'plan_id' => ['type' => 'INT', 'unsigned' => true],
            'texto'   => ['type' => 'VARCHAR', 'constraint' => 160],
            'orden'   => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('plan_id', 'plan', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('plan_beneficio');

        // cupon (descuentos aplicables a reservas)
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'codigo'         => ['type' => 'VARCHAR', 'constraint' => 30],
            'descripcion'    => ['type' => 'VARCHAR', 'constraint' => 160, 'null' => true],
            // tipo_descuento: 'porcentaje' (valor=0..100) | 'monto' (valor en pesos)
            'tipo_descuento' => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'porcentaje'],
            'valor'          => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'minimo_compra'  => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            // oferta_id null = aplica a todas las ofertas
            'oferta_id'      => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'usos_maximos'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'usos_actuales'  => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'vigente_desde'  => ['type' => 'DATE', 'null' => true],
            'vigente_hasta'  => ['type' => 'DATE', 'null' => true],
            'activo'         => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'creado_en'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('codigo');
        $this->forge->addForeignKey('oferta_id', 'oferta', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('cupon');

        // cupon_uso (registro de canjes)
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'cupon_id'         => ['type' => 'INT', 'unsigned' => true],
            'usuario_id'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            // reserva del modulo del otro grupo: sin FK dura a proposito
            'reserva_id'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'monto_descontado' => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'usado_en'         => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('cupon_id', 'cupon', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('usuario_id', 'usuario', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('cupon_uso');
    }

    public function down(): void
    {
        $this->forge->dropTable('cupon_uso', true);
        $this->forge->dropTable('cupon', true);
        $this->forge->dropTable('plan_beneficio', true);
        $this->forge->dropTable('plan', true);
    }
}
