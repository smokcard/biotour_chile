<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApi;
use App\Libraries\ApiTransform;
use App\Models\CategoriaModel;
use App\Models\OfertaModel;
use App\Models\ResenaModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Catalogo publico de la API v1: categorias y ofertas (listado con filtros,
 * destacados, cercania y ficha). Son recursos de lectura; requieren sesion
 * (la app siempre va autenticada) pero no un rol concreto.
 */
class Catalogo extends BaseApi
{
    public function categorias(): ResponseInterface
    {
        $cats = (new CategoriaModel())->todas();
        $salida = array_map(static fn ($c) => [
            'id'     => (int) $c['id'],
            'nombre' => $c['nombre'],
            'slug'   => $c['slug'],
            'icono'  => $c['icono'],
        ], $cats);

        return $this->exito($salida);
    }

    /** Listado/busqueda de ofertas con filtros y paginacion. */
    public function ofertas(): ResponseInterface
    {
        $get = $this->request->getGet();

        $pagina    = max(1, (int) ($get['page'] ?? 1));
        $porPagina = min(30, max(1, (int) ($get['por_pagina'] ?? 12)));

        $filtros = [
            'texto'      => isset($get['q']) ? trim((string) $get['q']) : null,
            'categoria'  => $get['categoria'] ?? null,
            'comuna'     => $get['comuna'] ?? null,
            'personas'   => isset($get['personas']) ? (int) $get['personas'] : null,
            'precio_min' => isset($get['precio_min']) ? (int) $get['precio_min'] : null,
            'precio_max' => isset($get['precio_max']) ? (int) $get['precio_max'] : null,
            'orden'      => in_array($get['orden'] ?? '', ['precio_asc', 'precio_desc', 'relevancia'], true)
                ? $get['orden'] : 'relevancia',
        ];

        [$datos, $total] = (new OfertaModel())->buscar($filtros, $pagina, $porPagina);

        return $this->paginado(ApiTransform::ofertas($datos), $total, $pagina, $porPagina);
    }

    public function destacados(): ResponseInterface
    {
        $limite = min(20, max(1, (int) ($this->request->getGet('limite') ?? 8)));
        $datos  = (new OfertaModel())->destacadas($limite);

        return $this->exito(ApiTransform::ofertas($datos));
    }

    /** Ofertas cercanas a una coordenada (lat/lng). */
    public function cerca(): ResponseInterface
    {
        $lat = $this->request->getGet('lat');
        $lng = $this->request->getGet('lng');

        if (! is_numeric($lat) || ! is_numeric($lng)) {
            return $this->error('coordenadas', 'Indica lat y lng validos.', 400);
        }

        $limite = min(30, max(1, (int) ($this->request->getGet('limite') ?? 12)));
        $datos  = (new OfertaModel())->cercaDe((float) $lat, (float) $lng, $limite);

        return $this->exito(ApiTransform::ofertas($datos));
    }

    /** Ficha de una oferta por id. */
    public function ficha(int $id): ResponseInterface
    {
        $oferta = (new OfertaModel())->porId($id);
        if (! $oferta) {
            return $this->noEncontrado('La oferta no existe o no esta disponible.');
        }

        $detalle = ApiTransform::oferta($oferta, true);

        // Relacionadas en la misma comuna (resumen).
        $relacionadas = (new OfertaModel())->cercaEnComuna(
            (int) $oferta['comuna_id'],
            (int) $oferta['id'],
            4
        );
        $detalle['relacionadas'] = ApiTransform::ofertas($relacionadas);

        // Resenas publicadas (promedio ya viene en 'rating').
        $resenaModel = new ResenaModel();
        $detalle['resenas']       = ApiTransform::resenas($resenaModel->publicadasDeOferta((int) $oferta['id'], 10));
        $detalle['resenas_total'] = $resenaModel->totalDeOferta((int) $oferta['id']);

        return $this->exito($detalle);
    }
}
