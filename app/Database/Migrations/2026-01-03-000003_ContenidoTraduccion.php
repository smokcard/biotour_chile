<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * contenido_traduccion: traducciones del contenido dinamico de la BD (ofertas,
 * categorias, comunas, paginas de contenido, planes...). El español es la base
 * (vive en cada tabla original); aqui se guardan las versiones en otros idiomas,
 * una fila por (entidad, entidad_id, campo, locale). Se llenan automaticamente
 * y en cache: la primera vez que se pide un texto en otro idioma se traduce y se
 * guarda. Cambio ADITIVO: no toca ninguna tabla existente.
 */
class ContenidoTraduccion extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('contenido_traduccion')) {
            return;
        }

        $this->forge->addField([
            'id'         => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'entidad'    => ['type' => 'VARCHAR', 'constraint' => 40],
            'entidad_id' => ['type' => 'INT', 'unsigned' => true],
            'campo'      => ['type' => 'VARCHAR', 'constraint' => 40],
            'locale'     => ['type' => 'VARCHAR', 'constraint' => 5],
            'texto'      => ['type' => 'TEXT'],
            // 'auto' = traduccion automatica; 'manual' = corregida en el admin.
            'origen'     => ['type' => 'VARCHAR', 'constraint' => 10, 'default' => 'auto'],
            'creado_en'  => ['type' => 'DATETIME', 'null' => true],
            'actualizado_en' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        // Una sola traduccion por campo/idioma de cada registro.
        $this->forge->addUniqueKey(['entidad', 'entidad_id', 'campo', 'locale']);
        $this->forge->createTable('contenido_traduccion');
    }

    public function down(): void
    {
        $this->forge->dropTable('contenido_traduccion', true);
    }
}
