<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;

class Moneda extends BaseController
{
    /** Cambia la moneda de visualizacion del portal y vuelve a la pagina anterior. */
    public function set(string $codigo)
    {
        if (config('Biotour')->monedaValida($codigo)) {
            session()->set('moneda', strtoupper($codigo));
        }
        $volver = previous_url() ?: site_url('/');

        // Evitar redirigir fuera del sitio (seguridad).
        if (! str_starts_with((string) $volver, site_url('/'))) {
            $volver = site_url('/');
        }

        return redirect()->to($volver);
    }
}
