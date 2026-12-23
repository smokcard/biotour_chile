<?php

declare(strict_types=1);

namespace App\Libraries\Gateways;

/**
 * Pasarela de pago SIMULADA para la compra de planes.
 *
 * No usa credenciales ni hace cobros reales: envia al comprador a un checkout
 * propio (planes/checkout/<referencia>) que imita la pantalla de Mercado Pago.
 * Al confirmar ahi, verificarPago() devuelve 'pagado' y el Portal activa el plan.
 *
 * Para el cobro REAL: crear PagoPlanGatewayMercadoPago implements
 * PagoPlanGatewayInterface (usando el SDK/Checkout Pro de Mercado Pago con las
 * credenciales de biotour.mercadoPago*) y poner biotour.pagoPlanGateway=mercadopago.
 */
class PagoPlanGatewayFake implements PagoPlanGatewayInterface
{
    public function crearPreferencia(array $datos): array
    {
        $ref = (string) ($datos['referencia'] ?? '');

        // En el modo simulado el "checkout" es una pantalla propia del Portal.
        return [
            'url'        => site_url('planes/checkout/' . rawurlencode($ref)),
            'referencia' => $ref,
        ];
    }

    public function verificarPago(string $referencia): string
    {
        // El fake no consulta a nadie: el estado real lo decide la pyme en el
        // checkout simulado (boton Pagar). El Portal lee venta_plan.estado.
        return 'pagado';
    }

    public function medioPago(): string
    {
        return 'mercado_pago';
    }

    public function nombre(): string
    {
        return 'Mercado Pago';
    }

    public function esSimulado(): bool
    {
        return true;
    }
}
