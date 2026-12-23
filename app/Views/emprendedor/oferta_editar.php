<?= $this->extend('layouts/panel') ?>
<?= $this->section('contenido') ?>

<div class="d-flex align-items-center gap-2 mb-3">
    <a href="<?= site_url('emprendedor/ofertas') ?>" class="btn btn-sm btn-outline-secondary"><i data-lucide="arrow-left" style="width:15px"></i></a>
    <h1 class="h4 mb-0">Editar publicación</h1>
</div>

<form method="post" action="<?= site_url('emprendedor/ofertas/' . (int) $oferta['id'] . '/editar') ?>" enctype="multipart/form-data" class="bt-glass p-4" style="max-width:720px">
    <?= csrf_field() ?>

    <div class="mb-3">
        <label class="form-label fw-semibold">Nombre</label>
        <input type="text" name="nombre" class="form-control" value="<?= esc($oferta['nombre'], 'attr') ?>" maxlength="150" required>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Descripción</label>
        <textarea name="descripcion" class="form-control" rows="4" maxlength="2000"><?= esc($oferta['descripcion']) ?></textarea>
    </div>

    <div class="row g-3">
        <div class="col-6 col-md-4">
            <label class="form-label fw-semibold">Precio (CLP)</label>
            <input type="number" name="precio_base" class="form-control" value="<?= (int) $oferta['precio_base'] ?>" min="1000" step="500" required>
        </div>
        <div class="col-6 col-md-4">
            <label class="form-label fw-semibold">Unidad</label>
            <select name="unidad_precio" class="form-select">
                <?php foreach (['noche' => 'por noche', 'persona' => 'por persona', 'dia' => 'por día', 'actividad' => 'por actividad'] as $k => $v): ?>
                    <option value="<?= $k ?>" <?= $oferta['unidad_precio'] === $k ? 'selected' : '' ?>><?= $v ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-4">
            <label class="form-label fw-semibold">Capacidad</label>
            <input type="number" name="capacidad" class="form-control" value="<?= (int) $oferta['capacidad'] ?>" min="1" max="30" required>
        </div>
        <div class="col-6 col-md-6">
            <label class="form-label fw-semibold">Comuna</label>
            <select name="comuna_id" class="form-select">
                <?php foreach ($comunas as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= (int) $oferta['comuna_id'] === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-6">
            <label class="form-label fw-semibold">Categoría</label>
            <select name="categoria_id" class="form-select">
                <?php foreach ($categorias as $c): ?>
                    <option value="<?= (int) $c['id'] ?>" <?= (int) $oferta['categoria_id'] === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <div class="form-check form-switch my-3">
        <input class="form-check-input" type="checkbox" role="switch" id="disp" name="disponible" value="1" <?= (int) $oferta['disponible'] === 1 ? 'checked' : '' ?>>
        <label class="form-check-label" for="disp">Disponible para reservar</label>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold">Agregar fotos <span class="text-muted fw-normal">(opcional)</span></label>
        <input type="file" name="fotos[]" class="form-control" accept="image/*" multiple>
        <div class="form-text">Se les aplica la marca de agua de BioTour automáticamente.</div>
    </div>

    <div class="d-flex gap-2">
        <button class="btn btn-bt-primary"><i data-lucide="save" style="width:16px;vertical-align:-3px"></i> Guardar cambios</button>
        <a href="<?= site_url('emprendedor/ofertas') ?>" class="btn btn-outline-secondary">Cancelar</a>
    </div>
</form>

<?= $this->endSection() ?>
