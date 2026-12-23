<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>

<?php $imgF = $imagenFondo ?? null; ?>
<section class="bt-listado-hero" style="<?php if ($imgF): ?>background:linear-gradient(120deg, rgba(20,35,15,.72), rgba(36,51,24,.5)), url('<?= esc($imgF, 'attr') ?>') center/cover no-repeat;<?php else: ?>background:linear-gradient(120deg,#243318,#4a5d23);<?php endif; ?>">
    <div class="bt-contenedor">
        <nav aria-label="Migas de pan" class="small mb-2">
            <a href="<?= site_url('/') ?>" class="text-white-50"><?= tt('Inicio') ?></a> /
            <span><?= esc(tt($cabecera)) ?></span>
        </nav>
        <h1 class="d-flex align-items-center gap-2 text-white mb-1"><i data-lucide="<?= esc($icono, 'attr') ?>" aria-hidden="true"></i> <?= esc(tt($cabecera)) ?></h1>
        <p class="mb-0 text-white-50"><?= esc(tt($subtitulo)) ?></p>
    </div>
</section>

<section class="bt-seccion-sm">
    <div class="bt-contenedor">
        <p class="text-muted"><strong><?= (int) $total ?></strong> <?= tt('experiencia(s)') ?></p>
        <?= view('components/grilla_ofertas', ['ofertas' => $ofertas]) ?>
        <?= view('components/paginador', ['pagina' => $pagina, 'total' => $total, 'porPagina' => 9, 'base' => $base]) ?>
    </div>
</section>

<?= $this->endSection() ?>
