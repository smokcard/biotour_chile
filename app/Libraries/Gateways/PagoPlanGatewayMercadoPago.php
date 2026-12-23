<?php

declare(strict_types=1);

namespace App\Libraries\Gateways;

use Config\Services;

/**
 * Pasarela de pago REAL para la compra de planes, con Mercado Pago (Checkout Pro).
 *
 * Deja todo listo: solo faltan las credenciales. Para activarla:
 *   1) En .env:
 *        biotour.pagoPlanGateway   = mercadopago
 *        biotour.mercadoPagoAccessToken = APP_USR-...   (o TEST-... en sandbox)
 *        biotour.mercadoPagoPublicKey   = APP_USR-...   (o TEST-...)
 *        biotour.mercadoPagoAmbiente    = sandbox | produccion
 *   2) Listo: Config\Services::pagoPlanGateway() ya elige esta clase cuando
 *      biotour.pagoPlanGateway=mercadopago y la clase existe.
 *
 * Sin access token configurado NO cobra: lo registra en el log y el Portal lo
 * trata como pago pendiente (nunca activa un plan sin confirmacion de MP).
 *
 * Docs: https://www.mercadopago.cl/developers (Checkout Pro / Preferencias y Pagos).
 */
class PagoPlanGatewayMercadoPago implements PagoPlanGatewayInterface
{
    private const API = 'https://api.mercadopago.com';

    private string $accessToken;
    private string $ambiente;

    public function __construct()
    {
        $cfg               = config('Biotour');
        $this->accessToken = trim($cfg->mercadoPagoAccessToken);
        $this->ambiente    = $cfg->mercadoPagoAmbiente === 'produccion' ? 'produccion' : 'sandbox';
    }

    public function crearPreferencia(array $datos): array
    {
        $ref         = (string) ($datos['referencia'] ?? '');
        $monto       = (int) ($datos['monto'] ?? 0);
        $titulo      = (string) ($datos['titulo'] ?? 'Plan BioTour');
        $urlRetorno  = (string) ($datos['urlRetorno'] ?? site_url('planes'));
        $urlCancelar = (string) ($datos['urlCancelar'] ?? site_url('planes'));

        if ($this->accessToken === '') {
            // Sin credenciales no se puede crear la orden: se queda en el checkout
            // interno (no activa nada) y se avisa en el log.
            log_message('error', '[mercadopago] Falta biotour.mercadoPagoAccessToken: no se puede crear la preferencia.');

            return ['url' => site_url('planes/checkout/' . rawurlencode($ref)), 'referencia' => $ref];
        }

        $cuerpo = [
            'items' => [[
                'title'       => $titulo,
                'quantity'    => 1,
                'currency_id' => 'CLP',
                'unit_price'  => $monto,
            ]],
            'external_reference' => $ref,
            'back_urls'          => [
                'success' => $urlRetorno,
                'pending' => $urlRetorno,
                'failure' => $urlCancelar,
            ],
            'auto_return'      => 'approved',
            'notification_url' => site_url('planes/pago/webhook'),
        ];

        try {
            $resp = $this->cliente()->post(self::API . '/checkout/preferences', [
                'headers' => ['Content-Type' => 'application/json'],
                'body'    => json_encode($cuerpo),
                'http_errors' => false,
            ]);
            $data = json_decode((string) $resp->getBody(), true) ?: [];

            // En sandbox se usa sandbox_init_point; en produccion, init_point.
            $url = $this->ambiente === 'produccion'
                ? ($data['init_point'] ?? '')
                : ($data['sandbox_init_point'] ?? $data['init_point'] ?? '');

            if ($url === '') {
                log_message('error', '[mercadopago] Respuesta sin init_point: {r}', ['r' => (string) $resp->getBody()]);

                return ['url' => site_url('planes/checkout/' . rawurlencode($ref)), 'referencia' => $ref];
            }

            return ['url' => $url, 'referencia' => $ref];
        } catch (\Throwable $e) {
            log_message('error', '[mercadopago] crearPreferencia fallo: {m}', ['m' => $e->getMessage()]);

            return ['url' => site_url('planes/checkout/' . rawurlencode($ref)), 'referencia' => $ref];
        }
    }

    public function verificarPago(string $referencia): string
    {
        if ($this->accessToken === '') {
            return 'pendiente';
        }

        try {
            $resp = $this->cliente()->get(self::API . '/v1/payments/search', [
                'query'       => ['external_reference' => $referencia, 'sort' => 'date_created', 'criteria' => 'desc'],
                'http_errors' => false,
            ]);
            $data    = json_decode((string) $resp->getBody(), true) ?: [];
            $estado  = $data['results'][0]['status'] ?? '';

            return match ($estado) {
                'approved'                          => 'pagado',
                'pending', 'in_process', 'authorized' => 'pendiente',
                default                             => $estado === '' ? 'pendiente' : 'rechazado',
            };
        } catch (\Throwable $e) {
            log_message('error', '[mercadopago] verificarPago fallo: {m}', ['m' => $e->getMessage()]);

            return 'pendiente';
        }
    }

    /**
     * Consulta un pago por su id (lo usa el webhook de MP) y devuelve la
     * referencia (external_reference) y el estado normalizado.
     *
     * @return array{referencia:string, estado:string}
     */
    public function pagoPorId(string $pagoId): array
    {
        if ($this->accessToken === '' || $pagoId === '') {
            return ['referencia' => '', 'estado' => 'pendiente'];
        }

        try {
            $resp = $this->cliente()->get(self::API . '/v1/payments/' . rawurlencode($pagoId), ['http_errors' => false]);
            $data = json_decode((string) $resp->getBody(), true) ?: [];
            $st   = $data['status'] ?? '';

            return [
                'referencia' => (string) ($data['external_reference'] ?? ''),
                'estado'     => $st === 'approved' ? 'pagado' : ($st === '' ? 'pendiente' : $st),
            ];
        } catch (\Throwable $e) {
            log_message('error', '[mercadopago] pagoPorId fallo: {m}', ['m' => $e->getMessage()]);

            return ['referencia' => '', 'estado' => 'pendiente'];
        }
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
        return false;
    }

    /** Cliente HTTP con el token de MP ya puesto. */
    private function cliente()
    {
        return Services::curlrequest([
            'timeout'     => 15,
            'headers'     => ['Authorization' => 'Bearer ' . $this->accessToken],
        ], null, null, false);
    }
}
