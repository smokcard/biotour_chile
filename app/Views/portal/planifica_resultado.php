<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>
<section class="bt-seccion-sm">
    <div class="bt-contenedor">
        <h1 class="h3 mb-1"><?= tt('Tu plan de viaje') ?></h1>
        <p class="text-muted"><?= tt('Recomendaciones según tus respuestas. Puedes ajustar los filtros o hablar con BioTour.') ?></p>
        <?php foreach (($avisos ?? []) as $aviso): ?>
            <div class="alert alert-warning py-2"><?= esc(tt($aviso)) ?></div>
        <?php endforeach; ?>
        <?= view('components/grilla_ofertas', ['ofertas' => $ofertas, 'vacio' => tt('No encontramos experiencias con esos criterios. Prueba ampliar el presupuesto o la categoría.')]) ?>
        <div class="mt-4 d-flex flex-wrap gap-2">
            <a class="btn btn-outline-biotour" href="<?= site_url('planifica') ?>"><?= tt('Volver a empezar') ?></a>
            <a class="btn btn-biotour" href="<?= esc(wa_link('Hola BioTour, revise el planificador y quiero avanzar con una reserva.'), 'attr') ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> <?= tt('Hablar con BioTour') ?></a>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
