<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0"><?= count($cupones) ?> cupón(es)</p>
    <a class="btn btn-biotour" href="<?= site_url('admin/cupones/nuevo') ?>"><i data-lucide="plus" style="width:16px"></i> Nuevo cupón</a>
</div>
<div class="admin__panel">
    <table class="tabla-admin">
        <thead><tr><th>Codigo</th><th>Descuento</th><th>Minimo</th><th>Usos</th><th>Vigencia</th><th>Activo</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($cupones as $c): ?>
            <tr>
                <td data-etq="Codigo"><strong><?= esc($c['codigo']) ?></strong><?php if (! empty($c['descripcion'])): ?><br><span class="text-muted small"><?= esc($c['descripcion']) ?></span><?php endif; ?></td>
                <td data-etq="Descuento"><?= $c['tipo_descuento'] === 'monto' ? '$' . number_format((int) $c['valor'], 0, ',', '.') : (int) $c['valor'] . '%' ?></td>
                <td data-etq="Minimo"><?= (int) $c['minimo_compra'] > 0 ? '$' . number_format((int) $c['minimo_compra'], 0, ',', '.') : '—' ?></td>
                <td data-etq="Usos"><?= (int) $c['usos_actuales'] ?><?= $c['usos_maximos'] !== null ? ' / ' . (int) $c['usos_maximos'] : '' ?></td>
                <td data-etq="Vigencia"><?= $c['vigente_hasta'] ? 'hasta ' . esc($c['vigente_hasta']) : 'sin limite' ?></td>
                <td data-etq="Activo"><span class="estado estado--<?= $c['activo'] ? 'ok' : 'off' ?>"><?= $c['activo'] ? 'Si' : 'No' ?></span></td>
                <td data-etq="Acciones">
                    <div class="d-flex gap-1 justify-content-end flex-wrap">
                        <a class="btn btn-sm btn-outline-biotour" href="<?= site_url('admin/cupones/' . $c['id'] . '/editar') ?>">Editar</a>
                        <form method="post" action="<?= site_url('admin/cupones/' . $c['id'] . '/alternar') ?>">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-secondary"><?= $c['activo'] ? 'Desactivar' : 'Activar' ?></button>
                        </form>
                        <form method="post" action="<?= site_url('admin/cupones/' . $c['id'] . '/eliminar') ?>"
                              data-confirmar="¿Eliminar el cupón <?= esc($c['codigo'], 'attr') ?>? Esta acción no se puede deshacer." data-confirmar-peligro>
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($cupones)): ?><tr><td colspan="7" class="text-muted">Sin cupones.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
