<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Verifica el rol en el SERVIDOR. Uso: 'rol:administradora' o 'rol:pyme,administradora'.
 */
class Rol implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('sesion');
        $arguments ??= [];

        if (! autenticado()) {
            $uri = '/' . ltrim($request->getUri()->getPath(), '/');
            $login = str_starts_with($uri, '/admin') ? 'admin/login' : 'login';

            return redirect()->to(site_url($login) . '?redirect=' . rawurlencode($uri))
                ->with('error', 'Debes iniciar sesion.');
        }

        if ($arguments !== [] && ! es_rol(...$arguments)) {
            $uri = '/' . ltrim($request->getUri()->getPath(), '/');
            // Rol insuficiente: al inicio. Redirigir a /admin volvia a pasar por
            // este mismo filtro y generaba un bucle infinito.
            $destino = '/';

            return redirect()->to(site_url($destino))->with('error', 'No tienes permisos para esa seccion.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
