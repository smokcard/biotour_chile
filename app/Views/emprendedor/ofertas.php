<?= $this->extend('layouts/panel') ?>
<?= $this->section('contenido') ?>

<?php
$badge = static function (string $cod): array {
    return match ($cod) {
        'publicada' => ['bg-success', 'Publicada'],
        'inactiva'  => ['bg-secondary', 'Pausada'],
        'borrador'  => ['bg-warning text-dark', 'Borrador'],
        default     => ['bg-light text-dark', $cod],
    };
};
?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h4 mb-0">Mis publicaciones</h1>
        <p class="text-muted mb-0 small">Edita precios, pausa las que no quieras mostrar o súbeles fotos.</p>
    </div>
    <a href="<?= site_url('emprendedor/publicar') ?>" class="btn btn-bt-accent btn-sm"><i data-lucide="plus" style="width:15px;vertical-align:-3px"></i> Publicar nueva</a>
</div>

<?php if (empty($ofertas)): ?>
    <div class="bt-glass p-4 text-center text-muted">Aún no tienes publicaciones. <a href="<?= site_url('emprendedor/publicar') ?>">Crea la primera</a>.</div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($ofertas as $o): [$bgc, $txt] = $badge((string) $o['estado_cod']); ?>
            <div class="col-12 col-lg-6">
                <div class="bt-glass p-0 overflow-hidden h-100 d-flex">
                    <div style="width:120px;min-width:120px;background:#eef0ea url('<?= esc($o['imagen'] ?? '', 'attr') ?>') center/cover no-repeat;"></div>
                    <div class="p-3 flex-grow-1 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <h2 class="h6 mb-1"><?= esc($o['nombre']) ?></h2>
                            <span class="badge <?= $bgc ?> rounded-pill"><?= esc($txt) ?></span>
                        </div>
                        <div class="text-muted small mb-2">
                            <?= esc($o['comuna'] ?? '') ?> · <?= esc($o['categoria'] ?? '') ?><br>
                            <strong><?= clp((int) $o['precio_base']) ?></strong> / <?= esc($o['unidad_precio']) ?> · hasta <?= (int) $o['capacidad'] ?> pers.
                        </div>
                        <div class="mt-auto d-flex flex-wrap gap-2">
                            <a href="<?= site_url('emprendedor/ofertas/' . (int) $o['id'] . '/editar') ?>" class="btn btn-sm btn-bt-primary"><i data-lucide="pencil" style="width:14px;vertical-align:-3px"></i> Editar</a>
                            <form method="post" action="<?= site_url('emprendedor/ofertas/' . (int) $o['id'] . '/estado') ?>" class="d-inline">
                                <?= csrf_field() ?>
                                <?php if ($o['estado_cod'] === 'publicada'): ?>
                                    <input type="hidden" name="accion" value="pausar">
                                    <button class="btn btn-sm btn-outline-secondary"><i data-lucide="pause" style="width:14px;vertical-align:-3px"></i> Pausar</button>
                                <?php else: ?>
                                    <input type="hidden" name="accion" value="activar">
                                    <button class="btn btn-sm btn-outline-success"><i data-lucide="play" style="width:14px;vertical-align:-3px"></i> Activar</button>
                                <?php endif; ?>
                            </form>
                            <a href="<?= site_url('ofertas/' . esc($o['slug'], 'url')) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary"><i data-lucide="external-link" style="width:14px;vertical-align:-3px"></i> Ver</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
