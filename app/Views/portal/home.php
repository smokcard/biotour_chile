<?= $this->extend('layouts/portal') ?>

<?= $this->section('contenido') ?>

<!-- ===================== HERO (slider automatico, max 5 fotos) ===================== -->
<section class="bt-hero">
    <?php if (! empty($banners)): ?>
        <div class="bt-hero__slider" id="heroSlider" aria-hidden="true" data-intervalo="5000">
            <?php foreach ($banners as $i => $b):
                $tieneImg = ! empty($b['imagen_ruta']) && is_file(FCPATH . 'assets/' . $b['imagen_ruta']);
                $grads = ['var(--grad-marca)', 'linear-gradient(135deg,#3d7e92,#4d6d48)', 'linear-gradient(135deg,#ed832b,#4d6d48)', 'linear-gradient(135deg,#838d2c,#3d7e92)', 'linear-gradient(135deg,#6b372c,#4d6d48)'];
                $estilo = $tieneImg
                    ? "background-image:url('" . base_url('assets/' . $b['imagen_ruta']) . "')"
                    : 'background-image:' . $grads[$i % count($grads)];
            ?>
                <div class="bt-hero__slide <?= $i === 0 ? 'is-activa' : '' ?>" style="<?= $estilo ?>"></div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <img class="bt-hero__img" src="<?= base_url('assets/img/hero.svg') ?>" alt="" aria-hidden="true">
    <?php endif; ?>
    <div class="bt-hero__velo"></div>
    <div class="bt-hero__contenido">
        <div class="bt-contenedor">
            <p class="acento-script fs-2 mb-1" style="color:var(--bt-verde-lima)"><?= esc(lang('App.hero_eyebrow')) ?></p>
            <h1 class="mb-3"><?= esc(lang('App.hero_region_pre')) ?> <span class="destacado-lima"><?= esc(lang('App.hero_region')) ?></span></h1>
            <p class="fs-5 mb-4" style="max-width:42ch"><?= esc(lang('App.hero_sub')) ?></p>

            <!-- Pestañas del hero -->
            <div class="bt-tabs-hero mb-3" role="tablist" aria-label="Modos de busqueda">
                <button class="bt-tab" role="tab" aria-selected="true" data-tab="planifica"><?= esc(lang('App.hero_tab_planifica')) ?></button>
                <button class="bt-tab" role="tab" aria-selected="false" data-tab="busca"><?= esc(lang('App.hero_tab_busca')) ?></button>
                <button class="bt-tab" role="tab" aria-selected="false" data-tab="ofertas"><?= esc(lang('App.hero_tab_ofertas')) ?></button>
            </div>

            <div data-panel="busca">
                <?= view('components/buscador', ['categorias' => $categorias, 'comunas' => $comunas]) ?>
            </div>
            <div data-panel="planifica" hidden>
                <div class="bt-buscador d-flex flex-wrap align-items-center gap-3">
                    <p class="mb-0 flex-grow-1"><?= tt('Responde 5 preguntas y te recomendamos experiencias según lo que buscas.') ?></p>
                    <a class="btn btn-biotour" href="<?= site_url('planifica') ?>"><?= tt('Planifica tu viaje') ?></a>
                    <a class="btn btn-outline-biotour" href="<?= esc(wa_link('Hola BioTour, quiero ayuda para planificar mi viaje.'), 'attr') ?>" target="_blank" rel="noopener"><?= tt('Hablar con BioTour') ?></a>
                </div>
            </div>
            <div data-panel="ofertas" hidden>
                <div class="bt-buscador d-flex flex-wrap align-items-center gap-3">
                    <p class="mb-0 flex-grow-1"><?= tt('Mira las experiencias destacadas de la semana.') ?></p>
                    <a class="btn btn-biotour" href="#destacados"><?= tt('Ver destacados') ?></a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===================== CATEGORIAS ===================== -->
<section class="bt-seccion-sm" aria-labelledby="t-categorias">
    <div class="bt-contenedor">
        <h2 id="t-categorias" class="h4 mb-3"><?= tt('Explora por categoria') ?></h2>
        <div class="bt-carrusel">
            <button class="bt-carrusel__flecha bt-carrusel__flecha--prev" type="button" aria-label="Anterior"><i data-lucide="chevron-left"></i></button>
            <div class="bt-carrusel__pista">
                <?php foreach ($categorias as $c): ?>
                    <a class="bt-chip-cat" href="<?= site_url('categorias/' . $c['slug']) ?>">
                        <i data-lucide="<?= esc($c['icono'] ?? 'compass', 'attr') ?>" aria-hidden="true"></i>
                        <span><?= esc(t_contenido('categoria', (int) ($c['id'] ?? 0), 'nombre', $c['nombre'])) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
            <button class="bt-carrusel__flecha bt-carrusel__flecha--next" type="button" aria-label="Siguiente"><i data-lucide="chevron-right"></i></button>
        </div>
    </div>
</section>

<!-- ===================== COMUNAS ===================== -->
<section class="bt-seccion-sm bg-crema" aria-labelledby="t-comunas">
    <div class="bt-contenedor">
        <h2 id="t-comunas" class="h4 mb-3"><?= tt('Explora por comuna') ?></h2>
        <div class="bt-comunas-carrusel" id="comunasCarrusel">
        <button class="bt-comunas-flecha bt-comunas-flecha--prev" type="button" aria-label="Anterior" hidden><i data-lucide="chevron-left"></i></button>
        <div class="bt-comunas-grilla" id="comunasPista">
                <?php
                $coloresComuna = ['#2d4a2b', '#1b6b7a', '#6b4a2a', '#4a5d23', '#3a5a7a', '#5a4a6b'];
                foreach ($comunas as $i => $com):
                    $hab = ! empty($com['habilitada']);
                    $bg  = $coloresComuna[$i % count($coloresComuna)];
                    $tag = $hab ? 'a' : 'div';
                    $href = $hab ? 'href="' . esc(site_url('comunas/' . $com['slug']), 'attr') . '"' : '';
                ?>
                    <?php $tieneFoto = ! empty($com['imagen_ruta']) && is_file(FCPATH . 'assets/' . $com['imagen_ruta']); ?>
                    <<?= $tag ?> <?= $href ?> class="bt-comuna <?= $hab ? '' : 'bt-comuna--proximamente' ?> text-decoration-none">
                        <?php if ($tieneFoto): ?>
                            <div class="w-100 h-100" style="background:url('<?= base_url('assets/' . $com['imagen_ruta']) ?>') center/cover no-repeat"></div>
                        <?php else: ?>
                            <div class="w-100 h-100" style="background:linear-gradient(160deg, <?= $bg ?>, #1f3d1e)"></div>
                        <?php endif; ?>
                        <div class="bt-comuna__velo"></div>
                        <?php if (! $hab): ?><span class="bt-badge-proximamente"><?= tt('Proximamente') ?></span><?php endif; ?>
                        <div class="bt-comuna__txt">
                            <i data-lucide="map-pin" style="width:20px" aria-hidden="true"></i>
                            <h3 class="h6 mb-0 mt-1 text-white"><?= esc(t_contenido('comuna', (int) ($com['id'] ?? 0), 'nombre', $com['nombre'])) ?></h3>
                        </div>
                    </<?= $tag ?>>
                <?php endforeach; ?>
        </div>
        <button class="bt-comunas-flecha bt-comunas-flecha--next" type="button" aria-label="Siguiente" hidden><i data-lucide="chevron-right"></i></button>
        </div>
    </div>
</section>

<!-- ===================== DESTACADOS ===================== -->
<section class="bt-seccion" id="destacados" aria-labelledby="t-destacados">
    <div class="bt-contenedor">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 id="t-destacados" class="h4 mb-0"><?= tt('Destacados de la semana') ?></h2>
            <a class="btn btn-outline-biotour btn-sm" href="<?= site_url('buscar') ?>"><?= tt('Ver todo') ?></a>
        </div>
        <?php if (empty($destacadas)): ?>
            <p class="text-muted"><?= tt('Aun no hay experiencias publicadas.') ?></p>
        <?php else: ?>
            <div class="bt-grilla">
                <?php foreach ($destacadas as $oferta): ?>
                    <?= view('components/tarjeta_oferta', ['oferta' => $oferta]) ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- ===================== SUGERENCIAS (lugares que puedes recorrer) ===================== -->
<?php if (! empty($sugeridas)): ?>
<section class="bt-seccion-sm bg-crema" aria-labelledby="t-sugerencias">
    <div class="bt-contenedor">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <h2 id="t-sugerencias" class="h4 mb-0">
                <i data-lucide="sparkles" style="width:22px;vertical-align:-3px" aria-hidden="true"></i>
                <?= ! empty($sugerenciasPersonalizadas) ? tt('Sugerencias para ti') : tt('Lugares que puedes recorrer') ?>
            </h2>
            <a class="btn btn-outline-biotour btn-sm" href="<?= site_url('buscar') ?>"><?= tt('Ver todo') ?></a>
        </div>
        <p class="text-muted mb-3">
            <?= ! empty($sugerenciasPersonalizadas)
                ? tt('Elegidas según tus intereses. Ajústalos en tu cuenta cuando quieras.')
                : tt('Panoramas para conectar con la naturaleza del Biobío, para todas las edades.') ?>
        </p>
        <div class="bt-grilla">
            <?php foreach ($sugeridas as $oferta): ?>
                <?= view('components/tarjeta_oferta', ['oferta' => $oferta]) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script nonce="<?= csp_nonce() ?>">
// Slider automatico del hero (crossfade). Respeta reduce-motion.
(function () {
    var slider = document.getElementById('heroSlider');
    if (!slider) return;
    var slides = slider.querySelectorAll('.bt-hero__slide');
    if (slides.length < 2) return;
    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    if (reduce) return;
    var intervalo = parseInt(slider.getAttribute('data-intervalo'), 10) || 5000;
    var actual = 0;
    setInterval(function () {
        slides[actual].classList.remove('is-activa');
        actual = (actual + 1) % slides.length;
        // Reinicia la animacion de zoom
        var s = slides[actual];
        s.classList.remove('is-activa'); void s.offsetWidth; s.classList.add('is-activa');
    }, intervalo);
})();
</script>
<?= $this->endSection() ?>
