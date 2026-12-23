<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Identificador de Facebook para el login social (espejo de google_id).
 * Aditiva: columna nullable, no toca datos existentes.
 */
class UsuarioFacebookId extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('facebook_id', 'usuario')) {
            $this->forge->addColumn('usuario', [
                'facebook_id' => ['type' => 'VARCHAR', 'constraint' => 64, 'null' => true, 'after' => 'google_id'],
            ]);
        }
    }

    public function down(): void
    {
        if ($this->db->fieldExists('facebook_id', 'usuario')) {
            $this->forge->dropColumn('usuario', 'facebook_id');
        }
    }
}
