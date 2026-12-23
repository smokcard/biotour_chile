<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Oferta y relacionados: oferta, oferta_etiqueta, media, banner.
 * oferta.slug y media.ruta_webp / ruta_thumb_blur son extra -> docs/CAMBIOS_BD.md.
 */
class Oferta extends Migration
{
    public function up(): void
    {
        // oferta
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'pyme_id'         => ['type' => 'INT', 'unsigned' => true],
            'categoria_id'    => ['type' => 'SMALLINT', 'unsigned' => true],
            'comuna_id'       => ['type' => 'SMALLINT', 'unsigned' => true],
            'estado_id'       => ['type' => 'SMALLINT', 'unsigned' => true],
            'slug'            => ['type' => 'VARCHAR', 'constraint' => 180],
            'nombre'          => ['type' => 'VARCHAR', 'constraint' => 150],
            'descripcion'     => ['type' => 'TEXT'],
            'capacidad'       => ['type' => 'SMALLINT', 'unsigned' => true],
            'precio_base'     => ['type' => 'INT', 'unsigned' => true],
            'unidad_precio'   => ['type' => 'VARCHAR', 'constraint' => 20],
            'latitud'         => ['type' => 'DECIMAL', 'constraint' => '9,6', 'null' => true],
            'longitud'        => ['type' => 'DECIMAL', 'constraint' => '9,6', 'null' => true],
            'direccion_exacta'=> ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'es_ejemplo'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'creado_en'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey(['estado_id', 'comuna_id', 'categoria_id']);
        $this->forge->addForeignKey('pyme_id', 'pyme', 'id');
        $this->forge->addForeignKey('categoria_id', 'categoria', 'id');
        $this->forge->addForeignKey('comuna_id', 'comuna', 'id');
        $this->forge->addForeignKey('estado_id', 'estado', 'id');
        $this->forge->createTable('oferta');

        // oferta_etiqueta
        $this->forge->addField([
            'oferta_id'   => ['type' => 'INT', 'unsigned' => true],
            'etiqueta_id' => ['type' => 'SMALLINT', 'unsigned' => true],
        ]);
        $this->forge->addKey(['oferta_id', 'etiqueta_id'], true);
        $this->forge->addForeignKey('oferta_id', 'oferta', 'id', 'CASCADE');
        $this->forge->addForeignKey('etiqueta_id', 'etiqueta', 'id', 'CASCADE');
        $this->forge->createTable('oferta_etiqueta');

        // media (solo BioTour sube; variantes WebP + miniatura difuminada)
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'oferta_id'       => ['type' => 'INT', 'unsigned' => true],
            'subido_por'      => ['type' => 'INT', 'unsigned' => true],
            'tipo'            => ['type' => 'VARCHAR', 'constraint' => 10],
            'ruta'            => ['type' => 'VARCHAR', 'constraint' => 255],
            'ruta_webp'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'ruta_thumb_blur' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'orden'           => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 0],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('oferta_id', 'oferta', 'id', 'CASCADE');
        $this->forge->addForeignKey('subido_por', 'usuario', 'id');
        $this->forge->createTable('media');

        // banner (carrusel de la home)
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'oferta_id'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'titulo'        => ['type' => 'VARCHAR', 'constraint' => 120],
            'imagen_ruta'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'orden'         => ['type' => 'SMALLINT', 'unsigned' => true, 'default' => 0],
            'activo'        => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'vigente_desde' => ['type' => 'DATE', 'null' => true],
            'vigente_hasta' => ['type' => 'DATE', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('oferta_id', 'oferta', 'id', 'SET NULL');
        $this->forge->createTable('banner');
    }

    public function down(): void
    {
        $this->forge->dropTable('banner', true);
        $this->forge->dropTable('media', true);
        $this->forge->dropTable('oferta_etiqueta', true);
        $this->forge->dropTable('oferta', true);
    }
}
