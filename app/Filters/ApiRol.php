<?php

declare(strict_types=1);

namespace App\Filters;

use App\Libraries\ContextoApi;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Exige un rol concreto en la API. Se aplica DESPUES de ApiAuth.
 * Uso en rutas: ['filter' => 'apirol:pyme'] o 'apirol:viajero,pyme'.
 */
class ApiRol implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $arguments ??= [];
        $rol = ContextoApi::rol();

        if ($rol === null) {
            return service('response')
                ->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)
                ->setJSON(['ok' => false, 'error' => ['codigo' => 'no_autenticado', 'mensaje' => 'Sesion requerida.']]);
        }

        if ($arguments !== [] && ! in_array($rol, $arguments, true)) {
            return service('response')
                ->setStatusCode(ResponseInterface::HTTP_FORBIDDEN)
                ->setJSON(['ok' => false, 'error' => ['codigo' => 'sin_permiso', 'mensaje' => 'No tienes permiso para esta accion.']]);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
