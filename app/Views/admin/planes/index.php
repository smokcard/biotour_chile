<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<div class="alert alert-info d-flex gap-2 align-items-start">
    <i data-lucide="info" style="width:18px;flex:0 0 auto;margin-top:2px"></i>
    <span>Los planes de beneficios son <strong>provisionales</strong> (en revision con BioTour). Aqui puedes activarlos o desactivarlos; se muestran en la pagina publica <a href="<?= site_url('planes') ?>" target="_blank" rel="noopener">/planes</a>.</span>
</div>
<div class="admin__panel">
    <table class="tabla-admin">
        <thead><tr><th>Plan</th><th>Precio</th><th>Beneficios</th><th>Destacado</th><th>Activo</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($todos as $p): ?>
            <?php
            $benef = [];
            foreach ($planes as $pa) {
                if ((int) $pa['id'] === (int) $p['id']) { $benef = $pa['beneficios'] ?? []; break; }
            }
            ?>
            <tr>
                <td data-etq="Plan"><strong><?= esc($p['nombre']) ?></strong><?php if (! empty($p['descripcion'])): ?><br><span class="text-muted small"><?= esc($p['descripcion']) ?></span><?php endif; ?></td>
                <td data-etq="Precio"><?= (int) $p['precio_mensual'] === 0 ? 'Gratis' : '$' . number_format((int) $p['precio_mensual'], 0, ',', '.') . '/mes' ?></td>
                <td data-etq="Beneficios"><?= count($benef) ?></td>
                <td data-etq="Destacado"><?= $p['destacado'] ? '★' : '—' ?></td>
                <td data-etq="Activo"><span class="estado estado--<?= $p['activo'] ? 'ok' : 'off' ?>"><?= $p['activo'] ? 'Si' : 'No' ?></span></td>
                <td data-etq="Acciones">
                    <div class="d-flex gap-1 justify-content-end flex-wrap">
                        <a class="btn btn-sm btn-outline-biotour" href="<?= site_url('admin/planes/' . $p['id'] . '/editar') ?>">Editar</a>
                        <form method="post" action="<?= site_url('admin/planes/' . $p['id'] . '/alternar') ?>">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-secondary"><?= $p['activo'] ? 'Desactivar' : 'Activar' ?></button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($todos)): ?><tr><td colspan="6" class="text-muted">Sin planes.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
