<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0"><?= count($ofertas) ?> oferta(s)</p>
    <a class="btn btn-biotour" href="<?= site_url('admin/ofertas/nueva') ?>"><i data-lucide="plus" style="width:16px"></i> Nueva oferta</a>
</div>
<div class="admin__panel">
    <input class="form-control form-control-sm mb-3" data-filtra="tabla-ofertas" placeholder="Buscar oferta por nombre, comuna, categoria...">
    <table class="tabla-admin" id="tabla-ofertas">
        <thead><tr><th>Nombre</th><th>Pyme</th><th>Comuna</th><th>Precio</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($ofertas as $o): ?>
            <tr>
                <td data-etq="Nombre"><?= esc($o['nombre']) ?></td>
                <td data-etq="Pyme"><?= esc($o['pyme']) ?></td>
                <td data-etq="Comuna"><?= esc($o['comuna']) ?></td>
                <td data-etq="Precio"><?= clp((int) $o['precio_base']) ?></td>
                <td data-etq="Estado">
                    <span class="estado estado--<?= $o['estado'] === 'publicada' ? 'ok' : ($o['estado'] === 'borrador' ? 'pend' : 'off') ?>"><?= esc($o['estado']) ?></span>
                </td>
                <td data-etq="Acciones">
                    <div class="d-flex gap-1 justify-content-end flex-wrap">
                        <a class="btn btn-sm btn-outline-biotour" href="<?= site_url('admin/ofertas/' . $o['id'] . '/editar') ?>">Editar</a>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/ofertas/' . $o['id'] . '/media') ?>">Fotos</a>
                        <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('ofertas/' . $o['slug']) ?>" target="_blank">Ver</a>
                        <?php if ($o['estado'] !== 'publicada'): ?>
                        <form method="post" action="<?= site_url('admin/ofertas/' . $o['id'] . '/estado') ?>"><?= csrf_field() ?><input type="hidden" name="estado" value="publicada"><button class="btn btn-sm btn-biotour">Publicar</button></form>
                        <?php else: ?>
                        <form method="post" action="<?= site_url('admin/ofertas/' . $o['id'] . '/estado') ?>"><?= csrf_field() ?><input type="hidden" name="estado" value="inactiva"><button class="btn btn-sm btn-outline-secondary">Inactivar</button></form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($ofertas)): ?><tr><td colspan="6" class="text-muted">Aun no hay ofertas.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
