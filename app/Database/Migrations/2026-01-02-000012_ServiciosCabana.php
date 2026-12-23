<?php

declare(strict_types=1);

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Servicios adicionales que una cabaña/alojamiento puede ofrecer (piscina, centro
 * de eventos, etc.), como etiquetas. Aditiva: solo inserta las que falten.
 */
class ServiciosCabana extends Migration
{
    public function up(): void
    {
        $servicios = ['Piscina', 'Centro de eventos', 'Quincho', 'Traslado', 'Aire acondicionado'];
        foreach ($servicios as $nombre) {
            if (! $this->db->table('etiqueta')->where('nombre', $nombre)->get()->getRow()) {
                $this->db->table('etiqueta')->insert(['nombre' => $nombre]);
            }
        }
    }

    public function down(): void
    {
        // No se eliminan: pueden estar asignadas a ofertas.
    }
}
