<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\Support\BaseBiotourTestCase;

/**
 * Reglas de negocio clave: imagenes solo registrados, contacto oculto, filtro de rol.
 *
 * @internal
 */
final class ReglasNegocioTest extends BaseBiotourTestCase
{
    public function testVisitanteVeMiniaturaBloqueada(): void
    {
        // Sin sesion: la home debe mostrar el candado y el texto de registro.
        $resultado = $this->get('/');
        $resultado->assertStatus(200);
        $resultado->assertSee('Registrate gratis para ver las fotos');
    }

    public function testFichaNoFiltraDireccionExactaAVisitante(): void
    {
        // El contacto/direccion exacta NO debe viajar en el HTML para un visitante.
        $resultado = $this->get('ofertas/cabana-ribera-del-biobio');
        $resultado->assertStatus(200);
        $resultado->assertDontSee('Direccion exacta de ejemplo');
    }

    public function testAdminRedirigeSinSesion(): void
    {
        $resultado = $this->get('admin/dashboard');
        // El filtro de rol redirige al login del panel.
        $resultado->assertStatus(302);
        $resultado->assertRedirectTo(site_url('admin/login') . '?redirect=%2Fadmin%2Fdashboard');
    }

    public function testViajeroNoAccedeAlAdmin(): void
    {
        $sesion = ['usuario' => ['id' => 99, 'nombre' => 'Viajero', 'email' => 'v@e.cl', 'rol' => 'viajero']];
        $resultado = $this->withSession($sesion)->get('admin/dashboard');
        $resultado->assertStatus(302); // rol insuficiente -> redirige
    }

    public function testAdministradoraAccedeAlAdmin(): void
    {
        $sesion = ['usuario' => ['id' => 1, 'nombre' => 'Admin', 'email' => 'a@e.cl', 'rol' => 'administradora']];
        $resultado = $this->withSession($sesion)->get('admin/dashboard');
        $resultado->assertStatus(200);
        $resultado->assertSee('Dashboard');
    }
}
