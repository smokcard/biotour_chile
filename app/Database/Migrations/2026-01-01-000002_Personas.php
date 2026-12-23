<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Personas: usuario, consentimiento, pyme, cuenta_bancaria.
 * usuario incluye columnas extra (rate limiting y recuperacion) -> docs/CAMBIOS_BD.md.
 */
class Personas extends Migration
{
    public function up(): void
    {
        // usuario
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'rol_id'             => ['type' => 'TINYINT', 'unsigned' => true],
            'estado_id'          => ['type' => 'SMALLINT', 'unsigned' => true],
            'nombre'             => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'              => ['type' => 'VARCHAR', 'constraint' => 150],
            'telefono'           => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'password_hash'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'google_id'          => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'intentos_fallidos'  => ['type' => 'TINYINT', 'unsigned' => true, 'default' => 0],
            'bloqueado_hasta'    => ['type' => 'DATETIME', 'null' => true],
            'token_recuperacion' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true],
            'token_expira'       => ['type' => 'DATETIME', 'null' => true],
            'creado_en'          => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('email');
        $this->forge->addUniqueKey('google_id');
        $this->forge->addForeignKey('rol_id', 'rol', 'id');
        $this->forge->addForeignKey('estado_id', 'estado', 'id');
        $this->forge->createTable('usuario');

        // consentimiento
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'usuario_id'  => ['type' => 'INT', 'unsigned' => true],
            'tipo'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'version'     => ['type' => 'VARCHAR', 'constraint' => 20],
            'aceptado_en' => ['type' => 'DATETIME', 'null' => true],
            'revocado_en' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('usuario_id', 'usuario', 'id', 'CASCADE');
        $this->forge->createTable('consentimiento');

        // pyme
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'usuario_id'        => ['type' => 'INT', 'unsigned' => true],
            'estado_id'         => ['type' => 'SMALLINT', 'unsigned' => true],
            'comuna_id'         => ['type' => 'SMALLINT', 'unsigned' => true],
            'nombre_fantasia'   => ['type' => 'VARCHAR', 'constraint' => 120],
            'telefono_contacto' => ['type' => 'VARCHAR', 'constraint' => 20],
            'direccion'         => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'aprobada_por'      => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'aprobada_en'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('usuario_id');
        $this->forge->addForeignKey('usuario_id', 'usuario', 'id');
        $this->forge->addForeignKey('estado_id', 'estado', 'id');
        $this->forge->addForeignKey('comuna_id', 'comuna', 'id');
        $this->forge->createTable('pyme');

        // cuenta_bancaria (acceso restringido)
        $this->forge->addField([
            'id'                  => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'pyme_id'             => ['type' => 'INT', 'unsigned' => true],
            'banco'               => ['type' => 'VARCHAR', 'constraint' => 60],
            'tipo_cuenta'         => ['type' => 'VARCHAR', 'constraint' => 20],
            'numero_cuenta'       => ['type' => 'VARCHAR', 'constraint' => 30],
            'titular'             => ['type' => 'VARCHAR', 'constraint' => 120],
            'rut_titular'         => ['type' => 'VARCHAR', 'constraint' => 12],
            'email_transferencia' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'activa'              => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('pyme_id', 'pyme', 'id', 'CASCADE');
        $this->forge->createTable('cuenta_bancaria');
    }

    public function down(): void
    {
        $this->forge->dropTable('cuenta_bancaria', true);
        $this->forge->dropTable('pyme', true);
        $this->forge->dropTable('consentimiento', true);
        $this->forge->dropTable('usuario', true);
    }
}
