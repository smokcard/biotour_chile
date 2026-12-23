<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Campos de registro solicitados por el equipo:
 * - usuario.apellidos (viajeros con nombres + apellidos).
 * - pyme: razon_social, rut, region, descripcion, logo_ruta, web.
 * - viajero.recibir_novedades (opt-in de correos).
 * viajero ya tenia pais, ciudad, fecha_nacimiento y avatar_ruta.
 */
class DatosRegistro extends Migration
{
    public function up(): void
    {
        if (! $this->db->fieldExists('apellidos', 'usuario')) {
            $this->forge->addColumn('usuario', [
                'apellidos' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'nombre'],
            ]);
        }

        $pyme = [];
        if (! $this->db->fieldExists('razon_social', 'pyme')) {
            $pyme['razon_social'] = ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true, 'after' => 'nombre_fantasia'];
        }
        if (! $this->db->fieldExists('rut', 'pyme')) {
            $pyme['rut'] = ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'razon_social'];
        }
        if (! $this->db->fieldExists('region', 'pyme')) {
            $pyme['region'] = ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true, 'after' => 'comuna_id'];
        }
        if (! $this->db->fieldExists('descripcion', 'pyme')) {
            $pyme['descripcion'] = ['type' => 'TEXT', 'null' => true, 'after' => 'direccion'];
        }
        if (! $this->db->fieldExists('logo_ruta', 'pyme')) {
            $pyme['logo_ruta'] = ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true];
        }
        if (! $this->db->fieldExists('web', 'pyme')) {
            $pyme['web'] = ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true];
        }
        if ($pyme !== []) {
            $this->forge->addColumn('pyme', $pyme);
        }

        if (! $this->db->fieldExists('recibir_novedades', 'viajero')) {
            $this->forge->addColumn('viajero', [
                'recibir_novedades' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            ]);
        }
    }

    public function down(): void
    {
        foreach (['apellidos'] as $c) {
            if ($this->db->fieldExists($c, 'usuario')) {
                $this->forge->dropColumn('usuario', $c);
            }
        }
        foreach (['razon_social', 'rut', 'region', 'descripcion', 'logo_ruta', 'web'] as $c) {
            if ($this->db->fieldExists($c, 'pyme')) {
                $this->forge->dropColumn('pyme', $c);
            }
        }
        if ($this->db->fieldExists('recibir_novedades', 'viajero')) {
            $this->forge->dropColumn('viajero', 'recibir_novedades');
        }
    }
}
