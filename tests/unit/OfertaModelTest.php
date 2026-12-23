<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\OfertaModel;
use Tests\Support\BaseBiotourTestCase;

/**
 * @internal
 */
final class OfertaModelTest extends BaseBiotourTestCase
{
    public function testBuscarSoloDevuelvePublicadas(): void
    {
        $model = new OfertaModel();
        [$ofertas, $total] = $model->buscar([], 1, 50);
        $this->assertGreaterThan(0, $total);
        foreach ($ofertas as $o) {
            $this->assertSame('publicada', $o['estado']);
        }
    }

    public function testFiltroPorComuna(): void
    {
        $model = new OfertaModel();
        [$ofertas] = $model->buscar(['comuna' => 'santa-barbara'], 1, 50);
        $this->assertNotEmpty($ofertas);
        foreach ($ofertas as $o) {
            $this->assertSame('santa-barbara', $o['comuna_slug']);
        }
    }

    public function testFiltroPorPrecioMaximo(): void
    {
        $model = new OfertaModel();
        [$ofertas] = $model->buscar(['precio_max' => 20000], 1, 50);
        foreach ($ofertas as $o) {
            $this->assertLessThanOrEqual(20000, (int) $o['precio_base']);
        }
    }

    public function testRatingEsNullSinResenas(): void
    {
        // No se inventa calificacion: una oferta sin resenas publicadas tiene rating = null.
        $model = new OfertaModel();
        $oferta = $model->porSlug('tarde-de-relax-y-tinaja');
        $this->assertNull($oferta['rating']);
    }

    public function testRatingSeCalculaConResenasPublicadas(): void
    {
        // Una oferta con resenas publicadas sí expone promedio y total.
        $model = new OfertaModel();
        $oferta = $model->porSlug('cabana-ribera-del-biobio');
        $this->assertIsArray($oferta['rating']);
        $this->assertArrayHasKey('promedio', $oferta['rating']);
        $this->assertGreaterThan(0, $oferta['rating']['total']);
    }
}
