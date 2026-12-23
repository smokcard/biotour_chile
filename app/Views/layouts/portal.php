<!DOCTYPE html>
<?php
$htmlLang = ['es' => 'es-CL', 'en' => 'en', 'pt' => 'pt-BR'][session('locale') ?: 'es'] ?? 'es-CL';
?>
<html lang="<?= esc($htmlLang, 'attr') ?>">
<head>
    <!-- google analytics 4 -->
    <script async src="https://www.googletagmanager.com/gtm.js?id=GTM-TZZBDWSQ"></script>
    <script nonce="<?= csp_nonce() ?>">
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
    </script>


    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= esc($titulo ?? 'BioTour · Turismo de la Región del Biobío') ?></title>
    <meta name="description" content="<?= esc($descripcion ?? 'Descubre experiencias, alojamientos y gastronomía en la Provincia del Biobío. Reserva con BioTour.') ?>">
    <meta name="theme-color" content="#4a5d23">
    <meta name="csrf-token" content="<?= csrf_hash() ?>" data-name="<?= csrf_token() ?>">
    <link rel="icon" href="<?= base_url('assets/img/favicon.svg') ?>" type="image/svg+xml">
    <script nonce="<?= csp_nonce() ?>">window.BT_BASE = "<?= base_url('/') ?>".replace(/\/?$/, '/');</script>

    <!-- Open Graph -->
    <meta property="og:title" content="<?= esc($titulo ?? 'BioTour') ?>">
    <meta property="og:description" content="<?= esc($descripcion ?? 'Turismo de la Región del Biobío') ?>">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_CL">
    <?php // Canonical en todas las paginas: la pasada por el controlador, o la URL actual sin query. ?>
    <link rel="canonical" href="<?= esc($canonical ?? current_url(), 'attr') ?>">

    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/fontawesome.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/brands.min.css') ?>">
    <link rel="stylesheet" href="<?= asset_ver('assets/css/app.css') ?>">

    <?php // Motion BioTour: habilita las animaciones de entrada por scroll solo si el usuario no pidio menos movimiento. ?>
    <script nonce="<?= csp_nonce() ?>">(function(){if(!window.matchMedia||!matchMedia('(prefers-reduced-motion: reduce)').matches){document.documentElement.classList.add('bt-anim');}})();</script>
    <style>
        /* Con Motion activo, el fade-on-load de las cards se reemplaza por un reveal al hacer scroll. */
        .bt-anim .bt-oferta.aparece { animation: none; }
        .bt-anim .bt-oferta:not(.bt-revelada),
        .bt-anim [data-reveal]:not(.bt-revelada) { opacity: 0; transform: translateY(16px); }
        .bt-oferta { transition: box-shadow .25s ease, transform .25s ease; }
        .bt-oferta:hover { transform: translateY(-4px); box-shadow: 0 14px 34px rgba(0,0,0,.12); }
    </style>

    <?php // Datos estructurados base: organizacion + sitio con buscador (SEO). ?>
    <script type="application/ld+json"><?= json_encode([
        '@context' => 'https://schema.org',
        '@type'    => 'WebSite',
        'name'     => 'BioTour',
        'url'      => base_url('/'),
        'potentialAction' => [
            '@type'       => 'SearchAction',
            'target'      => ['@type' => 'EntryPoint', 'urlTemplate' => base_url('buscar') . '?q={search_term_string}'],
            'query-input' => 'required name=search_term_string',
        ],
    ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>

    <?php // Datos estructurados (JSON-LD) especificos de la pagina, si la vista los aporta. ?>
    <?php if (! empty($jsonLd)): ?>
    <script type="application/ld+json"><?= is_string($jsonLd) ? $jsonLd : json_encode($jsonLd, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <?php endif; ?>

    <?php // Google Analytics 4 (solo si hay ID de medicion configurado en .env). ?>
    <?php $ga4 = config('Biotour')->ga4MedicionId; if (trim((string) $ga4) !== ''): ?>
    <script async src="https://www.googletagmanager.com/gtag/js?id=<?= esc($ga4, 'attr') ?>"></script>
    <script nonce="<?= csp_nonce() ?>">
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', '<?= esc($ga4, 'js') ?>', { anonymize_ip: true });
    </script>
    <?php endif; ?>

    <?= $this->renderSection('head') ?>
</head>
<body>
    <a class="saltar-contenido" href="#contenido">Saltar al contenido</a>

    <?= view('components/header') ?>

    <?= view('components/aviso_destacado') ?>

    <main id="contenido">
        <?= $this->renderSection('contenido') ?>
    </main>

    <?= view('components/footer') ?>

    <!-- Boton flotante WhatsApp -->
    <a class="bt-whatsapp" href="<?= esc(wa_link('Hola BioTour, quiero mas informacion.'), 'attr') ?>"
       target="_blank" rel="noopener" aria-label="Escribir a BioTour por WhatsApp">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
    </a>

    <!-- Boton volver arriba (aparece al bajar) -->
    <button class="bt-arriba" id="btnArriba" type="button" aria-label="Volver arriba" hidden>
        <i data-lucide="arrow-up" aria-hidden="true"></i>
    </button>
    <script nonce="<?= csp_nonce() ?>">
    (function () {
        var b = document.getElementById('btnArriba');
        if (!b) return;
        var ver = function () { b.hidden = window.scrollY < 500; };
        window.addEventListener('scroll', ver, { passive: true });
        b.addEventListener('click', function () { window.scrollTo({ top: 0, behavior: 'smooth' }); });
        ver();
    })();
    </script>

    <?= view('components/banner_cookies') ?>

    <script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/lucide/lucide.min.js') ?>"></script>
    <script src="<?= asset_ver('assets/js/confirmar.js') ?>"></script>
    <script src="<?= asset_ver('assets/js/csp-ui.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/motion/motion.min.js') ?>"></script>
    <script src="<?= asset_ver('assets/js/motion-biotour.js') ?>"></script>
    <script src="<?= asset_ver('assets/js/portal.js') ?>" type="module"></script>
    <script src="<?= base_url('assets/js/accesibilidad.js') ?>"></script>
    <?php if (autenticado() && es_rol('viajero')): ?>
    <script src="<?= asset_ver('assets/js/favoritos.js') ?>"></script>
    <?php endif; ?>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
