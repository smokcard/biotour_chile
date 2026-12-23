<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Datos de registro de la pyme pedidos por el profesor: persona natural o
 * juridica, representante legal y su RUT, rubro/categoria principal, y
 * direccion en la solicitud de alta. Cambios aditivos.
 */
class PymeDatosRegistro extends Migration
{
    public function up(): void
    {
        $campos = [
            'persona_tipo'        => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true], // natural | juridica
            'representante_legal' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'rut_representante'   => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'categoria_id'        => ['type' => 'SMALLINT', 'constraint' => 5, 'unsigned' => true, 'null' => true],
        ];

        $this->forge->addColumn('pyme', $campos);
        // La solicitud ademas lleva direccion (la pyme ya la tiene).
        $this->forge->addColumn('solicitud_pyme', $campos + [
            'direccion' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
        ]);
    }

    public function down(): void
    {
        foreach (['persona_tipo', 'representante_legal', 'rut_representante', 'categoria_id'] as $c) {
            $this->forge->dropColumn('pyme', $c);
            $this->forge->dropColumn('solicitud_pyme', $c);
        }
        $this->forge->dropColumn('solicitud_pyme', 'direccion');
    }
}
