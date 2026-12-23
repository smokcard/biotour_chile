<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApi;
use App\Libraries\ApiTransform;
use App\Models\PaginaContenidoModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Contenido editorial publico de la API v1: blog, rutas (itinerarios) y eventos.
 * Se sirve desde la tabla pagina_contenido segun su campo "tipo"; son recursos
 * de solo lectura y no requieren sesion.
 */
class Contenido extends BaseApi
{
    /** Tipos de contenido que la app puede pedir. */
    private const TIPOS = ['blog', 'ruta', 'evento'];

    /** Listado publicado de un tipo (ej. /contenido/blog). */
    public function lista(string $tipo): ResponseInterface
    {
        if (! in_array($tipo, self::TIPOS, true)) {
            return $this->noEncontrado('Tipo de contenido no valido.');
        }

        $items = (new PaginaContenidoModel())->publicadasDe($tipo);

        return $this->exito(ApiTransform::contenidos($items));
    }

    /** Detalle por slug (ej. /contenido/ruta/salto-del-laja). */
    public function ver(string $tipo, string $slug): ResponseInterface
    {
        if (! in_array($tipo, self::TIPOS, true)) {
            return $this->noEncontrado('Tipo de contenido no valido.');
        }

        $pieza = (new PaginaContenidoModel())->publicadaPorSlug($tipo, $slug);
        if (! $pieza) {
            return $this->noEncontrado('No encontramos ese contenido.');
        }

        return $this->exito(ApiTransform::contenido($pieza, true));
    }
}
