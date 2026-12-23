<?php

declare(strict_types=1);

namespace App\Libraries\Gateways;

/**
 * Contrato de la pasarela de pago para la COMPRA DE PLANES por parte de las
 * pymes. El Portal depende solo de esta interfaz, no de la pasarela concreta.
 *
 * Implementaciones:
 *  - PagoPlanGatewayFake: checkout SIMULADO (sin credenciales ni cobros reales).
 *  - PagoPlanGatewayMercadoPago: real, con credenciales (ver biotour.pagoPlanGateway).
 *
 * Se selecciona en Config\Services::pagoPlanGateway() segun biotour.pagoPlanGateway.
 */
interface PagoPlanGatewayInterface
{
    /**
     * Crea una "preferencia"/orden de pago y devuelve a donde enviar al comprador.
     *
     * @param array $datos ['referencia'=>string, 'monto'=>int, 'titulo'=>string,
     *                      'urlRetorno'=>string, 'urlCancelar'=>string]
     *
     * @return array ['url' => string, 'referencia' => string]
     */
    public function crearPreferencia(array $datos): array;

    /**
     * Estado del pago identificado por su referencia.
     *
     * @return string 'pagado' | 'pendiente' | 'rechazado'
     */
    public function verificarPago(string $referencia): string;

    /** Codigo del medio de pago para guardar en venta_plan.medio_pago. */
    public function medioPago(): string;

    /** Nombre legible del medio de pago (para la UI). */
    public function nombre(): string;

    /** true si es una pasarela simulada (la UI muestra el aviso "modo demo"). */
    public function esSimulado(): bool;
}
