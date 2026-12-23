<!DOCTYPE html>
<?php
$htmlLang = ['es' => 'es-CL', 'en' => 'en', 'pt' => 'pt-BR'][session('locale') ?: 'es'] ?? 'es-CL';
$nav       = $nav ?? [];
$sec       = $seccion ?? '';
$u         = usuario_actual();
$avatarUrl = avatar_url(avatar_actual());
$perfilUrl = es_rol('viajero') ? site_url('cuenta/perfil') : site_url('/');
?>
<html lang="<?= esc($htmlLang, 'attr') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title><?= esc($titulo ?? 'Panel · BioTour') ?></title>
    <meta name="theme-color" content="#4a5d23">
    <meta name="csrf-token" content="<?= csrf_hash() ?>" data-name="<?= csrf_token() ?>">
    <link rel="icon" href="<?= base_url('assets/img/favicon.svg') ?>" type="image/svg+xml">
    <script nonce="<?= csp_nonce() ?>">window.BT_BASE = "<?= base_url('/') ?>".replace(/\/?$/, '/');</script>

    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/fontawesome.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/vendor/fontawesome/css/brands.min.css') ?>">
    <link rel="stylesheet" href="<?= asset_ver('assets/css/app.css') ?>">
    <style>
        /* Tokens y utilidades del panel (identidad BioTour, reutilizadas por las vistas) */
        :root { --bt-verde: var(--bs-primary, #4d6d48); --bt-naranjo: var(--bs-warning, #ed832b); }
        .panel-top { background: var(--bt-verde); color: #fff; }
        .panel-brand img { height: 30px; width: auto; display: block; }
        .panel-nav a { color: rgba(255,255,255,.82); text-decoration: none; font-weight: 600; padding: .35rem .75rem; border-radius: .6rem; white-space: nowrap; }
        .panel-nav a:hover { background: rgba(255,255,255,.12); color: #fff; }
        .panel-nav a.activo { background: rgba(255,255,255,.2); color: #fff; }
        .panel-user { color: #fff; text-decoration: none; }
        .panel-user:hover { color: #fff; }
        .panel-avatar { width: 32px; height: 32px; border-radius: 50%; object-fit: cover; border: 2px solid rgba(255,255,255,.6); background: #fff; }
        .panel-avatar--ph { display: inline-flex; align-items: center; justify-content: center; color: var(--bt-verde); }
        .btn-salir { background: #fff; color: var(--bt-verde); border: 0; font-weight: 700; }
        .btn-salir:hover { background: #f1f1e4; color: var(--bt-verde); }
        .bt-glass { background: #fff; border: 1px solid rgba(0,0,0,.06); border-radius: 1rem; box-shadow: 0 8px 26px rgba(0,0,0,.05); }
        .btn-bt-primary, .btn-bt-primary:visited { background: var(--bt-verde); border: 1px solid var(--bt-verde); color: #fff; font-weight: 600; border-radius: .6rem; }
        .btn-bt-primary:hover, .btn-bt-primary:focus, .btn-bt-primary:active { background: #3d5939; border-color: #3d5939; color: #fff; }
        .btn-bt-accent, .btn-bt-accent:visited { background: var(--bt-naranjo); border: 1px solid var(--bt-naranjo); color: #fff; font-weight: 700; border-radius: .6rem; }
        .btn-bt-accent:hover, .btn-bt-accent:focus, .btn-bt-accent:active { background: #d46f1d; border-color: #d46f1d; color: #fff; }
        .panel-wrap { background: var(--bs-light, #f6f4e4); min-height: 100vh; }
    </style>
    <?= $this->renderSection('head') ?>
</head>
<body class="panel-wrap">
    <header class="panel-top">
        <div class="container-xxl d-flex align-items-center gap-3 py-2">
            <a href="<?= site_url('/') ?>" class="panel-brand d-inline-flex align-items-center" aria-label="BioTour, inicio">
                <img src="<?= base_url('assets/img/logo-biotour-blanco.png') ?>" alt="BioTour">
            </a>
            <span class="badge rounded-pill text-bg-light fw-semibold d-none d-sm-inline"><?= esc(tt($panelBadge ?? 'Panel')) ?></span>
            <nav class="panel-nav d-none d-md-flex align-items-center gap-1 ms-2 flex-grow-1">
                <?php foreach ($nav as [$url, $txt, $ico, $k]): ?>
                    <a href="<?= site_url($url) ?>" class="<?= $sec === $k ? 'activo' : '' ?>">
                        <i data-lucide="<?= esc($ico, 'attr') ?>" style="width:16px;vertical-align:-3px"></i> <?= esc(tt($txt)) ?>
                    </a>
                <?php endforeach; ?>
            </nav>
            <div class="ms-auto d-flex align-items-center gap-2">
                <a href="<?= esc($perfilUrl, 'attr') ?>" class="panel-user d-flex align-items-center gap-2" title="<?= esc($u['nombre'] ?? '') ?>">
                    <?php if ($avatarUrl): ?>
                        <img src="<?= esc($avatarUrl, 'attr') ?>" alt="" class="panel-avatar" data-img-fallback="avatar">
                    <?php else: ?>
                        <span class="panel-avatar panel-avatar--ph"><i data-lucide="user-round" style="width:18px"></i></span>
                    <?php endif; ?>
                    <span class="d-none d-lg-inline small fw-semibold"><?= esc(explode(' ', (string) ($u['nombre'] ?? ''))[0]) ?></span>
                </a>
                <a href="<?= site_url('logout') ?>" class="btn btn-sm btn-salir">
                    <i data-lucide="log-out" style="width:15px;vertical-align:-3px"></i> <?= tt('Salir') ?>
                </a>
            </div>
        </div>
        <!-- Nav movil -->
        <nav class="panel-nav d-md-none d-flex align-items-center gap-1 px-3 pb-2 overflow-auto">
            <?php foreach ($nav as [$url, $txt, $ico, $k]): ?>
                <a href="<?= site_url($url) ?>" class="<?= $sec === $k ? 'activo' : '' ?>">
                    <i data-lucide="<?= esc($ico, 'attr') ?>" style="width:16px;vertical-align:-3px"></i> <?= esc(tt($txt)) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </header>

    <main id="contenido" class="container-xxl py-4">
        <?php if (session('error')): ?><div class="alert alert-danger rounded-4 shadow-sm"><?= esc(session('error')) ?></div><?php endif; ?>
        <?php if (session('exito')): ?><div class="alert alert-success rounded-4 shadow-sm"><?= esc(session('exito')) ?></div><?php endif; ?>
        <?= $this->renderSection('contenido') ?>
    </main>

    <script src="<?= base_url('assets/vendor/bootstrap/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/vendor/lucide/lucide.min.js') ?>"></script>
    <script nonce="<?= csp_nonce() ?>">window.lucide && window.lucide.createIcons();</script>
    <script src="<?= asset_ver('assets/js/confirmar.js') ?>"></script>
    <script src="<?= asset_ver('assets/js/csp-ui.js') ?>"></script>
    <script src="<?= base_url('assets/js/accesibilidad.js') ?>"></script>
    <?php if (es_rol('viajero')): ?>
    <script src="<?= asset_ver('assets/js/favoritos.js') ?>"></script>
    <?php endif; ?>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
