<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * favorito (extra nuestra) y pagina_contenido (blog/rutas/eventos).
 * La tabla de auditoria se retiro (no era necesaria, decision del docente).
 * Ver docs/CAMBIOS_BD.md.
 */
class FavoritoContenidoAuditoria extends Migration
{
    public function up(): void
    {
        // favorito
        $this->forge->addField([
            'usuario_id' => ['type' => 'INT', 'unsigned' => true],
            'oferta_id'  => ['type' => 'INT', 'unsigned' => true],
            'creado_en'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey(['usuario_id', 'oferta_id'], true);
        $this->forge->addForeignKey('usuario_id', 'usuario', 'id', 'CASCADE');
        $this->forge->addForeignKey('oferta_id', 'oferta', 'id', 'CASCADE');
        $this->forge->createTable('favorito');

        // pagina_contenido (editor simple del admin)
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'tipo'         => ['type' => 'VARCHAR', 'constraint' => 20],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 180],
            'titulo'       => ['type' => 'VARCHAR', 'constraint' => 180],
            'resumen'      => ['type' => 'VARCHAR', 'constraint' => 300, 'null' => true],
            'cuerpo'       => ['type' => 'TEXT', 'null' => true],
            'imagen_ruta'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'estado_id'    => ['type' => 'SMALLINT', 'unsigned' => true, 'null' => true],
            'publicado_en' => ['type' => 'DATETIME', 'null' => true],
            'creado_en'    => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->createTable('pagina_contenido');
    }

    public function down(): void
    {
        $this->forge->dropTable('pagina_contenido', true);
        $this->forge->dropTable('favorito', true);
    }
}
