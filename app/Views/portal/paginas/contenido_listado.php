<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>
<section class="bt-seccion-sm" style="background:linear-gradient(120deg,#243318,#4a5d23);color:#fff">
    <div class="bt-contenedor"><h1 class="text-white mb-0"><?= esc(tt($cabecera)) ?></h1></div>
</section>
<section class="bt-seccion-sm">
    <div class="bt-contenedor">
        <?php if (empty($items)): ?>
            <div class="text-center py-5">
                <span class="bt-badge-proximamente d-inline-block position-static mb-3"><?= tt('Proximamente') ?></span>
                <p class="text-muted"><?= tt('Aun no hay publicaciones en') ?> <?= esc(strtolower(tt($cabecera))) ?>. <?= tt('BioTour las administra desde el panel.') ?></p>
            </div>
        <?php else: ?>
            <div class="bt-grilla">
                <?php foreach ($items as $it): ?>
                    <article class="bt-oferta">
                        <div class="bt-oferta__media" style="background:linear-gradient(135deg,#2f4a2b,#6b7a3a)"></div>
                        <div class="bt-oferta__cuerpo">
<?php $urlTipo = ['blog' => 'blog', 'ruta' => 'rutas', 'evento' => 'eventos'][$tipo] ?? $tipo; $iid = (int) ($it['id'] ?? 0); ?>
                            <h2 class="bt-oferta__titulo"><a class="text-reset text-decoration-none stretched-link" href="<?= site_url($urlTipo . '/' . esc($it['slug'], 'url')) ?>"><?= esc(t_contenido('pagina_contenido', $iid, 'titulo', $it['titulo'])) ?></a></h2>
                            <p class="bt-oferta__meta lineas-3"><?= esc(recorta(t_contenido('pagina_contenido', $iid, 'resumen', $it['resumen'] ?? ''), 120)) ?></p>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
