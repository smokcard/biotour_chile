<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Respuesta publica de la pyme a una resena recibida. Se muestra bajo la
 * resena en la ficha publica. Cambios aditivos.
 */
class ResenaRespuesta extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('resena', [
            'respuesta'    => ['type' => 'TEXT', 'null' => true, 'after' => 'comentario'],
            'respuesta_en' => ['type' => 'DATETIME', 'null' => true, 'after' => 'respuesta'],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('resena', 'respuesta');
        $this->forge->dropColumn('resena', 'respuesta_en');
    }
}
