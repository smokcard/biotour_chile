<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApi;
use App\Libraries\ApiTransform;
use App\Models\FavoritoModel;
use App\Models\OfertaModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Favoritos del viajero (API v1). Cada usuario gestiona solo los suyos.
 */
class Favoritos extends BaseApi
{
    /** Lista de ofertas favoritas del viajero. */
    public function index(): ResponseInterface
    {
        $ids = (new FavoritoModel())->idsDe((int) $this->usuarioId());
        if ($ids === []) {
            return $this->exito([]);
        }

        [$datos] = (new OfertaModel())->buscar(['ids' => $ids], 1, 100);

        // Conserva el orden de favoritos (mas reciente primero).
        $porId = [];
        foreach ($datos as $o) {
            $porId[(int) $o['id']] = $o;
        }
        $ordenadas = [];
        foreach ($ids as $id) {
            if (isset($porId[$id])) {
                $ordenadas[] = $porId[$id];
            }
        }

        return $this->exito(ApiTransform::ofertas($ordenadas));
    }

    /** Marca una oferta como favorita. */
    public function agregar(int $ofertaId): ResponseInterface
    {
        if (! (new OfertaModel())->porId($ofertaId)) {
            return $this->noEncontrado('La oferta no existe o no esta disponible.');
        }

        (new FavoritoModel())->agregar((int) $this->usuarioId(), $ofertaId);

        return $this->exito(['oferta_id' => $ofertaId, 'favorito' => true], 201);
    }

    /** Quita una oferta de favoritos. */
    public function quitar(int $ofertaId): ResponseInterface
    {
        (new FavoritoModel())->quitar((int) $this->usuarioId(), $ofertaId);

        return $this->exito(['oferta_id' => $ofertaId, 'favorito' => false]);
    }
}
