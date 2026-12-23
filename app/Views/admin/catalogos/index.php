<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<div class="row g-3">
    <div class="col-12 col-lg-5">
        <div class="admin__panel">
            <h2 class="h6 mb-3">Comunas</h2>

            <form method="post" action="<?= site_url('admin/catalogos/visibilidad') ?>" class="mb-3">
                <?= csrf_field() ?>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="ocultar" name="ocultar" value="1" data-autosubmit <?= ! empty($ocultarComunas) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="ocultar">Ocultar comunas deshabilitadas en el sitio</label>
                </div>
                <div class="form-text">Si esta apagado, las comunas deshabilitadas se muestran como "Próximamente".</div>
            </form>

            <form method="post" action="<?= site_url('admin/catalogos/demo') ?>" class="mb-3">
                <?= csrf_field() ?>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="ocultar_ejemplos" name="ocultar_ejemplos" value="1" data-autosubmit <?= ! empty($ocultarEjemplos) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="ocultar_ejemplos">Ocultar contenido de ejemplo en el sitio</label>
                </div>
                <div class="form-text">Actívalo para producción: oculta del portal las ofertas marcadas como ejemplo. Déjalo apagado mientras el catálogo sea de demostración.</div>
            </form>

            <table class="tabla-admin mb-3">
                <thead><tr><th>Comuna</th><th>Estado</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($comunas as $c): ?>
                    <tr>
                        <td data-etq="Comuna"><?= esc($c['nombre']) ?></td>
                        <td data-etq="Estado"><span class="estado estado--<?= $c['habilitada'] ? 'ok' : 'off' ?>"><?= $c['habilitada'] ? 'Habilitada' : 'Próximamente' ?></span></td>
                        <td data-etq="Accion">
                            <div class="d-flex gap-1 justify-content-end flex-wrap align-items-center">
                                <?php if (! empty($c['imagen_ruta'])): ?>
                                    <img src="<?= base_url('assets/' . $c['imagen_ruta']) ?>" alt="" style="width:34px;height:34px;object-fit:cover;border-radius:.4rem" data-img-fallback="hide">
                                <?php endif; ?>
                                <a class="btn btn-sm btn-outline-biotour" href="<?= site_url('admin/catalogos/comuna/' . $c['id'] . '/editar') ?>"><i data-lucide="pencil" style="width:14px"></i> Editar</a>
                                <form method="post" action="<?= site_url('admin/catalogos/comuna/' . $c['id']) ?>">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-secondary"><?= $c['habilitada'] ? 'Deshabilitar' : 'Habilitar' ?></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>

            <form method="post" action="<?= site_url('admin/catalogos/comuna') ?>" class="d-flex flex-wrap gap-2 align-items-end border-top pt-3">
                <?= csrf_field() ?>
                <div class="flex-grow-1">
                    <label class="form-label small mb-1" for="comuna_nombre">Nueva comuna</label>
                    <input class="form-control form-control-sm" id="comuna_nombre" name="nombre" placeholder="Nombre de la comuna" required>
                </div>
                <div class="form-check mb-1">
                    <input class="form-check-input" type="checkbox" id="comuna_hab" name="habilitada" value="1">
                    <label class="form-check-label small" for="comuna_hab">Habilitada</label>
                </div>
                <button class="btn btn-sm btn-biotour"><i data-lucide="plus" style="width:14px"></i> Agregar</button>
            </form>
        </div>
    </div>
    <div class="col-12 col-lg-7">
        <div class="admin__panel mb-3">
            <h2 class="h6 mb-3">Categorias</h2>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <?php foreach (($categorias[0] ?? []) as $cat): ?>
                    <span class="chip"><i data-lucide="<?= esc($cat['icono'] ?? 'tag', 'attr') ?>" style="width:14px"></i> <?= esc($cat['nombre']) ?></span>
                <?php endforeach; ?>
            </div>
            <form method="post" action="<?= site_url('admin/catalogos/categoria') ?>" class="row g-2 align-items-end border-top pt-3">
                <?= csrf_field() ?>
                <div class="col-12 col-sm-5">
                    <label class="form-label small mb-1" for="cat_nombre">Nueva categoria</label>
                    <input class="form-control form-control-sm" id="cat_nombre" name="nombre" placeholder="Nombre" required>
                </div>
                <div class="col-6 col-sm-4">
                    <label class="form-label small mb-1" for="cat_icono">Icono <span class="text-muted">(Lucide)</span></label>
                    <input class="form-control form-control-sm" id="cat_icono" name="icono" placeholder="compass" value="compass">
                </div>
                <div class="col-6 col-sm-3">
                    <button class="btn btn-sm btn-biotour w-100"><i data-lucide="plus" style="width:14px"></i> Agregar</button>
                </div>
            </form>
            <div class="form-text mt-1">Nombres de iconos en <a href="https://lucide.dev/icons/" target="_blank" rel="noopener">lucide.dev/icons</a>.</div>
        </div>
        <div class="admin__panel">
            <h2 class="h6 mb-3">Etiquetas</h2>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <?php foreach ($etiquetas as $e): ?>
                    <span class="chip d-inline-flex align-items-center gap-1">
                        <?= esc($e['nombre']) ?>
                        <form method="post" action="<?= site_url('admin/catalogos/etiqueta/' . $e['id'] . '/eliminar') ?>" class="d-inline"
                              data-confirmar="¿Eliminar la etiqueta &quot;<?= esc($e['nombre'], 'attr') ?>&quot;? Se quitará de las publicaciones que la usen." data-confirmar-peligro>
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-sm btn-link text-danger p-0 lh-1" title="Eliminar" aria-label="Eliminar etiqueta">&times;</button>
                        </form>
                    </span>
                <?php endforeach; ?>
            </div>
            <form method="post" action="<?= site_url('admin/catalogos/etiqueta') ?>" class="d-flex flex-wrap gap-2 align-items-end border-top pt-3">
                <?= csrf_field() ?>
                <div class="flex-grow-1">
                    <label class="form-label small mb-1" for="et_nombre">Nueva etiqueta</label>
                    <input class="form-control form-control-sm" id="et_nombre" name="nombre" placeholder="Ej: Vista panoramica" required>
                </div>
                <button class="btn btn-sm btn-biotour"><i data-lucide="plus" style="width:14px"></i> Agregar</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
