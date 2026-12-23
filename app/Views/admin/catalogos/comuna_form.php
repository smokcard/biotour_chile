<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<nav class="small mb-3"><a href="<?= site_url('admin/catalogos') ?>">← Volver a catalogos</a></nav>
<div class="admin__panel" style="max-width:560px">
    <form method="post" action="<?= site_url('admin/catalogos/comuna/' . $comuna['id'] . '/actualizar') ?>" class="d-grid gap-3" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div>
            <label class="form-label" for="nombre">Nombre de la comuna</label>
            <input class="form-control" id="nombre" name="nombre" value="<?= esc(old('nombre', $comuna['nombre']), 'attr') ?>" required>
        </div>
        <div>
            <label class="form-label" for="imagen">Foto de la comuna</label>
            <input class="form-control" id="imagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp">
            <div class="form-text">Se muestra en la tarjeta de la comuna en el portal. Maximo 4 MB.</div>
            <?php if (! empty($comuna['imagen_ruta'])): ?>
                <img src="<?= base_url('assets/' . $comuna['imagen_ruta']) ?>" alt="" class="mt-2 rounded-3" style="max-height:120px" data-img-fallback="hide">
            <?php endif; ?>
        </div>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="habilitada" name="habilitada" value="1" <?= $comuna['habilitada'] ? 'checked' : '' ?>>
            <label class="form-check-label" for="habilitada">Comuna habilitada (visible en el piloto)</label>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-biotour" type="submit">Guardar cambios</button>
            <a class="btn btn-outline-secondary" href="<?= site_url('admin/catalogos') ?>">Cancelar</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
