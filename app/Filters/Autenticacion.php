<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Exige sesion iniciada. Si no hay, redirige a login conservando el destino.
 * Para el panel instalable, las rutas /admin redirigen a /admin/login (el flujo
 * debe quedar dentro del alcance /admin, seccion 8.1).
 */
class Autenticacion implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('sesion');
        if (autenticado()) {
            return null;
        }

        $uri = '/' . ltrim($request->getUri()->getPath(), '/');
        $esAdmin = str_starts_with($uri, '/admin');
        $login = $esAdmin ? 'admin/login' : 'login';

        if ($request->isAJAX() || str_contains($request->getHeaderLine('Accept'), 'application/json')) {
            return service('response')->setStatusCode(401)->setJSON(['error' => 'No autenticado']);
        }

        return redirect()->to(site_url($login) . '?redirect=' . rawurlencode($uri))
            ->with('error', 'Debes iniciar sesion para continuar.');
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
