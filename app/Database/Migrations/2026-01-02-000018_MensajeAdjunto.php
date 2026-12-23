<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Adjunto opcional en los mensajes (imagen o foto tomada con la camara). La ruta
 * se guarda igual que los avatares (assets/img/mensajes/...). Cambio aditivo:
 * los mensajes existentes quedan con adjunto_ruta = NULL.
 */
class MensajeAdjunto extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('mensaje', [
            'adjunto_ruta' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'cuerpo',
            ],
        ]);
    }

    public function down(): void
    {
        $this->forge->dropColumn('mensaje', 'adjunto_ruta');
    }
}
