<!DOCTYPE html>
<html lang="es-CL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= esc($titulo ?? 'Acceder · BioTour') ?></title>
    <meta name="theme-color" content="#4a5d23">
    <meta name="csrf-token" content="<?= csrf_hash() ?>" data-name="<?= csrf_token() ?>">
    <link rel="icon" href="<?= base_url('assets/img/favicon.svg') ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/fontawesome.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/brands.min.css') ?>">
    <link rel="stylesheet" href="<?= asset_ver('assets/css/app.css') ?>">
    <style>
        /* Transicion suave al navegar entre login / registro / recuperar (sin "carga dura"). */
        @view-transition { navigation: auto; }
        /* La imagen de la izquierda queda fija; solo el formulario hace cross-fade. */
        .bt-auth__visual { view-transition-name: bt-auth-visual; }
        @media (prefers-reduced-motion: reduce) {
            ::view-transition-group(*), ::view-transition-old(*), ::view-transition-new(*) { animation-duration: .001ms !important; }
        }
    </style>
    <?= $this->renderSection('head') ?>
</head>
<body class="bt-auth-body">
<?php
// Imagen del lado izquierdo: el primer banner activo; si no hay, el hero.
$imgAuth = null;
try {
    $b = (new \App\Models\BannerModel())->activos(1);
    if (! empty($b[0]['imagen_ruta']) && is_file(FCPATH . 'assets/' . $b[0]['imagen_ruta'])) {
        $imgAuth = base_url('assets/' . $b[0]['imagen_ruta']);
    }
} catch (\Throwable $e) {
}
$imgAuth ??= base_url('assets/img/hero.svg');
?>
<div class="bt-auth">
    <aside class="bt-auth__visual" style="background-image:url('<?= esc($imgAuth, 'attr') ?>')">
        <div class="bt-auth__velo"></div>
        <div class="bt-auth__texto">
            <p class="acento-script fs-3 mb-1">El turismo se vive en la</p>
            <h2 class="display-6 fw-bold mb-2">Región del Biobío</h2>
            <p class="fs-5 mb-0" style="max-width:34ch">Descubre experiencias, naturaleza y gastronomía del Biobío, y reserva directo con BioTour.</p>
        </div>
    </aside>

    <main class="bt-auth__form" id="contenido">
        <div class="bt-auth__contenido">
            <a href="<?= site_url('/') ?>" class="d-inline-block mb-4" aria-label="BioTour, inicio">
                <img src="<?= base_url('assets/img/logo-biotour-verde.png') ?>" alt="BioTour" style="height:2.6rem;width:auto">
            </a>
            <?= $this->renderSection('contenido') ?>
            <p class="mt-4 mb-0 small"><a class="text-muted text-decoration-none" href="<?= site_url('/') ?>"><i data-lucide="arrow-left" style="width:14px;vertical-align:-2px"></i> Volver al inicio</a></p>
        </div>
    </main>
</div>

<script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/lucide/lucide.min.js') ?>"></script>
<script src="<?= asset_ver('assets/js/csp-ui.js') ?>"></script>
<script nonce="<?= csp_nonce() ?>">if (window.lucide) { lucide.createIcons(); }</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
