<?php

declare(strict_types=1);

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

/**
 * Paginas de error con cuerpo garantizado. El manejador por defecto de CI4
 * deja la respuesta vacia cuando el cliente pide "Accept: cualquier cosa"
 * (curl, bots), asi que aqui se fuerza el cuerpo.
 */
class Errores extends BaseController
{
    public function noEncontrado(): ResponseInterface
    {
        $uri = ltrim($this->request->getUri()->getPath(), '/');

        // La API siempre responde JSON con el mismo formato que el resto de v1.
        if (str_starts_with($uri, 'api/')) {
            return $this->response->setStatusCode(404)->setJSON([
                'ok'    => false,
                'error' => ['codigo' => 'no_encontrado', 'mensaje' => 'Recurso no encontrado.'],
            ]);
        }

        return $this->response->setStatusCode(404)->setBody(view('errors/html/error_404'));
    }
}
