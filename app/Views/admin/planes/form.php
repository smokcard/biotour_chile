<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<div class="admin__panel" style="max-width:720px">
    <form method="post" action="<?= site_url('admin/planes/' . $plan['id']) ?>" class="d-grid gap-3">
        <?= csrf_field() ?>

        <div class="row g-3">
            <div class="col-12 col-md-7">
                <label class="form-label" for="nombre">Nombre del plan</label>
                <input class="form-control" id="nombre" name="nombre" maxlength="80" required
                       value="<?= esc(old('nombre', $plan['nombre']), 'attr') ?>">
            </div>
            <div class="col-6 col-md-3">
                <label class="form-label" for="precio_mensual">Precio ($/mes)</label>
                <input class="form-control" id="precio_mensual" name="precio_mensual" type="number" min="0"
                       value="<?= esc(old('precio_mensual', $plan['precio_mensual']), 'attr') ?>">
                <div class="form-text">0 = gratis</div>
            </div>
            <div class="col-6 col-md-2">
                <label class="form-label" for="orden">Orden</label>
                <input class="form-control" id="orden" name="orden" type="number" min="0"
                       value="<?= (int) $plan['orden'] ?>">
            </div>
        </div>

        <div>
            <label class="form-label" for="descripcion">Descripción</label>
            <input class="form-control" id="descripcion" name="descripcion" maxlength="255"
                   value="<?= esc(old('descripcion', $plan['descripcion'] ?? ''), 'attr') ?>">
        </div>

        <div class="d-flex gap-4">
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="destacado" name="destacado" value="1" <?= $plan['destacado'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="destacado">Destacado ("Mas elegido")</label>
            </div>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" role="switch" id="activo" name="activo" value="1" <?= $plan['activo'] ? 'checked' : '' ?>>
                <label class="form-check-label" for="activo">Activo (visible en /planes)</label>
            </div>
        </div>

        <fieldset class="mt-2">
            <legend class="form-label mb-1">Beneficios</legend>
            <p class="text-muted small mb-2">Marca o desmarca los beneficios que incluye este plan.</p>
            <div class="d-grid gap-2">
                <?php if (empty($pool)): ?>
                    <p class="text-muted small mb-0">Aun no hay beneficios. Agrega abajo los primeros.</p>
                <?php endif; ?>
                <?php foreach ($pool as $i => $texto): ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="ben<?= $i ?>" name="beneficios[]"
                               value="<?= esc($texto, 'attr') ?>" <?= in_array($texto, $marcados, true) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="ben<?= $i ?>"><?= esc($texto) ?></label>
                    </div>
                <?php endforeach; ?>
            </div>
            <label class="form-label mt-3" for="beneficios_nuevos">Agregar beneficios nuevos <span class="text-muted">(uno por linea)</span></label>
            <textarea class="form-control" id="beneficios_nuevos" name="beneficios_nuevos" rows="3" placeholder="Ej: Difusion en redes sociales de BioTour"></textarea>
        </fieldset>

        <div class="d-flex gap-2 mt-2">
            <button class="btn btn-biotour" type="submit">Guardar cambios</button>
            <a class="btn btn-outline-secondary" href="<?= site_url('admin/planes') ?>">Cancelar</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
