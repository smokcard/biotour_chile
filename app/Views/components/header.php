<?php
/** Cabecera del portal publico. */
$nav = [
    'nav_destinos'     => site_url('destinos'),
    'nav_experiencias' => site_url('categorias/aventura'),
    'nav_alojamientos' => site_url('categorias/alojamientos'),
    'nav_gastronomia'  => site_url('categorias/gastronomia'),
    'nav_rutas'        => site_url('rutas'),
    'nav_eventos'      => site_url('eventos'),
    'nav_blog'         => site_url('blog'),
];
$u = usuario_actual();
$cfgIdiomas = config('Biotour')->idiomas;
$locActual  = session('locale') ?: 'es';
$cfgMonedas = config('Biotour')->monedas;
$monActual  = moneda_actual();
?>
<header class="bt-header">
    <div class="bt-contenedor">
    <div class="bt-header__barra d-flex align-items-center gap-3 px-3 py-2">
        <a href="<?= site_url('/') ?>" class="d-inline-flex align-items-center text-decoration-none flex-shrink-0" aria-label="BioTour, inicio">
            <img class="bt-logo-img" src="<?= base_url('assets/img/logo-biotour-verde.png') ?>" alt="BioTour" width="180" height="34">
        </a>

        <nav class="bt-nav d-none d-lg-flex align-items-center gap-1 ms-3" aria-label="Navegacion principal">
            <?php foreach ($nav as $clave => $url): ?>
                <a class="nav-link px-2 py-1" href="<?= esc($url, 'attr') ?>"><?= esc(lang('App.' . $clave)) ?></a>
            <?php endforeach; ?>
        </nav>

        <div class="ms-auto d-flex align-items-center gap-2">
            <!-- Carrito de experiencias -->
            <a href="<?= site_url('carrito') ?>" class="boton-icono position-relative" aria-label="Tu carrito" title="Tu carrito">
                <i data-lucide="shopping-cart" aria-hidden="true" style="width:18px"></i>
                <?php $nCar = carrito_cantidad(); ?>
                <?php if ($nCar > 0): ?><span class="bt-cart-badge" aria-label="<?= $nCar ?> en el carrito"><?= $nCar ?></span><?php endif; ?>
            </a>
            <!-- Selector de idioma (en movil va dentro del menu hamburguesa) -->
            <div class="dropdown bt-idioma-top d-none d-lg-block">
                <button class="boton-icono d-flex align-items-center gap-1" data-bs-toggle="dropdown" aria-expanded="false"
                        aria-label="<?= esc(lang('App.idioma_label'), 'attr') ?>" title="<?= esc(lang('App.idioma_label'), 'attr') ?>">
                    <i data-lucide="globe" aria-hidden="true" style="width:18px"></i>
                    <span class="small text-uppercase d-none d-sm-inline"><?= esc($locActual) ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <?php foreach ($cfgIdiomas as $cod => $nombre): ?>
                        <li>
                            <a class="dropdown-item <?= $cod === $locActual ? 'active' : '' ?>" href="<?= site_url('idioma/' . $cod) ?>">
                                <?= esc($nombre) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <!-- Selector de moneda (en movil va dentro del menu hamburguesa) -->
            <div class="dropdown bt-moneda-top d-none d-lg-block">
                <button class="boton-icono d-flex align-items-center gap-1" data-bs-toggle="dropdown" aria-expanded="false"
                        aria-label="<?= esc(tt('Moneda'), 'attr') ?>" title="<?= esc(tt('Moneda'), 'attr') ?>">
                    <i data-lucide="coins" aria-hidden="true" style="width:18px"></i>
                    <span class="small text-uppercase d-none d-sm-inline"><?= esc($monActual) ?></span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <?php foreach ($cfgMonedas as $cod => $m): ?>
                        <li>
                            <a class="dropdown-item d-flex justify-content-between gap-3 <?= $cod === $monActual ? 'active' : '' ?>" href="<?= site_url('moneda/' . $cod) ?>">
                                <span><?= esc($m['simbolo']) ?> <?= esc($cod) ?></span>
                                <span class="text-muted small"><?= esc(tt($m['nombre'])) ?></span>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <?php if ($u): ?>
                <div class="dropdown">
                    <button class="btn btn-outline-biotour dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false">
                        <i data-lucide="user-round" aria-hidden="true" style="width:18px"></i>
                        <span class="d-none d-sm-inline"><?= esc(explode(' ', $u['nombre'])[0]) ?></span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <?php if (es_rol('administradora')): ?>
                            <li><a class="dropdown-item" href="<?= site_url('admin') ?>"><?= esc(lang('App.acc_panel')) ?></a></li>
                            <li><hr class="dropdown-divider"></li>
                        <?php elseif (es_rol('pyme')): ?>
                            <li><a class="dropdown-item" href="<?= site_url('emprendedor/reservas') ?>"><?= tt('Mi panel de emprendedor') ?></a></li>
                            <li><a class="dropdown-item" href="<?= site_url('emprendedor/publicar') ?>"><?= tt('Publicar alojamiento') ?></a></li>
                            <li><hr class="dropdown-divider"></li>
                        <?php elseif (es_rol('viajero')): ?>
                            <li><a class="dropdown-item" href="<?= site_url('cuenta/reservas') ?>"><?= tt('Mis reservas') ?></a></li>
                            <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        <li><a class="dropdown-item" href="<?= site_url('logout') ?>"><?= esc(lang('App.acc_logout')) ?></a></li>
                    </ul>
                </div>
            <?php else: ?>
                <a href="<?= site_url('login') ?>" class="btn btn-biotour d-none d-sm-inline-flex"><?= esc(lang('App.acc_login')) ?></a>
            <?php endif; ?>

            <button class="boton-icono d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menuMovil" aria-label="Abrir menu">
                <i data-lucide="menu" aria-hidden="true"></i>
            </button>
        </div>
    </div>
    </div>

    <!-- Menu movil (offcanvas) -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="menuMovil" aria-label="Menu">
        <div class="offcanvas-header">
            <span class="bt-logo fs-5">BIO<span>TOUR</span></span>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
        </div>
        <div class="offcanvas-body">
            <nav class="d-grid gap-1" aria-label="Navegacion movil">
                <?php foreach ($nav as $clave => $url): ?>
                    <a class="nav-link py-2 fs-5" href="<?= esc($url, 'attr') ?>"><?= esc(lang('App.' . $clave)) ?></a>
                <?php endforeach; ?>
                <hr>
                <?php if ($u): ?>
                    <?php if (es_rol('administradora')): ?><a class="nav-link py-2" href="<?= site_url('admin') ?>"><?= esc(lang('App.acc_panel')) ?></a><?php endif; ?>
                    <?php if (es_rol('pyme')): ?>
                        <a class="nav-link py-2" href="<?= site_url('emprendedor/reservas') ?>"><?= tt('Mi panel de emprendedor') ?></a>
                        <a class="nav-link py-2" href="<?= site_url('emprendedor/publicar') ?>"><?= tt('Publicar alojamiento') ?></a>
                    <?php elseif (es_rol('viajero')): ?>
                        <a class="nav-link py-2" href="<?= site_url('cuenta/reservas') ?>"><?= tt('Mis reservas') ?></a>
                    <?php endif; ?>
                    <a class="btn btn-outline-biotour mt-2" href="<?= site_url('logout') ?>"><?= esc(lang('App.acc_logout')) ?></a>
                <?php else: ?>
                    <a class="btn btn-biotour mt-2" href="<?= site_url('login') ?>"><?= esc(lang('App.acc_login')) ?></a>
                    <a class="btn btn-outline-biotour" href="<?= site_url('registro') ?>"><?= esc(lang('App.acc_registro')) ?></a>
                <?php endif; ?>
                <hr>
                <div class="d-flex flex-wrap gap-2" aria-label="<?= esc(lang('App.idioma_label'), 'attr') ?>">
                    <?php foreach ($cfgIdiomas as $cod => $nombre): ?>
                        <a class="btn btn-sm <?= $cod === $locActual ? 'btn-biotour' : 'btn-outline-biotour' ?>" href="<?= site_url('idioma/' . $cod) ?>"><?= esc($nombre) ?></a>
                    <?php endforeach; ?>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-2" aria-label="<?= esc(tt('Moneda'), 'attr') ?>">
                    <?php foreach ($cfgMonedas as $cod => $m): ?>
                        <a class="btn btn-sm <?= $cod === $monActual ? 'btn-biotour' : 'btn-outline-biotour' ?>" href="<?= site_url('moneda/' . $cod) ?>"><?= esc($m['simbolo']) ?> <?= esc($cod) ?></a>
                    <?php endforeach; ?>
                </div>
            </nav>
        </div>
    </div>
</header>

<?php if (session('error')): ?>
    <div class="bt-contenedor mt-2"><div class="alert alert-danger" role="alert"><?= esc(session('error')) ?></div></div>
<?php endif; ?>
<?php if (session('exito')): ?>
    <div class="bt-contenedor mt-2"><div class="alert alert-success" role="alert"><?= esc(session('exito')) ?></div></div>
<?php endif; ?>
