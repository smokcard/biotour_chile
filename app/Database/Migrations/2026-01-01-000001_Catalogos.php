<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Catalogos base: rol, estado (tabla unica compartida), comuna, categoria,
 * etiqueta, parametro. Desde biotour_schema.sql.
 */
class Catalogos extends Migration
{
    public function up(): void
    {
        // rol
        $this->forge->addField([
            'id'     => ['type' => 'TINYINT', 'unsigned' => true, 'auto_increment' => true],
            'codigo' => ['type' => 'VARCHAR', 'constraint' => 20],
            'nombre' => ['type' => 'VARCHAR', 'constraint' => 50],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('codigo');
        $this->forge->createTable('rol');

        // estado (unica para todo el sistema)
        $this->forge->addField([
            'id'      => ['type' => 'SMALLINT', 'unsigned' => true, 'auto_increment' => true],
            'entidad' => ['type' => 'VARCHAR', 'constraint' => 30],
            'codigo'  => ['type' => 'VARCHAR', 'constraint' => 30],
            'nombre'  => ['type' => 'VARCHAR', 'constraint' => 60],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey(['entidad', 'codigo']);
        $this->forge->createTable('estado');

        // comuna
        $this->forge->addField([
            'id'         => ['type' => 'SMALLINT', 'unsigned' => true, 'auto_increment' => true],
            'nombre'     => ['type' => 'VARCHAR', 'constraint' => 60],
            'slug'       => ['type' => 'VARCHAR', 'constraint' => 80],
            'habilitada' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nombre');
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('comuna');

        // categoria (arbol)
        $this->forge->addField([
            'id'       => ['type' => 'SMALLINT', 'unsigned' => true, 'auto_increment' => true],
            'padre_id' => ['type' => 'SMALLINT', 'unsigned' => true, 'null' => true],
            'nombre'   => ['type' => 'VARCHAR', 'constraint' => 60],
            'slug'     => ['type' => 'VARCHAR', 'constraint' => 80],
            'icono'    => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'orden'    => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addForeignKey('padre_id', 'categoria', 'id', 'SET NULL', 'CASCADE');
        $this->forge->createTable('categoria');

        // etiqueta
        $this->forge->addField([
            'id'     => ['type' => 'SMALLINT', 'unsigned' => true, 'auto_increment' => true],
            'nombre' => ['type' => 'VARCHAR', 'constraint' => 50],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('nombre');
        $this->forge->createTable('etiqueta');

        // parametro
        $this->forge->addField([
            'clave'       => ['type' => 'VARCHAR', 'constraint' => 50],
            'valor'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'descripcion' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
        ]);
        $this->forge->addKey('clave', true);
        $this->forge->createTable('parametro');
    }

    public function down(): void
    {
        $this->forge->dropTable('parametro', true);
        $this->forge->dropTable('etiqueta', true);
        $this->forge->dropTable('categoria', true);
        $this->forge->dropTable('comuna', true);
        $this->forge->dropTable('estado', true);
        $this->forge->dropTable('rol', true);
    }
}
