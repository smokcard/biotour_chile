<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>

<section class="bt-seccion">
    <div class="bt-contenedor">
        <div class="text-center mx-auto mb-4" style="max-width:62ch">
            <p class="acento-script fs-3 mb-1" style="color:var(--bt-verde-nativo)">Provincia del Biobío</p>
            <h1 class="mb-2"><?= tt('Destinos') ?></h1>
            <p class="fs-5 text-muted mb-0"><?= tt('Explora las comunas donde BioTour tiene experiencias, alojamientos y gastronomía. Elige un destino para descubrir todo lo que ofrece.') ?></p>
        </div>

        <?php if (empty($comunas)): ?>
            <p class="text-muted text-center"><?= tt('Pronto publicaremos nuestros destinos.') ?></p>
        <?php else: ?>
            <div class="row g-3 g-md-4 bt-destinos">
                <?php
                $coloresComuna = ['#2d4a2b', '#1b6b7a', '#6b4a2a', '#4a5d23', '#3a5a7a', '#5a4a6b'];
                foreach ($comunas as $i => $com):
                    $hab       = ! empty($com['habilitada']);
                    $bg        = $coloresComuna[$i % count($coloresComuna)];
                    $tag       = $hab ? 'a' : 'div';
                    $href      = $hab ? 'href="' . esc(site_url('comunas/' . $com['slug']), 'attr') . '"' : '';
                    $tieneFoto = ! empty($com['imagen_ruta']) && is_file(FCPATH . 'assets/' . $com['imagen_ruta']);
                ?>
                    <div class="col-6 col-md-4 col-lg-3">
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
                                <h2 class="h6 mb-0 mt-1 text-white"><?= esc(t_contenido('comuna', (int)($com['id'] ?? 0), 'nombre', $com['nombre'])) ?></h2>
                            </div>
                        </<?= $tag ?>>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
