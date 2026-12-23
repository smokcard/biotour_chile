<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * comision, resena, resena_evidencia, solicitud_cambio.
 * Columnas JSON (datos_nuevos) se guardan como TEXT por portabilidad -> CAMBIOS_BD.md.
 */
class ComisionResenaCambios extends Migration
{
    public function up(): void
    {
        // comision (porcentaje vigente guardado por fila)
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'reserva_id'     => ['type' => 'INT', 'unsigned' => true],
            'estado_id'      => ['type' => 'SMALLINT', 'unsigned' => true],
            'monto_base'     => ['type' => 'INT', 'unsigned' => true],
            'porcentaje'     => ['type' => 'DECIMAL', 'constraint' => '5,2'],
            'monto_comision' => ['type' => 'INT', 'unsigned' => true],
            'registrado_por' => ['type' => 'INT', 'unsigned' => true],
            'registrado_en'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('reserva_id');
        $this->forge->addForeignKey('reserva_id', 'reserva', 'id');
        $this->forge->addForeignKey('estado_id', 'estado', 'id');
        $this->forge->addForeignKey('registrado_por', 'usuario', 'id');
        $this->forge->createTable('comision');

        // resena
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'reserva_id'  => ['type' => 'INT', 'unsigned' => true],
            'autor_id'    => ['type' => 'INT', 'unsigned' => true],
            'tipo'        => ['type' => 'VARCHAR', 'constraint' => 20],
            'estado_id'   => ['type' => 'SMALLINT', 'unsigned' => true],
            'estrellas'   => ['type' => 'TINYINT', 'unsigned' => true],
            'comentario'  => ['type' => 'TEXT', 'null' => true],
            'revisada_por'=> ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'revisada_en' => ['type' => 'DATETIME', 'null' => true],
            'creada_en'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['reserva_id', 'tipo']);
        $this->forge->addForeignKey('reserva_id', 'reserva', 'id');
        $this->forge->addForeignKey('autor_id', 'usuario', 'id');
        $this->forge->addForeignKey('estado_id', 'estado', 'id');
        $this->forge->createTable('resena');

        // resena_evidencia
        $this->forge->addField([
            'id'        => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'resena_id' => ['type' => 'INT', 'unsigned' => true],
            'ruta'      => ['type' => 'VARCHAR', 'constraint' => 255],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('resena_id', 'resena', 'id', 'CASCADE');
        $this->forge->createTable('resena_evidencia');

        // solicitud_cambio (antes/despues; version anterior se conserva)
        $this->forge->addField([
            'id'             => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'pyme_id'        => ['type' => 'INT', 'unsigned' => true],
            'estado_id'      => ['type' => 'SMALLINT', 'unsigned' => true],
            'entidad'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'entidad_id'     => ['type' => 'INT', 'unsigned' => true],
            'datos_anteriores' => ['type' => 'TEXT', 'null' => true],
            'datos_nuevos'   => ['type' => 'TEXT'],
            'solicitado_por' => ['type' => 'INT', 'unsigned' => true],
            'solicitado_en'  => ['type' => 'DATETIME', 'null' => true],
            'revisado_por'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'revisado_en'    => ['type' => 'DATETIME', 'null' => true],
            'comentario'     => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('pyme_id', 'pyme', 'id');
        $this->forge->addForeignKey('estado_id', 'estado', 'id');
        $this->forge->addForeignKey('solicitado_por', 'usuario', 'id');
        $this->forge->createTable('solicitud_cambio');
    }

    public function down(): void
    {
        $this->forge->dropTable('solicitud_cambio', true);
        $this->forge->dropTable('resena_evidencia', true);
        $this->forge->dropTable('resena', true);
        $this->forge->dropTable('comision', true);
    }
}
