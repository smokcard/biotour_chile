<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>

<section class="bt-seccion-sm bg-crema">
    <div class="bt-contenedor">
        <h1 class="h3 mb-3"><?= tt('Buscar experiencias') ?></h1>
        <?= view('components/buscador', ['categorias' => $categorias, 'comunas' => $comunas, 'valores' => $filtros]) ?>
    </div>
</section>

<section class="bt-seccion-sm">
    <div class="bt-contenedor">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
            <p class="mb-0 text-muted"><strong><?= (int) $total ?></strong> <?= tt('experiencia(s)') ?></p>
            <form method="get" class="d-flex gap-2 align-items-center">
                <?php foreach (['categoria', 'comuna', 'personas', 'q'] as $k): ?>
                    <?php if (! empty($filtros[$k])): ?><input type="hidden" name="<?= $k ?>" value="<?= esc($filtros[$k], 'attr') ?>"><?php endif; ?>
                <?php endforeach; ?>
                <label class="form-label mb-0 small" for="orden"><?= tt('Ordenar') ?></label>
                <select class="form-select form-select-sm w-auto" id="orden" name="orden" data-autosubmit>
                    <option value="relevancia" <?= ($filtros['orden'] ?? '') === 'relevancia' ? 'selected' : '' ?>><?= tt('Relevancia') ?></option>
                    <option value="precio_asc" <?= ($filtros['orden'] ?? '') === 'precio_asc' ? 'selected' : '' ?>><?= tt('Precio: menor a mayor') ?></option>
                    <option value="precio_desc" <?= ($filtros['orden'] ?? '') === 'precio_desc' ? 'selected' : '' ?>><?= tt('Precio: mayor a menor') ?></option>
                </select>
                <a class="btn btn-sm btn-outline-biotour" href="<?= site_url('cerca-de-mi') ?>" id="btnCerca"><?= tt('Cerca de mi') ?></a>
            </form>
        </div>

        <?= view('components/grilla_ofertas', ['ofertas' => $ofertas]) ?>
        <?= view('components/paginador', ['pagina' => $pagina, 'total' => $total, 'porPagina' => $porPagina, 'base' => 'buscar']) ?>
    </div>
</section>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script nonce="<?= csp_nonce() ?>">
document.getElementById('btnCerca')?.addEventListener('click', function (e) {
    e.preventDefault();
    if (!navigator.geolocation) { window.location = this.href; return; }
    navigator.geolocation.getCurrentPosition(function (pos) {
        // La ubicacion no se almacena: solo se usa para ordenar en esta peticion.
        window.location = window.BT_BASE + 'cerca-de-mi?lat=' + pos.coords.latitude + '&lng=' + pos.coords.longitude;
    }, function () { window.location = window.BT_BASE + 'cerca-de-mi'; });
});
</script>
<?= $this->endSection() ?>
