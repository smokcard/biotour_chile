<?php

declare(strict_types=1);

namespace App\Filters;

use App\Libraries\ContextoApi;
use App\Libraries\ServicioJwt;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Autenticacion por JWT para la API v1. Exige la cabecera
 * "Authorization: Bearer <token>", valida el access token y, si es correcto,
 * deja el payload disponible en ContextoApi para los controladores.
 * Devuelve siempre JSON (nunca redirige).
 */
class ApiAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $cabecera = $request->getHeaderLine('Authorization');

        if (! preg_match('/^Bearer\s+(.+)$/i', trim($cabecera), $m)) {
            return $this->noAutorizado('falta_token', 'Falta la cabecera Authorization: Bearer.');
        }

        try {
            $payload = (new ServicioJwt())->validarAcceso(trim($m[1]));
        } catch (\Throwable $e) {
            $codigo = $e->getMessage() === 'token_expirado' ? 'token_expirado' : 'token_invalido';
            $msg = $codigo === 'token_expirado'
                ? 'El token expiro. Refresca la sesion.'
                : 'Token invalido.';

            return $this->noAutorizado($codigo, $msg);
        }

        ContextoApi::set($payload);

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        ContextoApi::limpiar();

        return $response;
    }

    private function noAutorizado(string $codigo, string $mensaje): ResponseInterface
    {
        return service('response')
            ->setStatusCode(ResponseInterface::HTTP_UNAUTHORIZED)
            ->setJSON([
                'ok'    => false,
                'error' => ['codigo' => $codigo, 'mensaje' => $mensaje],
            ]);
    }
}
