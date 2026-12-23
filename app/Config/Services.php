<?php

namespace Config;

use CodeIgniter\Config\BaseService;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
    /**
     * Gateway de reserva (modulo del otro grupo). Selecciona la implementacion
     * segun biotour.reservaGateway (fake | real). Ver docs/INTEGRACion.md.
     */
    public static function reservaGateway($getShared = true): \App\Libraries\Gateways\ReservaGatewayInterface
    {
        if ($getShared) {
            return static::getSharedInstance('reservaGateway');
        }

        $cfg = config('Biotour');
        if ($cfg->reservaGateway === 'real' && class_exists('\App\Libraries\Gateways\ReservaGatewayReal')) {
            return new \App\Libraries\Gateways\ReservaGatewayReal();
        }

        return new \App\Libraries\Gateways\ReservaGatewayFake();
    }

    /**
     * Pasarela de pago para la COMPRA DE PLANES de las pymes. Selecciona la
     * implementacion segun biotour.pagoPlanGateway (fake | mercadopago).
     * Hoy 'fake': checkout simulado sin credenciales ni cobros reales.
     */
    public static function pagoPlanGateway($getShared = true): \App\Libraries\Gateways\PagoPlanGatewayInterface
    {
        if ($getShared) {
            return static::getSharedInstance('pagoPlanGateway');
        }

        $cfg = config('Biotour');
        if ($cfg->pagoPlanGateway === 'mercadopago' && class_exists('\App\Libraries\Gateways\PagoPlanGatewayMercadoPago')) {
            return new \App\Libraries\Gateways\PagoPlanGatewayMercadoPago();
        }

        return new \App\Libraries\Gateways\PagoPlanGatewayFake();
    }
}
