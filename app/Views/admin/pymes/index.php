<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0"><?= count($pymes) ?> pyme(s)</p>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-biotour" href="<?= site_url('admin/pymes/sii') ?>"><i data-lucide="file-check" style="width:16px"></i> Cumplimiento SII</a>
        <a class="btn btn-biotour" href="<?= site_url('admin/pymes/nueva') ?>"><i data-lucide="plus" style="width:16px"></i> Nueva pyme</a>
    </div>
</div>
<div class="admin__panel">
    <input class="form-control form-control-sm mb-3" data-filtra="tabla-pymes" placeholder="Buscar pyme por nombre, comuna, correo...">
    <table class="tabla-admin" id="tabla-pymes">
        <thead><tr><th>Nombre</th><th>Comuna</th><th>Responsable</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($pymes as $p): ?>
            <tr>
                <td data-etq="Nombre"><?= esc($p['nombre_fantasia']) ?></td>
                <td data-etq="Comuna"><?= esc($p['comuna']) ?></td>
                <td data-etq="Responsable"><?= esc($p['email']) ?></td>
                <td data-etq="Estado">
                    <span class="estado estado--<?= $p['estado_codigo'] === 'activa' ? 'ok' : 'off' ?>"><?= esc($p['estado']) ?></span>
                    <?php if (($p['sancion'] ?? 'ninguna') !== 'ninguna'): ?>
                        <span class="estado estado--pend d-block mt-1" title="<?= esc($p['sancion_motivo'] ?? '', 'attr') ?>"><?= esc($p['sancion']) ?><?= ! empty($p['sancion_hasta']) ? ' · hasta ' . esc($p['sancion_hasta']) : '' ?></span>
                    <?php endif; ?>
                </td>
                <td data-etq="Acciones">
                    <div class="d-flex gap-1 justify-content-end">
                        <a class="btn btn-sm btn-outline-biotour" href="<?= site_url('admin/pymes/' . $p['id'] . '/editar') ?>">Editar</a>
                        <form method="post" action="<?= site_url('admin/pymes/' . $p['id'] . '/estado') ?>" data-confirmar="<?= $p['estado_codigo'] === 'activa' ? '¿Desactivar' : '¿Activar' ?> a &quot;<?= esc($p['nombre_fantasia'], 'attr') ?>&quot;?" data-confirmar-titulo="<?= $p['estado_codigo'] === 'activa' ? 'Desactivar pyme' : 'Activar pyme' ?>">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-secondary" type="submit"><?= $p['estado_codigo'] === 'activa' ? 'Desactivar' : 'Activar' ?></button>
                        </form>
                        <form method="post" action="<?= site_url('admin/pymes/' . $p['id'] . '/eliminar') ?>"
                              data-confirmar="¿Eliminar a &quot;<?= esc($p['nombre_fantasia'], 'attr') ?>&quot;? Solo se puede si no tiene publicaciones ni ventas. No se puede deshacer."
                              data-confirmar-titulo="Eliminar pyme" data-confirmar-peligro>
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger" type="submit">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($pymes)): ?><tr><td colspan="5" class="text-muted">Aun no hay pymes.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
