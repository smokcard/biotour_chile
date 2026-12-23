<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0"><?= count($banners) ?> banner(s)</p>
    <a class="btn btn-biotour" href="<?= site_url('admin/banners/nuevo') ?>"><i data-lucide="plus" style="width:16px"></i> Nuevo banner</a>
</div>
<div class="admin__panel">
    <table class="tabla-admin">
        <thead><tr><th>Imagen</th><th>Titulo</th><th>Orden</th><th>Activo</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($banners as $b): ?>
            <tr>
                <td data-etq="Imagen">
                    <img src="<?= base_url('assets/' . $b['imagen_ruta']) ?>" alt="" style="width:84px;height:48px;object-fit:cover;border-radius:.5rem;background:linear-gradient(120deg,#4a5d23,#1b6b7a)" data-img-fallback="dim">
                </td>
                <td data-etq="Titulo"><?= esc($b['titulo']) ?></td>
                <td data-etq="Orden"><?= (int) $b['orden'] ?></td>
                <td data-etq="Activo"><span class="estado estado--<?= $b['activo'] ? 'ok' : 'off' ?>"><?= $b['activo'] ? 'Si' : 'No' ?></span></td>
                <td data-etq="Acciones">
                    <div class="d-flex gap-1 justify-content-end flex-wrap">
                        <a class="btn btn-sm btn-outline-biotour" href="<?= site_url('admin/banners/' . $b['id'] . '/editar') ?>">Editar</a>
                        <form method="post" action="<?= site_url('admin/banners/' . $b['id']) ?>">
                            <?= csrf_field() ?>
                            <input type="hidden" name="titulo" value="<?= esc($b['titulo'], 'attr') ?>">
                            <input type="hidden" name="orden" value="<?= (int) $b['orden'] ?>">
                            <input type="hidden" name="activo" value="<?= $b['activo'] ? '' : '1' ?>">
                            <button class="btn btn-sm btn-outline-secondary"><?= $b['activo'] ? 'Desactivar' : 'Activar' ?></button>
                        </form>
                        <form method="post" action="<?= site_url('admin/banners/' . $b['id'] . '/eliminar') ?>" data-confirmar="¿Eliminar este banner? No se puede deshacer." data-confirmar-titulo="Eliminar banner" data-confirmar-ok="Eliminar" data-confirmar-peligro>
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($banners)): ?><tr><td colspan="5" class="text-muted">Sin banners.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
