<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Altas de nuevas pymes enviadas desde el portal publico ("Suma tu negocio").
 * La administradora las revisa en "Solicitudes" y crea la cuenta. Aditiva: no
 * toca datos existentes ni otras tablas.
 */
class SolicitudPyme extends Migration
{
    public function up(): void
    {
        if ($this->db->tableExists('solicitud_pyme')) {
            return;
        }
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nombre_fantasia' => ['type' => 'VARCHAR', 'constraint' => 150],
            'razon_social'    => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
            'rut'             => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'email'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'telefono'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'comuna_id'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'descripcion'     => ['type' => 'TEXT'],
            // pendiente | aprobada | rechazada
            'estado'          => ['type' => 'VARCHAR', 'constraint' => 20, 'default' => 'pendiente'],
            'comentario'      => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'creado_en'       => ['type' => 'DATETIME', 'null' => true],
            'revisado_por'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'revisado_en'     => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('solicitud_pyme');
    }

    public function down(): void
    {
        $this->forge->dropTable('solicitud_pyme', true);
    }
}
