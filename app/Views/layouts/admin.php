<!DOCTYPE html>
<html lang="es-CL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= esc($titulo ?? 'BioTour Gestión') ?></title>
    <meta name="theme-color" content="#243318">
    <meta name="csrf-token" content="<?= csrf_hash() ?>" data-name="<?= csrf_token() ?>">
    <link rel="icon" href="<?= base_url('assets/img/favicon.svg') ?>" type="image/svg+xml">

    <!-- PWA del panel (SOLO en /admin) -->
    <link rel="manifest" href="<?= site_url('admin/manifest.webmanifest') ?>">
    <link rel="apple-touch-icon" href="<?= base_url('assets/pwa/icono-180.png') ?>">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="BioTour">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="mobile-web-app-capable" content="yes">

    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/fontawesome.min.css') ?>">
    <link rel="stylesheet" href="<?= asset_ver('assets/css/app.css') ?>">
    <script nonce="<?= csp_nonce() ?>">window.BT_BASE = "<?= base_url('/') ?>".replace(/\/?$/, '/');</script>
    <?= $this->renderSection('head') ?>
</head>
<body>
<div class="admin">
    <!-- Barra lateral -->
    <aside class="admin__lateral" id="lateral" aria-label="Menu del panel">
        <div class="admin__marca d-flex align-items-center gap-2">
            <img class="admin__logo" src="<?= base_url('assets/img/logo-biotour-blanco.png') ?>" alt="BioTour" width="110" height="22">
            <span style="color:var(--bt-verde-lima); font-weight:600">Gestión</span>
        </div>
        <nav class="admin__nav">
            <?php
            $n = $seccion ?? '';
            $items = [
                ['dashboard', 'Dashboard', 'layout-dashboard', 'admin/dashboard'],
                ['reportes', 'Estadísticas', 'bar-chart-3', 'admin/reportes'],
                ['pymes', 'Pymes', 'store', 'admin/pymes'],
                ['ofertas', 'Ofertas', 'tent', 'admin/ofertas'],
                ['cambios', 'Solicitudes', 'git-pull-request', 'admin/cambios'],
                ['reservas', 'Reservas', 'calendar-check', 'admin/reservas'],
                ['pagos', 'Pagos', 'credit-card', 'admin/pagos'],
                ['mensajes', 'Mensajes', 'mail', 'admin/mensajes'],
                ['resenas', 'Reseñas', 'star', 'admin/resenas'],
                ['avisos', 'Avisos push', 'bell', 'admin/avisos'],
                ['banners', 'Banners', 'image', 'admin/banners'],
                ['cupones', 'Cupones', 'ticket-percent', 'admin/cupones'],
                ['planes', 'Planes', 'gem', 'admin/planes'],
                ['usuarios', 'Usuarios y roles', 'users', 'admin/usuarios'],
                ['catalogos', 'Catálogos', 'folder-tree', 'admin/catalogos'],
                // Comisiones oculta del menu (solo planes, sin comisiones). El codigo/rutas siguen existiendo.
                ['parametros', 'Parámetros', 'settings', 'admin/parametros'],
                ['contenido', 'Contenido', 'newspaper', 'admin/contenido'],
            ];
            foreach ($items as [$k, $txt, $ico, $url]): ?>
                <a href="<?= site_url($url) ?>" class="<?= $n === $k ? 'activo' : '' ?>">
                    <i data-lucide="<?= $ico ?>" aria-hidden="true"></i> <span><?= esc($txt) ?></span>
                </a>
            <?php endforeach; ?>
            <div class="admin__nav-titulo">Cuenta</div>
            <a href="<?= site_url('/') ?>"><i data-lucide="external-link"></i> <span>Ver sitio</span></a>
            <a href="<?= site_url('admin/logout') ?>"><i data-lucide="log-out"></i> <span>Cerrar sesión</span></a>
        </nav>
    </aside>

    <!-- Columna principal -->
    <div>
        <header class="admin__cabecera">
            <button class="boton-icono d-lg-none" id="btnMenu" aria-label="Abrir menu"><i data-lucide="menu"></i></button>
            <!-- Botones propios (modo app sin barra del navegador) -->
            <button class="boton-icono solo-standalone" data-back aria-label="Volver"><i data-lucide="arrow-left"></i></button>
            <button class="boton-icono solo-standalone" data-reload aria-label="Recargar"><i data-lucide="rotate-cw"></i></button>

            <h1 class="h5 mb-0 flex-grow-1"><?= esc($encabezado ?? ($titulo ?? 'Panel')) ?></h1>

            <button class="btn btn-outline-biotour btn-sm d-none" id="btnInstalar"><i data-lucide="download" style="width:16px"></i> Instalar app</button>
            <div class="dropdown">
                <button class="boton-icono" data-bs-toggle="dropdown" aria-label="Usuario"><i data-lucide="user-round"></i></button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><span class="dropdown-item-text small text-muted"><?= esc(usuario_actual()['nombre'] ?? '') ?></span></li>
                    <li><button class="dropdown-item d-none" id="btnInstalar2"><i data-lucide="download" style="width:16px"></i> Instalar app</button></li>
                    <li><a class="dropdown-item" href="<?= site_url('admin/logout') ?>">Cerrar sesión</a></li>
                </ul>
            </div>
        </header>

        <main class="admin__contenido" id="contenido">
            <?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif; ?>
            <?php if (session('exito')): ?><div class="alert alert-success"><?= esc(session('exito')) ?></div><?php endif; ?>
            <?= $this->renderSection('contenido') ?>
        </main>
    </div>
</div>

<!-- Navegacion inferior (movil / modo app) -->
<nav class="admin__nav-inferior" aria-label="Accesos rapidos">
    <a href="<?= site_url('admin/dashboard') ?>" class="<?= ($seccion ?? '') === 'dashboard' ? 'activo' : '' ?>"><i data-lucide="layout-dashboard"></i> Inicio</a>
    <a href="<?= site_url('admin/ofertas') ?>" class="<?= ($seccion ?? '') === 'ofertas' ? 'activo' : '' ?>"><i data-lucide="tent"></i> Ofertas</a>
    <a href="<?= site_url('admin/cambios') ?>" class="<?= ($seccion ?? '') === 'cambios' ? 'activo' : '' ?>"><i data-lucide="git-pull-request"></i> Solicitudes</a>
    <a href="<?= site_url('admin/pymes') ?>" class="<?= ($seccion ?? '') === 'pymes' ? 'activo' : '' ?>"><i data-lucide="store"></i> Pymes</a>
</nav>

<!-- Aviso de nueva version del service worker -->
<div class="sw-aviso" id="swAviso" role="status">
    <span>Hay una nueva version</span>
    <button class="btn btn-sm btn-biotour" id="swActualizar">Actualizar</button>
</div>

<!-- Guia de instalacion iOS -->
<div class="offcanvas offcanvas-bottom" tabindex="-1" id="guiaIos" style="height:auto;border-radius:1.25rem 1.25rem 0 0">
    <div class="offcanvas-header"><h2 class="h6 mb-0">Instalar en iPhone / iPad</h2><button class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button></div>
    <div class="offcanvas-body">
        <ol class="mb-0">
            <li>Toca el boton <strong>Compartir</strong> <i data-lucide="share" style="width:16px"></i> en Safari.</li>
            <li>Elige <strong>Agregar a pantalla de inicio</strong>.</li>
            <li>Confirma con <strong>Agregar</strong>. La app abrira sin la barra del navegador.</li>
        </ol>
    </div>
</div>

<script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/lucide/lucide.min.js') ?>"></script>
<script src="<?= asset_ver('assets/js/confirmar.js') ?>"></script>
<script src="<?= asset_ver('assets/js/csp-ui.js') ?>"></script>
<?php if (! empty($graficos)): ?><script src="<?= base_url('assets/vendor/apexcharts/apexcharts.min.js') ?>"></script><?php endif; ?>
<script src="<?= base_url('assets/js/admin.js') ?>" type="module"></script>
<script src="<?= base_url('assets/js/accesibilidad.js') ?>"></script>
<script nonce="<?= csp_nonce() ?>">
// Buscador de tablas reutilizable: <input data-filtra="idTabla"> filtra las filas de esa tabla.
document.querySelectorAll('[data-filtra]').forEach(function (inp) {
    var tabla = document.getElementById(inp.getAttribute('data-filtra'));
    if (!tabla) return;
    inp.addEventListener('input', function () {
        var q = inp.value.trim().toLowerCase();
        var visibles = 0;
        tabla.querySelectorAll('tbody tr').forEach(function (tr) {
            if (tr.hasAttribute('data-sin-filtro')) return;
            var ok = q === '' || tr.textContent.toLowerCase().indexOf(q) > -1;
            tr.style.display = ok ? '' : 'none';
            if (ok) visibles++;
        });
        var vacio = tabla.querySelector('[data-filtro-vacio]');
        if (vacio) vacio.style.display = (visibles === 0 && q !== '') ? '' : 'none';
    });
});
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
