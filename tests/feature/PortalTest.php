<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\Support\BaseBiotourTestCase;

/**
 * @internal
 */
final class PortalTest extends BaseBiotourTestCase
{
    public function testHomeCarga(): void
    {
        $resultado = $this->get('/');
        $resultado->assertStatus(200);
        $resultado->assertSee('Region del');
    }

    public function testBuscarCarga(): void
    {
        $this->get('buscar')->assertStatus(200);
    }

    public function testFichaDeOfertaPublicada(): void
    {
        $resultado = $this->get('ofertas/cabana-ribera-del-biobio');
        $resultado->assertStatus(200);
        $resultado->assertSee('Cabaña ribera del Biobio');
    }

    public function testComunaDeshabilitadaMuestraProximamente(): void
    {
        $resultado = $this->get('comunas/antuco');
        $resultado->assertStatus(200);
        $resultado->assertSee('Proximamente');
    }

    public function testComunaHabilitadaListaOfertas(): void
    {
        $this->get('comunas/santa-barbara')->assertStatus(200);
    }
}
