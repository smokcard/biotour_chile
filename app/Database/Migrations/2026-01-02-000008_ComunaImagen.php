<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Foto de la comuna (se muestra en las tarjetas del portal). Aditiva: no borra datos.
 */
class ComunaImagen extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('imagen_ruta', 'comuna')) {
            $this->forge->addColumn('comuna', [
                'imagen_ruta' => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true, 'after' => 'slug'],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('imagen_ruta', 'comuna')) {
            $this->forge->dropColumn('comuna', 'imagen_ruta');
        }
    }
}
