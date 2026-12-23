<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Separacion de perfiles por tipo de cuenta (requerido por el docente):
 * tabla "viajero" y tabla "administrador", ademas de la ya existente "pyme".
 *
 * La tabla "usuario" se conserva como NUCLEO DE CUENTA/CREDENCIALES compartido
 * (email, password_hash, rol, estado, bloqueo). Cada perfil especifico vive en
 * su propia tabla 1:1 con usuario:
 *   - viajero       -> datos del viajero (nacimiento, ciudad, intereses...)
 *   - pyme          -> ya existia (perfil del emprendimiento)
 *   - administrador -> datos del equipo BioTour
 * Asi quedan las tablas separadas sin duplicar la logica de login.
 * Ver docs/CAMBIOS_BD.md.
 */
class PerfilesViajeroAdmin extends Migration
{
    public function up(): void
    {
        // viajero (perfil del viajero; 1:1 con usuario)
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'usuario_id'       => ['type' => 'INT', 'unsigned' => true],
            'documento'        => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'fecha_nacimiento' => ['type' => 'DATE', 'null' => true],
            'pais'             => ['type' => 'VARCHAR', 'constraint' => 60, 'default' => 'Chile'],
            'ciudad'           => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            // intereses: slugs de categoria separados por coma (base de las sugerencias)
            'intereses'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'avatar_ruta'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'creado_en'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('usuario_id');
        $this->forge->addForeignKey('usuario_id', 'usuario', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('viajero');

        // administrador (perfil del equipo BioTour; 1:1 con usuario)
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'usuario_id' => ['type' => 'INT', 'unsigned' => true],
            'cargo'      => ['type' => 'VARCHAR', 'constraint' => 80, 'default' => 'Administradora'],
            'creado_en'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('usuario_id');
        $this->forge->addForeignKey('usuario_id', 'usuario', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('administrador');
    }

    public function down(): void
    {
        $this->forge->dropTable('administrador', true);
        $this->forge->dropTable('viajero', true);
    }
}
