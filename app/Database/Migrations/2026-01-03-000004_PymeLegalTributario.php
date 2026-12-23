<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Datos tributarios de la pyme para cumplir la Circular SII N° 38/2025 y la
 * Ley 21.713: tipo de contribuyente, si declaro inicio de actividades, giro y
 * comprobante opcional. Mas la fecha de fin de la prueba gratis (trial_fin).
 * Se agregan tanto en la solicitud de alta como en la pyme ya creada.
 * Cambios aditivos (no borran datos).
 */
class PymeLegalTributario extends Migration
{
    public function up(): void
    {
        $tributarios = [
            // empresa | persona_natural | no_formalizado
            'tipo_contribuyente' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'inicio_actividades' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'giro'               => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'comprobante_ruta'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
        ];

        $this->forge->addColumn('solicitud_pyme', $tributarios);

        // La pyme ademas lleva la fecha de fin de la prueba gratis.
        $this->forge->addColumn('pyme', $tributarios + [
            'trial_fin' => ['type' => 'DATE', 'null' => true],
        ]);
    }

    public function down(): void
    {
        foreach (['tipo_contribuyente', 'inicio_actividades', 'giro', 'comprobante_ruta'] as $c) {
            $this->forge->dropColumn('solicitud_pyme', $c);
            $this->forge->dropColumn('pyme', $c);
        }
        $this->forge->dropColumn('pyme', 'trial_fin');
    }
}
