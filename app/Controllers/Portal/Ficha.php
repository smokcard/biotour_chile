<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Models\OfertaModel;
use App\Models\PymeModel;
use App\Models\ResenaModel;

class Ficha extends BaseController
{
    public function ver(string $slug)
    {
        $oferta = (new OfertaModel())->porSlug($slug);
        if (! $oferta || $oferta['estado'] !== 'publicada') {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Oferta no encontrada');
        }

        // Regla servidor: el contacto/direccion exacta se ocultan hasta reserva pagada+validada.
        $contactoVisible = service('reservaGateway')->contactoVisible((int) $oferta['id'], usuario_id());
        if (! $contactoVisible) {
            unset($oferta['direccion_exacta']); // NO viaja en el HTML
        }

        $ofertaModel = new OfertaModel();
        $comunaId    = (int) ($oferta['comuna_id'] ?? 0);
        $ofertaId    = (int) $oferta['id'];

        // Recomendaciones EN EL MISMO LUGAR (comuna): experiencias y gastronomia cerca.
        $experienciasCerca = $ofertaModel->cercaEnComuna($comunaId, $ofertaId, 4, [], ['gastronomia', 'alojamientos']);
        $gastronomiaCerca  = $ofertaModel->cercaEnComuna($comunaId, $ofertaId, 4, ['gastronomia']);

        // Si la oferta no trae coordenadas, cae al punto que la pyme fijo en su panel.
        if (empty($oferta['latitud']) && ! empty($oferta['pyme_id'])) {
            $pyme = (new PymeModel())->find((int) $oferta['pyme_id']);
            if ($pyme && $pyme['latitud'] !== null && $pyme['latitud'] !== '') {
                $oferta['latitud']  = $pyme['latitud'];
                $oferta['longitud'] = $pyme['longitud'];
            }
        }

        return $this->render('portal/ficha', [
            'titulo'            => esc($oferta['nombre']) . ' · BioTour',
            'descripcion'       => recorta($oferta['descripcion'], 150),
            'canonical'         => current_url(),
            'oferta'            => $oferta,
            'contactoVisible'   => $contactoVisible,
            'urlReservar'       => service('reservaGateway')->urlReservar($ofertaId),
            'resenas'           => $this->resenasConFotos($ofertaId),
            'experienciasCerca' => $experienciasCerca,
            'gastronomiaCerca'  => $gastronomiaCerca,
            'jsonLd'            => $this->datosEstructurados($oferta),
        ]);
    }

    /** Resenas publicadas de la oferta con sus fotos (evidencias) adjuntas. */
    private function resenasConFotos(int $ofertaId): array
    {
        $model   = new ResenaModel();
        $resenas = $model->publicadasDeOferta($ofertaId);
        $fotos   = $model->evidenciasDe(array_map(static fn ($r) => (int) $r['id'], $resenas));
        foreach ($resenas as &$r) {
            $r['fotos'] = $fotos[(int) $r['id']] ?? [];
        }
        unset($r);

        return $resenas;
    }

    /** Datos estructurados schema.org (Product) para rich snippets de Google. */
    private function datosEstructurados(array $oferta): array
    {
        $imagen = null;
        if (! empty($oferta['media'][0]['ruta'])) {
            $imagen = site_url('media/ofertas/' . basename($oferta['media'][0]['ruta']));
        }

        $datos = [
            '@context'    => 'https://schema.org',
            '@type'       => 'Product',
            'name'        => $oferta['nombre'],
            'description' => recorta($oferta['descripcion'] ?? '', 300),
            'category'    => $oferta['categoria'] ?? null,
            'offers'      => [
                '@type'         => 'Offer',
                'price'         => (int) ($oferta['precio_base'] ?? 0),
                'priceCurrency' => 'CLP',
                'availability'  => 'https://schema.org/InStock',
                'url'           => current_url(),
            ],
        ];
        if ($imagen) {
            $datos['image'] = $imagen;
        }
        if (! empty($oferta['comuna'])) {
            $datos['areaServed'] = ['@type' => 'City', 'name' => $oferta['comuna']];
        }
        if (! empty($oferta['rating']['promedio']) && ! empty($oferta['rating']['total'])) {
            $datos['aggregateRating'] = [
                '@type'       => 'AggregateRating',
                'ratingValue' => $oferta['rating']['promedio'],
                'reviewCount' => $oferta['rating']['total'],
                'bestRating'  => 5,
                'worstRating' => 1,
            ];
        }

        return $datos;
    }
}
