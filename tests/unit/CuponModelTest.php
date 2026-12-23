<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\CuponModel;
use Tests\Support\BaseBiotourTestCase;

/**
 * @internal
 */
final class CuponModelTest extends BaseBiotourTestCase
{
    public function testCuponPorcentajeDescuentaBien(): void
    {
        $model = new CuponModel();
        $r = $model->validar('BIENVENIDA10', 50000);
        $this->assertTrue($r['ok'], $r['error']);
        $this->assertSame(5000, $r['descuento']);   // 10% de 50000
        $this->assertSame(45000, $r['total']);
    }

    public function testCuponMontoRespetaMinimo(): void
    {
        $model = new CuponModel();
        // VERANO5000: $5.000 pero exige minimo $30.000
        $bajo = $model->validar('VERANO5000', 20000);
        $this->assertFalse($bajo['ok']);

        $ok = $model->validar('VERANO5000', 40000);
        $this->assertTrue($ok['ok'], $ok['error']);
        $this->assertSame(5000, $ok['descuento']);
        $this->assertSame(35000, $ok['total']);
    }

    public function testCuponInexistenteFalla(): void
    {
        $r = (new CuponModel())->validar('NOEXISTE', 50000);
        $this->assertFalse($r['ok']);
        $this->assertSame(0, $r['descuento']);
    }

    public function testDescuentoNuncaSuperaElTotal(): void
    {
        $model = new CuponModel();
        // monto justo en el minimo: el descuento fijo no deja total negativo
        $r = $model->validar('VERANO5000', 30000);
        $this->assertTrue($r['ok'], $r['error']);
        $this->assertSame(25000, $r['total']);
        $this->assertGreaterThanOrEqual(0, $r['total']);
    }
}
