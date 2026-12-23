<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Programa de referidos (solo seguimiento): cada usuario tiene un codigo de
 * referido unico y, si llego por el enlace de otro, queda registrado quien lo
 * trajo. La recompensa se otorga aparte (manual por ahora). Cambios aditivos.
 */
class UsuarioReferido extends Migration
{
    public function up(): void
    {
        $this->forge->addColumn('usuario', [
            'codigo_referido' => ['type' => 'VARCHAR', 'constraint' => 12, 'null' => true, 'after' => 'email'],
            'referido_por'    => ['type' => 'INT', 'constraint' => 10, 'unsigned' => true, 'null' => true, 'after' => 'codigo_referido'],
        ]);
        $this->forge->addKey('codigo_referido');
        // Indice unico para el codigo (permite varios NULL en MySQL/MariaDB).
        $this->db->query('ALTER TABLE `usuario` ADD UNIQUE `uq_codigo_referido` (`codigo_referido`)');
    }

    public function down(): void
    {
        $this->db->query('ALTER TABLE `usuario` DROP INDEX `uq_codigo_referido`');
        $this->forge->dropColumn('usuario', 'codigo_referido');
        $this->forge->dropColumn('usuario', 'referido_por');
    }
}
