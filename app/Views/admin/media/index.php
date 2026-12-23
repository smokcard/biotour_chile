<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<a class="btn btn-sm btn-outline-secondary mb-3" href="<?= site_url('admin/ofertas/' . $oferta['id'] . '/editar') ?>"><i data-lucide="arrow-left" style="width:16px"></i> Volver a la oferta</a>

<div class="admin__panel mb-3">
    <h2 class="h6">Subir foto</h2>
    <p class="small text-muted">Solo BioTour sube multimedia. Se genera automaticamente la variante WebP y la miniatura difuminada. Maximo 5 MB.</p>
    <form method="post" action="<?= site_url('admin/ofertas/' . $oferta['id'] . '/media') ?>" enctype="multipart/form-data" class="d-flex flex-wrap gap-2 align-items-center">
        <?= csrf_field() ?>
        <input class="form-control" style="max-width:360px" type="file" name="foto" accept="image/jpeg,image/png,image/webp" required>
        <button class="btn btn-biotour" type="submit">Subir</button>
    </form>
</div>

<div class="admin__panel">
    <h2 class="h6 mb-3">Fotos de la oferta (<?= count($media) ?>)</h2>
    <?php if (empty($media)): ?>
        <p class="text-muted mb-0">Aun no hay fotos.</p>
    <?php else: ?>
        <div class="row g-3" id="listaMedia">
            <?php foreach ($media as $m): ?>
                <div class="col-6 col-md-3" data-id="<?= $m['id'] ?>">
                    <div class="rounded-3 overflow-hidden border" style="aspect-ratio:4/3; background:linear-gradient(135deg,#2f4a2b,#6b7a3a)">
                        <img src="<?= esc(site_url('media/ofertas/' . basename($m['ruta'])), 'attr') ?>" alt="Foto" style="width:100%;height:100%;object-fit:cover" data-img-fallback="hide">
                    </div>
                    <form method="post" action="<?= site_url('admin/media/' . $m['id'] . '/eliminar') ?>" class="mt-1" data-confirmar="¿Eliminar esta foto? No se puede deshacer." data-confirmar-titulo="Eliminar foto" data-confirmar-ok="Eliminar" data-confirmar-peligro>
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-secondary w-100" type="submit">Eliminar</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
