<?php

declare(strict_types=1);

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Configuracion propia de BioTour. Las propiedades se pueden sobrescribir
 * desde .env con el prefijo "biotour." (p. ej. biotour.imagenesSoloRegistrados).
 */
class Biotour extends BaseConfig
{
    /**
     * Si es true, las fotos de las ofertas solo se muestran completas a usuarios
     * registrados (a los visitantes se les sirve una miniatura difuminada).
     * Hoy en false: las fotos se ven para todos y se protegen con marca de agua.
     */
    public bool $imagenesSoloRegistrados = false;

    /** El portal publico es instalable (hoy apagado; solo /admin es PWA). */
    public bool $pwaPublica = false;

    /** Implementacion del gateway de reserva: 'fake' | 'real'. */
    public string $reservaGateway = 'fake';

    /**
     * Pasarela de pago para la COMPRA DE PLANES de las pymes: 'fake' | 'mercadopago'.
     * Hoy 'fake': checkout simulado (sin credenciales ni cobros reales). Para activar
     * el cobro real: implementar PagoPlanGatewayMercadoPago, cargar las credenciales
     * de abajo y poner biotour.pagoPlanGateway=mercadopago en .env.
     */
    public string $pagoPlanGateway = 'fake';

    /** Credenciales de Mercado Pago (vacio = modo simulado). */
    public string $mercadoPagoPublicKey   = '';
    public string $mercadoPagoAccessToken = '';
    /** Ambiente de Mercado Pago: 'sandbox' (pruebas) | 'produccion'. */
    public string $mercadoPagoAmbiente = 'sandbox';

    /**
     * Getnet PREPARADO (aun sin usar): cobro de las RESERVAS que reciben las
     * pymes/emprendedores. La integracion vive en el modulo de reservas (grupo B);
     * aqui solo dejamos lista la configuracion y venta_plan.medio_pago acepta 'getnet'.
     */
    public bool $getnetHabilitado = false;
    public string $getnetMerchantId = '';
    public string $getnetApiKey     = '';
    /** Ambiente de Getnet: 'sandbox' (pruebas) | 'produccion'. */
    public string $getnetAmbiente = 'sandbox';

    /** Telefono WhatsApp de BioTour (formato internacional sin +). */
    public string $whatsapp = '56993055993';

    /** Google OAuth 2.0 (vacio = boton oculto). */
    public string $googleClientId = '';
    public string $googleClientSecret = '';
    public string $googleRedirectUri = 'http://localhost:8080/auth/google/callback';

    /**
     * Client IDs OAuth de la app movil (Expo/Android/iOS), separados por coma.
     * La API acepta un id_token de Google cuyo "aud" este en esta lista (o sea
     * el googleClientId web). Se configura en .env como biotour.googleAppClientIds.
     */
    public string $googleAppClientIds = '';

    /** Facebook Login (vacio = boton oculto). Solo requiere permisos email + public_profile. */
    public string $facebookClientId = '';
    public string $facebookClientSecret = '';
    public string $facebookRedirectUri = 'http://localhost:8080/auth/facebook/callback';

    /** Google Analytics 4: ID de medicion (G-XXXXXXXX). Vacio = sin seguimiento. */
    public string $ga4MedicionId = '';

    /** Google Maps JavaScript API key. Vacio = se usa el mapa OpenStreetMap actual. */
    public string $googleMapsApiKey = '';

    /** Umbral de estrellas que exige evidencia en una resena (<=). */
    public int $resenaUmbralEvidencia = 2;

    /** Maximo de 5 MB por foto subida (en bytes). */
    public int $maxBytesFoto = 5242880;

    /**
     * Cuentas bancarias EN STAND BY: por tema legal no se expone la cuenta en el
     * sitio. La forma de cobro la coordina la pyme por mensaje; la plataforma solo
     * entrega una palabra clave de confirmacion (ver reserva.codigo_confirmacion).
     */
    public bool $cuentasBancariasVisibles = false;

    /** Banners/slider del hero activos en el portal. */
    public bool $bannersActivos = true;

    /** Maximo de fotos en el slider del hero. */
    public int $bannerMaxActivos = 5;

    /** Slug del plan maximo: solo estas pymes pueden aparecer en el banner del hero. */
    public string $planMaximoSlug = 'socio-biotour';

    /** Plazo para pagar/confirmar una reserva antes de que expire (horas). */
    public int $reservaPlazoPagoHoras = 2;

    /**
     * Enfriamiento con la MISMA pyme: tras una reserva, el viajero puede volver a
     * reservar con esa misma pyme recien pasadas estas horas (evita bloqueos/abuso).
     */
    public int $reservaCooldownPymeHoras = 5;

    /** Palabras clave (naturaleza) para generar el codigo de confirmacion de reserva. */
    public array $palabrasConfirmacion = [
        'arbol', 'rio', 'bosque', 'sendero', 'montana', 'laguna', 'cascada',
        'raices', 'nativo', 'brote', 'cumbre', 'vertiente',
    ];

    /**
     * Idiomas disponibles en el portal (codigo => nombre nativo). El codigo debe
     * coincidir con una carpeta en app/Language/ y estar en App::$supportedLocales.
     */
    public array $idiomas = [
        'es'  => 'Español',
        'en'  => 'English',
        'pt'  => 'Português',
    ];

    public function idiomaValido(string $codigo): bool
    {
        return isset($this->idiomas[$codigo]);
    }

    /**
     * Monedas para mostrar precios en el portal. CLP es la base (clp_por_unidad=1).
     * Para el resto, clp_por_unidad = cuantos CLP vale 1 unidad de esa moneda.
     * Son valores REFERENCIALES para orientar al viajero; el cobro real es en CLP.
     * Editables: se pueden sobreescribir con la clave 'monedas_tasas' en parametro.
     */
    public array $monedas = [
        'CLP' => ['nombre' => 'Peso chileno', 'simbolo' => '$',   'clp_por_unidad' => 1,    'decimales' => 0],
        'USD' => ['nombre' => 'Dólar (USD)',  'simbolo' => 'US$', 'clp_por_unidad' => 950,  'decimales' => 2],
        'EUR' => ['nombre' => 'Euro (EUR)',   'simbolo' => '€',   'clp_por_unidad' => 1030, 'decimales' => 2],
        'BRL' => ['nombre' => 'Real (BRL)',   'simbolo' => 'R$',  'clp_por_unidad' => 175,  'decimales' => 2],
    ];

    public function monedaValida(string $codigo): bool
    {
        return isset($this->monedas[strtoupper($codigo)]);
    }

    public function googleConfigurado(): bool
    {
        return $this->googleClientId !== '' && $this->googleClientSecret !== '';
    }

    public function facebookConfigurado(): bool
    {
        return $this->facebookClientId !== '' && $this->facebookClientSecret !== '';
    }

    public function ga4Configurado(): bool
    {
        return trim($this->ga4MedicionId) !== '';
    }

    public function mapsConfigurado(): bool
    {
        return trim($this->googleMapsApiKey) !== '';
    }
}
