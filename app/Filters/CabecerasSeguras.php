<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Cabeceras de seguridad (seccion 10 del encargo): X-Content-Type-Options,
 * Referrer-Policy, Permissions-Policy, HSTS (solo produccion) y una CSP razonable.
 */
class CabecerasSeguras implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('X-Content-Type-Options', 'nosniff');
        $response->setHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->setHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        // Geolocalizacion permitida solo al propio origen (se usa en "cerca de mi")
        $response->setHeader('Permissions-Policy', 'geolocation=(self), camera=(), microphone=(), payment=()');

        if (ENVIRONMENT === 'production') {
            $response->setHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        // CSP: todo local (sin CDN). script-src SIN 'unsafe-inline': cada <script>
        // embebido lleva el nonce de csp_nonce() y los handlers inline se movieron a
        // JS externo (assets/js/csp-ui.js). style-src mantiene 'unsafe-inline' (muchos
        // estilos embebidos; el riesgo de inyeccion de estilos es mucho menor).
        // img-src ademas permite los avatares de los inicios de sesion sociales
        // (Google / Facebook / Instagram), que se sirven desde sus propios CDN.
        helper('csp');
        $nonce = csp_nonce();
        // Google Analytics / Tag Manager (analitica del portal): se sirven desde
        // sus propios hosts, por eso van explicitos en script/connect/img.
        $ga = 'https://www.googletagmanager.com https://www.google-analytics.com';
        $csp = "default-src 'self'; "
            . "img-src 'self' data: blob: https://*.tile.openstreetmap.org "
            . "https://*.googleusercontent.com https://platform-lookaside.fbsbx.com "
            . "https://*.fbcdn.net https://*.cdninstagram.com "
            . "https://www.google-analytics.com https://*.google-analytics.com; "
            . "style-src 'self' 'unsafe-inline'; "
            . "script-src 'self' 'nonce-{$nonce}' {$ga}; "
            . "font-src 'self'; "
            . "connect-src 'self' {$ga} https://*.google-analytics.com https://*.analytics.google.com; "
            . "object-src 'none'; "
            . "frame-src 'none'; "
            . "frame-ancestors 'self'; "
            . "base-uri 'self'; "
            . "form-action 'self'";
        $response->setHeader('Content-Security-Policy', $csp);

        return $response;
    }
}
