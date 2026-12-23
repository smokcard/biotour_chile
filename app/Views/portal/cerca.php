<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>
<section class="bt-seccion-sm">
    <div class="bt-contenedor">
        <h1 class="h3 mb-2"><?= tt('Cerca de mi') ?></h1>
        <?php if (! $tieneCoord): ?>
            <p class="text-muted"><?= tt('Comparte tu ubicacion para ordenar las experiencias por cercania.') ?> <strong><?= tt('Tu ubicacion no se almacena.') ?></strong></p>
            <button class="btn btn-biotour" id="pedirUbicacion"><?= tt('Usar mi ubicacion') ?></button>
        <?php else: ?>
            <p class="text-muted"><?= tt('Experiencias ordenadas por cercania a tu ubicacion actual.') ?></p>
            <?= view('components/grilla_ofertas', ['ofertas' => $ofertas, 'vacio' => 'No hay experiencias con ubicacion registrada.']) ?>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script nonce="<?= csp_nonce() ?>">
document.getElementById('pedirUbicacion')?.addEventListener('click', function () {
    if (!navigator.geolocation) return;
    navigator.geolocation.getCurrentPosition(function (p) {
        window.location = window.BT_BASE + 'cerca-de-mi?lat=' + p.coords.latitude + '&lng=' + p.coords.longitude;
    });
});
</script>
<?= $this->endSection() ?>
