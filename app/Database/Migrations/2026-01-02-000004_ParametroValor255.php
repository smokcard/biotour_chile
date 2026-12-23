<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Amplia parametro.valor a 255 para admitir textos largos (p. ej. el aviso del
 * portal gestionable desde el panel). Ver Config\Biotour y la pagina de Parametros.
 */
class ParametroValor255 extends Migration
{
    public function up(): void
    {
        $this->forge->modifyColumn('parametro', [
            'valor' => ['type' => 'VARCHAR', 'constraint' => 255],
        ]);
    }

    public function down(): void
    {
        $this->forge->modifyColumn('parametro', [
            'valor' => ['type' => 'VARCHAR', 'constraint' => 100],
        ]);
    }
}
