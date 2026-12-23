<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseFilters
{
    /**
     * Configures aliases for Filter classes to
     * make reading things nicer and simpler.
     *
     * @var array<string, class-string|list<class-string>>
     *
     * [filter_name => classname]
     * or [filter_name => [classname1, classname2, ...]]
     */
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,
        // BioTour
        'auth'          => \App\Filters\Autenticacion::class,
        'rol'           => \App\Filters\Rol::class,
        'cabeceras'     => \App\Filters\CabecerasSeguras::class,
        'detectaridioma' => \App\Filters\DetectarIdioma::class,
        // API v1
        'apicors'       => \App\Filters\ApiCors::class,
        'apiauth'       => \App\Filters\ApiAuth::class,
        'apirol'        => \App\Filters\ApiRol::class,
    ];

    /**
     * List of special required filters.
     *
     * The filters listed here are special. They are applied before and after
     * other kinds of filters, and always applied even if a route does not exist.
     *
     * Filters set by default provide framework functionality. If removed,
     * those functions will no longer work.
     *
     * @see https://codeigniter.com/user_guide/incoming/filters.html#provided-filters
     *
     * @var array{before: list<string>, after: list<string>}
     */
    public array $required = [
        'before' => [
            'forcehttps', // Force Global Secure Requests
            'pagecache',  // Web Page Caching
        ],
        'after' => [
            'pagecache',   // Web Page Caching
            'performance', // Performance Metrics
            'toolbar',     // Debug Toolbar
        ],
    ];

    /**
     * List of filter aliases that are always
     * applied before and after every request.
     *
     * @var array{
     *     before: array<string, array{except: list<string>|string}>|list<string>,
     *     after: array<string, array{except: list<string>|string}>|list<string>
     * }
     */
    public array $globals = [
        'before' => [
            'csrf' => ['except' => ['api/*', 'planes/pago/webhook']],
            // 'honeypot',
            // 'invalidchars',
        ],
        'after' => [
            'cabeceras', // cabeceras de seguridad en todas las respuestas
            // 'honeypot',
        ],
    ];

    /**
     * List of filter aliases that works on a
     * particular HTTP method (GET, POST, etc.).
     *
     * Example:
     * 'POST' => ['foo', 'bar']
     *
     * If you use this, you should disable auto-routing because auto-routing
     * permits any HTTP method to access a controller. Accessing the controller
     * with a method you don't expect could bypass the filter.
     *
     * @var array<string, list<string>>
     */
    public array $methods = [];

    /**
     * List of filter aliases that should run on any
     * before or after URI patterns.
     *
     * Example:
     * 'isLoggedIn' => ['before' => ['account/*', 'profiles/*']]
     *
     * @var array<string, array<string, list<string>>>
     */
    public array $filters = [
        // CORS de la API por patrón de URI (no solo por grupo de rutas): así el
        // filtro corre ANTES del enrutado y responde el preflight OPTIONS aunque
        // no exista una ruta para ese metodo. Sin esto, OPTIONS /api/* devolvia
        // 404 sin cabeceras CORS y el navegador bloqueaba POST/PUT y cualquier
        // request con Authorization (la app movil nativa no se ve afectada).
        'apicors' => [
            'before' => ['api/*'],
            'after'  => ['api/*'],
        ],
        // Deteccion de idioma del navegador en la primera visita al portal.
        // El propio filtro se salta api/* y admin/* y respeta la eleccion manual.
        'detectaridioma' => [
            'before' => ['*'],
        ],
    ];
}
