<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Codigo/palabra clave de confirmacion de la reserva (estilo "codigo de entrega").
 *
 * La plataforma genera una palabra clave (p. ej. "arbol") al concretarse la
 * reserva. El viajero la presenta y la pyme la verifica. Asi NO se expone la
 * cuenta bancaria en el sitio: la forma de cobro (transferencia/QR/efectivo) la
 * coordina la pyme por mensaje, por tema legal. Ver docs/TODO.md (cuentas bancarias).
 *
 * La tabla "reserva" es provisional (modulo del otro grupo); por eso solo se
 * agrega la columna si la tabla existe y la columna aun no esta.
 */
class ReservaCodigoConfirmacion extends Migration
{
    public function up(): void
    {
        if (! $this->db->tableExists('reserva')) {
            return;
        }
        if ($this->db->fieldExists('codigo_confirmacion', 'reserva')) {
            return;
        }
        $this->forge->addColumn('reserva', [
            'codigo_confirmacion' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'null'       => true,
                'after'      => 'origen',
            ],
        ]);
    }

    public function down(): void
    {
        if ($this->db->tableExists('reserva') && $this->db->fieldExists('codigo_confirmacion', 'reserva')) {
            $this->forge->dropColumn('reserva', 'codigo_confirmacion');
        }
    }
}
