<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

/**
 * PWA del panel (alcance /admin). Manifest, service worker y pagina offline
 * servidos por rutas de CI4. El portal publico NO es instalable.
 */
class Pwa extends BaseController
{
    public function manifest()
    {
        $manifest = [
            'name'             => 'BioTour Gestión',
            'short_name'       => 'BioTour',
            'lang'             => 'es-CL',
            'description'      => 'Panel de gestion de BioTour: ofertas, pymes, reservas y comisiones.',
            'id'               => '/admin/',
            'scope'            => '/admin/',
            'start_url'        => '/admin/?source=pwa',
            'display'          => 'standalone',
            'orientation'      => 'any',
            'theme_color'      => '#243318',
            'background_color' => '#f6f3ec',
            'icons'            => [
                ['src' => base_url('assets/pwa/icono-192.png'), 'sizes' => '192x192', 'type' => 'image/png'],
                ['src' => base_url('assets/pwa/icono-512.png'), 'sizes' => '512x512', 'type' => 'image/png'],
                ['src' => base_url('assets/pwa/icono-maskable-512.png'), 'sizes' => '512x512', 'type' => 'image/png', 'purpose' => 'maskable'],
            ],
            'screenshots' => [
                ['src' => base_url('assets/pwa/captura-wide.png'), 'sizes' => '1280x720', 'type' => 'image/png', 'form_factor' => 'wide'],
                ['src' => base_url('assets/pwa/captura-narrow.png'), 'sizes' => '720x1280', 'type' => 'image/png', 'form_factor' => 'narrow'],
            ],
            'shortcuts' => [
                ['name' => 'Ofertas', 'url' => '/admin/ofertas'],
                ['name' => 'Solicitudes', 'url' => '/admin/cambios'],
            ],
        ];

        return $this->response
            ->setContentType('application/manifest+json')
            ->setBody(json_encode($manifest, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT));
    }

    public function serviceWorker()
    {
        // Generado inline (no como vista) para evitar que el decorador DEBUG-VIEW
        // de CI4 inyecte comentarios HTML dentro del JavaScript del service worker.
        $css     = base_url('assets/css/app.css');
        $bs      = base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js');
        $lucide  = base_url('assets/vendor/lucide/lucide.min.js');
        $chart   = base_url('assets/vendor/chartjs/chart.umd.js');
        $faCss   = base_url('assets/vendor/fontawesome/css/fontawesome.min.css');
        $adminJs = base_url('assets/js/admin.js');
        $inter   = base_url('assets/fonts/inter-variable.woff2');
        $fraunces= base_url('assets/fonts/fraunces-variable.woff2');
        $ic192   = base_url('assets/pwa/icono-192.png');
        $ic512   = base_url('assets/pwa/icono-512.png');
        $offline = site_url('admin/offline');

        $js = <<<JS
// BioTour Gestión · Service Worker (alcance /admin/)
// Cachea SOLO recursos estaticos y la pagina offline. NUNCA HTML autenticado,
// datos de pymes, cuentas bancarias, comprobantes ni JSON del panel.
const VERSION = 'biotour-admin-v1';
const APP_SHELL = [
  '{$css}', '{$bs}', '{$lucide}', '{$chart}', '{$faCss}', '{$adminJs}',
  '{$inter}', '{$fraunces}', '{$ic192}', '{$ic512}', '{$offline}'
];

self.addEventListener('install', (e) => {
  e.waitUntil(caches.open(VERSION).then((c) => c.addAll(APP_SHELL).catch(() => {})));
  self.skipWaiting();
});

self.addEventListener('activate', (e) => {
  e.waitUntil(
    caches.keys().then((claves) => Promise.all(
      claves.filter((k) => k !== VERSION).map((k) => caches.delete(k))
    )).then(() => self.clients.claim())
  );
});

self.addEventListener('message', (e) => {
  if (e.data && e.data.tipo === 'skip-waiting') self.skipWaiting();
});

function esRecursoEstatico(url) {
  return /\\.(css|js|woff2?|ttf|png|jpg|jpeg|webp|svg|ico)\$/i.test(url.pathname);
}

self.addEventListener('fetch', (e) => {
  const req = e.request;
  if (req.method !== 'GET') return;
  const url = new URL(req.url);

  // 1) Recursos estaticos: cache-first
  if (esRecursoEstatico(url)) {
    e.respondWith(
      caches.match(req).then((hit) => hit || fetch(req).then((resp) => {
        const copia = resp.clone();
        caches.open(VERSION).then((c) => c.put(req, copia));
        return resp;
      }).catch(() => caches.match('{$offline}')))
    );
    return;
  }

  // 2) Navegaciones (HTML): network-first con caida a offline. NO se cachea HTML.
  if (req.mode === 'navigate') {
    e.respondWith(fetch(req).catch(() => caches.match('{$offline}')));
    return;
  }

  // 3) Resto (JSON del panel, etc.): red directa, sin cache.
});
JS;

        return $this->response
            ->setContentType('application/javascript')
            ->setHeader('Service-Worker-Allowed', '/admin/')
            ->setHeader('Cache-Control', 'no-cache')
            ->setBody($js);
    }

    public function offline()
    {
        return view('admin/offline', ['titulo' => 'Sin conexion · BioTour Gestión']);
    }
}
