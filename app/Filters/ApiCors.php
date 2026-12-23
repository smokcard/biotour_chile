<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * CORS para la API v1. Como la autenticacion usa cabecera Authorization: Bearer
 * (no cookies), se permite cualquier origen (no se envian credenciales). Las
 * peticiones OPTIONS (preflight) se responden de inmediato con 204.
 */
class ApiCors implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $response = service('response');
        $this->cabeceras($response);

        if (strtoupper($request->getMethod()) === 'OPTIONS') {
            return $response->setStatusCode(ResponseInterface::HTTP_NO_CONTENT);
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $this->cabeceras($response);

        return $response;
    }

    private function cabeceras(ResponseInterface $response): void
    {
        $response->setHeader('Access-Control-Allow-Origin', '*');
        $response->setHeader('Access-Control-Allow-Methods', 'GET, POST, PUT, PATCH, DELETE, OPTIONS');
        $response->setHeader('Access-Control-Allow-Headers', 'Authorization, Content-Type, Accept, X-Requested-With');
        $response->setHeader('Access-Control-Max-Age', '3600');
        $response->setHeader('Vary', 'Origin');
    }
}
