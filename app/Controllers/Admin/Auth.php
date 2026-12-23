<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\Portal\Auth as PortalAuth;

/**
 * Login del panel DENTRO del alcance /admin (requisito PWA, seccion 8.1).
 * Reutiliza la logica de autenticacion del portal; solo cambia la vista.
 */
class Auth extends PortalAuth
{
    public function login()
    {
        if (autenticado()) {
            return redirect()->to(site_url('admin'));
        }

        return view('admin/login', [
            'titulo'       => 'BioTour Gestión · Ingreso',
            'googleActivo' => config('Biotour')->googleConfigurado(),
            'facebookActivo' => config('Biotour')->facebookConfigurado(),
            'redirect'     => $this->request->getGet('redirect') ?: '/admin',
        ]);
    }
}
