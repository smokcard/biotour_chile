<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * PROVISIONAL (modulo del OTRO grupo): disponibilidad, reserva, reserva_dia,
 * pago, notificacion. Se crean aqui SOLO para desarrollo local, para satisfacer
 * las FKs de comision/resena y poder sembrar datos del dashboard.
 * Al integrar los repositorios, ELIMINAR esta migracion y usar las tablas del
 * otro grupo. Ver docs/INTEGRACION.md y docs/CAMBIOS_BD.md (seccion 4).
 */
class ReservaProvisional extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('reserva')) {
            return; // el otro grupo ya las creo: no tocar
        }

        // disponibilidad
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'oferta_id'      => ['type' => 'INT', 'unsigned' => true],
            'fecha'          => ['type' => 'DATE'],
            'cupos_total'    => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 1],
            'cupos_ocupados' => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 0],
            'precio_dia'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'bloqueada'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['oferta_id', 'fecha']);
        $this->forge->addForeignKey('oferta_id', 'oferta', 'id', 'CASCADE');
        $this->forge->createTable('disponibilidad');

        // reserva
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'codigo'       => ['type' => 'VARCHAR', 'constraint' => 12],
            'oferta_id'    => ['type' => 'INT', 'unsigned' => true],
            'viajero_id'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'estado_id'    => ['type' => 'SMALLINT', 'unsigned' => true],
            'origen'       => ['type' => 'VARCHAR', 'constraint' => 12, 'default' => 'plataforma'],
            'fecha_inicio' => ['type' => 'DATE'],
            'fecha_fin'    => ['type' => 'DATE'],
            'personas'     => ['type' => 'SMALLINT', 'unsigned' => true],
            'monto_total'  => ['type' => 'INT', 'unsigned' => true],
            'expira_en'    => ['type' => 'DATETIME', 'null' => true],
            'creado_en'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('codigo');
        $this->forge->addForeignKey('oferta_id', 'oferta', 'id');
        $this->forge->addForeignKey('viajero_id', 'usuario', 'id', 'SET NULL');
        $this->forge->addForeignKey('estado_id', 'estado', 'id');
        $this->forge->createTable('reserva');

        // reserva_dia
        $this->forge->addField([
            'reserva_id'        => ['type' => 'INT', 'unsigned' => true],
            'disponibilidad_id' => ['type' => 'INT', 'unsigned' => true],
            'cupos'             => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 1],
        ]);
        $this->forge->addKey(['reserva_id', 'disponibilidad_id'], true);
        $this->forge->addForeignKey('reserva_id', 'reserva', 'id', 'CASCADE');
        $this->forge->addForeignKey('disponibilidad_id', 'disponibilidad', 'id');
        $this->forge->createTable('reserva_dia');

        // pago
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'reserva_id'       => ['type' => 'INT', 'unsigned' => true],
            'estado_id'        => ['type' => 'SMALLINT', 'unsigned' => true],
            'monto'            => ['type' => 'INT', 'unsigned' => true],
            'comprobante_ruta' => ['type' => 'VARCHAR', 'constraint' => 255],
            'comprobante_hash' => ['type' => 'CHAR', 'constraint' => 64],
            'subido_en'        => ['type' => 'DATETIME', 'null' => true],
            'validado_por'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'validado_en'      => ['type' => 'DATETIME', 'null' => true],
            'motivo_rechazo'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('reserva_id', 'reserva', 'id', 'CASCADE');
        $this->forge->addForeignKey('estado_id', 'estado', 'id');
        $this->forge->createTable('pago');

        // notificacion
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'usuario_id'       => ['type' => 'INT', 'unsigned' => true],
            'reserva_id'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'estado_id'        => ['type' => 'SMALLINT', 'unsigned' => true],
            'canal'            => ['type' => 'VARCHAR', 'constraint' => 12],
            'plantilla'        => ['type' => 'VARCHAR', 'constraint' => 60],
            'proveedor_msg_id' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'respuesta'        => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'enviada_en'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('usuario_id', 'usuario', 'id');
        $this->forge->addForeignKey('reserva_id', 'reserva', 'id', 'SET NULL');
        $this->forge->addForeignKey('estado_id', 'estado', 'id');
        $this->forge->createTable('notificacion');
    }

    public function down(): void
    {
        $this->forge->dropTable('notificacion', true);
        $this->forge->dropTable('pago', true);
        $this->forge->dropTable('reserva_dia', true);
        $this->forge->dropTable('reserva', true);
        $this->forge->dropTable('disponibilidad', true);
    }
}
