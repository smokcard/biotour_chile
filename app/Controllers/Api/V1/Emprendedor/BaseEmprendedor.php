<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1\Emprendedor;

use App\Controllers\Api\BaseApi;
use App\Models\PymeModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Base de los controladores del EMPRENDEDOR en la API v1. Todas las rutas van
 * protegidas con apiauth + apirol:pyme, asi que aqui solo resolvemos la pyme
 * del usuario autenticado (la pyme sale de usuario_id(), nunca de un id del
 * cliente). Si la cuenta no tiene emprendimiento, se corta con 403.
 */
abstract class BaseEmprendedor extends BaseApi
{
    private ?array $pymeCache = null;

    /**
     * Pyme del usuario autenticado. Devuelve el array de la pyme o, si la cuenta
     * no tiene una asociada, una respuesta de error lista para retornar.
     *
     * Uso: `$pyme = $this->pyme(); if (! is_array($pyme)) return $pyme;`
     *
     * @return array|ResponseInterface
     */
    protected function pyme()
    {
        if ($this->pymeCache !== null) {
            return $this->pymeCache;
        }

        $pyme = (new PymeModel())->porUsuario((int) $this->usuarioId());
        if (! $pyme) {
            return $this->error('sin_pyme', 'Tu cuenta no tiene un emprendimiento asociado.', 403);
        }

        return $this->pymeCache = $pyme;
    }
}
