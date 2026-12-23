<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Libraries\Gateways\ReservaGatewayFake;
use Tests\Support\BaseBiotourTestCase;

/**
 * @internal
 */
final class GatewayTest extends BaseBiotourTestCase
{
    public function testContactoNuncaVisibleConFake(): void
    {
        $gw = new ReservaGatewayFake();
        $this->assertFalse($gw->contactoVisible(1, null));
        $this->assertFalse($gw->contactoVisible(1, 1));
    }

    public function testOfertasDisponiblesDevuelvePublicadas(): void
    {
        $gw = new ReservaGatewayFake();
        $ids = $gw->ofertasDisponibles(date('Y-m-d'), date('Y-m-d', strtotime('+1 day')), 2);
        $this->assertNotEmpty($ids);
        $this->assertContainsOnly('int', $ids);
    }

    public function testUrlReservarApuntaAlOtroModulo(): void
    {
        $gw = new ReservaGatewayFake();
        $this->assertStringContainsString('reservar/5', $gw->urlReservar(5));
    }
}
