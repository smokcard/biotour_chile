<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>
<section class="bt-seccion text-center">
    <div class="bt-contenedor">
        <span class="bt-badge-proximamente d-inline-block position-static mb-3"><?= tt('Próximamente') ?></span>
        <h1 class="h2"><?= esc(tt($cabecera)) ?></h1>
        <p class="text-muted" style="max-width:48ch; margin-inline:auto"><?= tt('Estamos sumando experiencias en esta comuna. Hoy BioTour opera en') ?> <strong>Santa Bárbara</strong>. <?= tt('Vuelve pronto.') ?></p>
        <a class="btn btn-biotour mt-2" href="<?= site_url('comunas/santa-barbara') ?>"><?= tt('Ver') ?> Santa Bárbara</a>
    </div>
</section>
<?= $this->endSection() ?>
