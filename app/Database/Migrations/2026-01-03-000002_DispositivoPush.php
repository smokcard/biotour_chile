<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * dispositivo_push: tokens de notificaciones push (Expo) de las apps moviles.
 * Un usuario puede tener varios dispositivos; el token es unico por dispositivo.
 * Sirve para ambas apps (emprendedor y viajero): el envio se hace por usuario_id.
 * Cambio ADITIVO: no toca ninguna tabla existente.
 */
class DispositivoPush extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('dispositivo_push')) {
            return;
        }

        $this->forge->addField([
            'id'             => ['type' => 'BIGINT', 'unsigned' => true, 'auto_increment' => true],
            'usuario_id'     => ['type' => 'INT', 'unsigned' => true],
            // Token de Expo: ExponentPushToken[...] (~41 chars) o un FCM/APNs mas largo.
            'token'          => ['type' => 'VARCHAR', 'constraint' => 255],
            'plataforma'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'creado_en'      => ['type' => 'DATETIME', 'null' => true],
            'actualizado_en' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('token');
        $this->forge->addKey('usuario_id');
        $this->forge->addForeignKey('usuario_id', 'usuario', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('dispositivo_push');
    }

    public function down(): void
    {
        $this->forge->dropTable('dispositivo_push', true);
    }
}
