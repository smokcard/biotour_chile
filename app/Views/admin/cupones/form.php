<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<?php $esEdicion = ! empty($cupon); ?>
<div class="admin__panel" style="max-width:720px">
    <form method="post" action="<?= $esEdicion ? site_url('admin/cupones/' . $cupon['id']) : site_url('admin/cupones') ?>">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label" for="codigo">Codigo</label>
                <input class="form-control text-uppercase" id="codigo" name="codigo" maxlength="30" required
                       value="<?= esc(old('codigo', $cupon['codigo'] ?? ''), 'attr') ?>" placeholder="BIENVENIDA10">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="descripcion">Descripción</label>
                <input class="form-control" id="descripcion" name="descripcion" maxlength="160"
                       value="<?= esc(old('descripcion', $cupon['descripcion'] ?? ''), 'attr') ?>" placeholder="10% en tu primera reserva">
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label" for="tipo_descuento">Tipo</label>
                <select class="form-select" id="tipo_descuento" name="tipo_descuento">
                    <?php $tipo = old('tipo_descuento', $cupon['tipo_descuento'] ?? 'porcentaje'); ?>
                    <option value="porcentaje" <?= $tipo === 'porcentaje' ? 'selected' : '' ?>>Porcentaje (%)</option>
                    <option value="monto" <?= $tipo === 'monto' ? 'selected' : '' ?>>Monto ($)</option>
                </select>
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label" for="valor">Valor</label>
                <input class="form-control" id="valor" name="valor" type="number" min="0" required
                       value="<?= esc(old('valor', $cupon['valor'] ?? ''), 'attr') ?>">
            </div>
            <div class="col-6 col-md-4">
                <label class="form-label" for="minimo_compra">Minimo de compra ($)</label>
                <input class="form-control" id="minimo_compra" name="minimo_compra" type="number" min="0"
                       value="<?= esc(old('minimo_compra', $cupon['minimo_compra'] ?? 0), 'attr') ?>">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="oferta_id">Oferta (opcional)</label>
                <select class="form-select" id="oferta_id" name="oferta_id">
                    <option value="">Todas las ofertas</option>
                    <?php $of = (int) old('oferta_id', $cupon['oferta_id'] ?? 0); foreach ($ofertas as $o): ?>
                        <option value="<?= (int) $o['id'] ?>" <?= $of === (int) $o['id'] ? 'selected' : '' ?>><?= esc($o['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 col-md-6">
                <label class="form-label" for="usos_maximos">Usos maximos (vacio = sin limite)</label>
                <input class="form-control" id="usos_maximos" name="usos_maximos" type="number" min="0"
                       value="<?= esc(old('usos_maximos', $cupon['usos_maximos'] ?? ''), 'attr') ?>">
            </div>
            <div class="col-6 col-md-6">
                <label class="form-label" for="vigente_desde">Vigente desde</label>
                <input class="form-control" id="vigente_desde" name="vigente_desde" type="date"
                       value="<?= esc(old('vigente_desde', $cupon['vigente_desde'] ?? ''), 'attr') ?>">
            </div>
            <div class="col-6 col-md-6">
                <label class="form-label" for="vigente_hasta">Vigente hasta</label>
                <input class="form-control" id="vigente_hasta" name="vigente_hasta" type="date"
                       value="<?= esc(old('vigente_hasta', $cupon['vigente_hasta'] ?? ''), 'attr') ?>">
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="activo" name="activo" value="1"
                        <?= old('activo', $cupon['activo'] ?? 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="activo">Cupon activo</label>
                </div>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button class="btn btn-biotour"><?= $esEdicion ? 'Guardar cambios' : 'Crear cupon' ?></button>
            <a class="btn btn-outline-secondary" href="<?= site_url('admin/cupones') ?>">Cancelar</a>
        </div>
    </form>
</div>
<?= $this->endSection() ?>
