<?php

declare(strict_types=1);

/**
 * Nonce de CSP para los <script> embebidos.
 *
 * Se genera UNA vez por peticion (static) y lo comparten las vistas (que lo
 * ponen en cada <script nonce="...">) y el filtro CabecerasSeguras (que lo
 * incluye en la cabecera Content-Security-Policy). Asi script-src puede exigir
 * nonce en vez de 'unsafe-inline'.
 */
if (! function_exists('csp_nonce')) {
    function csp_nonce(): string
    {
        static $nonce = null;
        if ($nonce === null) {
            $nonce = base64_encode(random_bytes(16));
        }

        return $nonce;
    }
}
