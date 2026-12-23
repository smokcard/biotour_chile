<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Mensajeria entre viajero y pyme (consultas). La administradora puede ver los
 * hilos desde el panel. conversacion = hilo entre un viajero y una pyme (opcional
 * sobre una oferta); mensaje = cada mensaje del hilo.
 */
class Mensajeria extends Migration
{
    public function up(): void
    {
        // conversacion
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'viajero_id'    => ['type' => 'INT', 'unsigned' => true],   // usuario (rol viajero)
            'pyme_id'       => ['type' => 'INT', 'unsigned' => true],   // pyme
            'oferta_id'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'asunto'        => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'creada_en'     => ['type' => 'DATETIME', 'null' => true],
            'actualizada_en'=> ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['viajero_id', 'pyme_id', 'oferta_id']);
        $this->forge->addForeignKey('viajero_id', 'usuario', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('pyme_id', 'pyme', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('oferta_id', 'oferta', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('conversacion');

        // mensaje
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'conversacion_id' => ['type' => 'INT', 'unsigned' => true],
            'autor_id'        => ['type' => 'INT', 'unsigned' => true], // usuario que escribe
            'cuerpo'          => ['type' => 'TEXT'],
            'leido'           => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'creado_en'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addKey('conversacion_id');
        $this->forge->addForeignKey('conversacion_id', 'conversacion', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('autor_id', 'usuario', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('mensaje');
    }

    public function down(): void
    {
        $this->forge->dropTable('mensaje', true);
        $this->forge->dropTable('conversacion', true);
    }
}
