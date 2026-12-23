<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<?php $accion = $banner ? site_url('admin/banners/' . $banner['id']) : site_url('admin/banners'); ?>
<div class="admin__panel" style="max-width:620px">
    <div class="alert alert-info d-flex gap-2 align-items-start">
        <i data-lucide="info" style="width:18px;flex:0 0 auto;margin-top:2px"></i>
        <span>El hero muestra un <strong>slider automático de hasta <?= (int) $maxActivos ?> fotos</strong>.
            Activos ahora: <strong><?= (int) $activos ?>/<?= (int) $maxActivos ?></strong>.
            Solo las pymes del plan <strong>Socio BioTour</strong> pueden aparecer en el banner.</span>
    </div>
    <form method="post" action="<?= $accion ?>" enctype="multipart/form-data" class="d-grid gap-3">
        <?= csrf_field() ?>
        <div>
            <label class="form-label" for="titulo">Titulo</label>
            <input class="form-control" id="titulo" name="titulo" value="<?= esc(old('titulo', $banner['titulo'] ?? ''), 'attr') ?>" required>
        </div>
        <div>
            <label class="form-label" for="oferta_id">Oferta de la pyme <span class="text-muted">(opcional · solo plan Socio BioTour)</span></label>
            <select class="form-select" id="oferta_id" name="oferta_id">
                <option value="">Sin enlace (banner institucional)</option>
                <?php foreach ($ofertas as $o): ?>
                    <option value="<?= $o['id'] ?>" <?= (int) ($banner['oferta_id'] ?? 0) === (int) $o['id'] ? 'selected' : '' ?>><?= esc($o['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (empty($ofertas)): ?>
                <div class="form-text">Aun no hay pymes en el plan Socio BioTour. Asigna el plan a una pyme en <a href="<?= site_url('admin/pymes') ?>">Pymes</a>.</div>
            <?php endif; ?>
        </div>
        <div>
            <label class="form-label" for="imagen">Imagen <?= $banner ? '<span class="text-muted">(dejar vacio para mantener la actual)</span>' : '' ?></label>
            <input class="form-control" id="imagen" name="imagen" type="file" accept="image/jpeg,image/png,image/webp">
            <?php if (! empty($banner['imagen_ruta'])): ?>
                <img src="<?= base_url('assets/' . $banner['imagen_ruta']) ?>" alt="" class="mt-2 rounded-3" style="max-height:90px" data-img-fallback="hide">
            <?php endif; ?>
        </div>
        <div class="row g-3">
            <div class="col-6"><label class="form-label" for="vigente_desde">Vigente desde</label><input type="date" class="form-control" id="vigente_desde" name="vigente_desde" value="<?= esc($banner['vigente_desde'] ?? '', 'attr') ?>"></div>
            <div class="col-6"><label class="form-label" for="vigente_hasta">Vigente hasta</label><input type="date" class="form-control" id="vigente_hasta" name="vigente_hasta" value="<?= esc($banner['vigente_hasta'] ?? '', 'attr') ?>"></div>
        </div>
        <div class="row g-3 align-items-end">
            <div class="col-6"><label class="form-label" for="orden">Orden</label><input type="number" class="form-control" id="orden" name="orden" value="<?= (int) ($banner['orden'] ?? 0) ?>"></div>
            <div class="col-6"><div class="form-check"><input class="form-check-input" type="checkbox" id="activo" name="activo" value="1" <?= (! $banner || $banner['activo']) ? 'checked' : '' ?>><label class="form-check-label" for="activo">Activo</label></div></div>
        </div>
        <div class="d-flex gap-2"><button class="btn btn-biotour"><?= $banner ? 'Guardar cambios' : 'Crear banner' ?></button><a class="btn btn-outline-secondary" href="<?= site_url('admin/banners') ?>">Cancelar</a></div>
    </form>
</div>
<?= $this->endSection() ?>
