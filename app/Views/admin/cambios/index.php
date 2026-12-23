<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<?php $nuevasPymes = $nuevasPymes ?? []; ?>

<!-- Altas de nuevas pymes (formulario publico "Suma tu negocio") -->
<h2 class="h5 mb-2"><i data-lucide="store" style="width:18px;vertical-align:-3px"></i> Nuevas pymes (<?= count($nuevasPymes) ?>)</h2>
<?php if (empty($nuevasPymes)): ?>
    <div class="admin__panel text-muted mb-4">No hay solicitudes de nuevas pymes.</div>
<?php endif; ?>
<?php foreach ($nuevasPymes as $sp): ?>
    <div class="admin__panel mb-3">
        <div class="d-flex justify-content-between flex-wrap gap-2">
            <div>
                <strong><?= esc($sp['nombre_fantasia']) ?></strong>
                <?php if (! empty($sp['comuna'])): ?><span class="text-muted">· <?= esc($sp['comuna']) ?></span><?php endif; ?>
                <span class="estado estado--pend">pendiente</span>
            </div>
            <small class="text-muted"><?= esc($sp['creado_en']) ?></small>
        </div>
        <div class="row g-2 small mt-1">
            <div class="col-md-4"><strong>Correo:</strong> <?= esc($sp['email']) ?></div>
            <div class="col-md-4"><strong>Teléfono:</strong> <?= esc($sp['telefono']) ?></div>
            <?php if (! empty($sp['rut'])): ?><div class="col-md-4"><strong>RUT:</strong> <?= esc($sp['rut']) ?></div><?php endif; ?>
            <?php if (! empty($sp['razon_social'])): ?><div class="col-md-6"><strong>Razón social:</strong> <?= esc($sp['razon_social']) ?></div><?php endif; ?>
            <div class="col-12"><strong>Descripción:</strong> <?= esc($sp['descripcion']) ?></div>
        </div>
        <div class="d-flex flex-wrap gap-2 mt-3">
            <a class="btn btn-sm btn-biotour" href="<?= site_url('admin/pymes/nueva?desde=' . (int) $sp['id']) ?>"><i data-lucide="user-plus" style="width:15px"></i> Crear cuenta</a>
            <form method="post" action="<?= site_url('admin/solicitudes-pyme/' . (int) $sp['id'] . '/rechazar') ?>" class="d-flex gap-2" data-confirmar="¿Rechazar la solicitud de &quot;<?= esc($sp['nombre_fantasia'], 'attr') ?>&quot; (<?= esc($sp['email'], 'attr') ?>)?" data-confirmar-titulo="Rechazar solicitud" data-confirmar-ok="Rechazar" data-confirmar-peligro>
                <?= csrf_field() ?>
                <input class="form-control form-control-sm" name="comentario" placeholder="Motivo (opcional)">
                <button class="btn btn-sm btn-outline-secondary">Rechazar</button>
            </form>
        </div>
    </div>
<?php endforeach; ?>

<h2 class="h5 mb-2 mt-4"><i data-lucide="git-pull-request" style="width:18px;vertical-align:-3px"></i> Cambios de datos de pymes</h2>
<p class="text-muted"><?= count($items) ?> solicitud(es) de cambio. Revisa el antes/después y aprueba o rechaza.</p>
<?php if (empty($items)): ?>
    <div class="admin__panel text-muted">No hay solicitudes.</div>
<?php endif; ?>
<?php foreach ($items as $it): ?>
    <div class="admin__panel mb-3">
        <div class="d-flex justify-content-between flex-wrap gap-2">
            <div>
                <strong><?= esc($it['pyme']) ?></strong> · <?= esc($it['entidad']) ?> #<?= (int) $it['entidad_id'] ?>
                <span class="estado estado--<?= $it['estado'] === 'pendiente' ? 'pend' : ($it['estado'] === 'aprobada' ? 'ok' : 'no') ?>"><?= esc($it['estado']) ?></span>
            </div>
            <small class="text-muted"><?= esc($it['solicitado_en']) ?></small>
        </div>
        <?php if (! empty($it['cambio_plan'])): ?>
            <div class="alert alert-info py-2 mt-2 mb-0"><i data-lucide="gem" style="width:16px;vertical-align:-3px"></i> Solicita cambio de plan: <strong><?= esc($it['cambio_plan']['de']) ?></strong> → <strong><?= esc($it['cambio_plan']['a']) ?></strong></div>
        <?php endif; ?>
        <div class="row g-3 mt-1">
            <div class="col-md-6"><h3 class="h6">Antes</h3><pre class="bg-light p-2 rounded small mb-0"><?= esc(json_encode($it['anteriores'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre></div>
            <div class="col-md-6"><h3 class="h6">Despues (solicitado)</h3><pre class="bg-light p-2 rounded small mb-0"><?= esc(json_encode($it['nuevos'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></pre></div>
        </div>
        <?php if ($it['estado'] === 'pendiente'): ?>
            <div class="d-flex flex-wrap gap-2 mt-3">
                <form method="post" action="<?= site_url('admin/cambios/' . $it['id'] . '/aprobar') ?>" class="d-flex gap-2 flex-grow-1" data-confirmar="¿Aprobar y aplicar estos cambios?">
                    <?= csrf_field() ?>
                    <input class="form-control form-control-sm" name="comentario" placeholder="Comentario (opcional)">
                    <button class="btn btn-sm btn-biotour">Aprobar</button>
                </form>
                <form method="post" action="<?= site_url('admin/cambios/' . $it['id'] . '/rechazar') ?>" class="d-flex gap-2">
                    <?= csrf_field() ?>
                    <input class="form-control form-control-sm" name="comentario" placeholder="Motivo">
                    <button class="btn btn-sm btn-outline-secondary">Rechazar</button>
                </form>
            </div>
        <?php elseif (! empty($it['comentario'])): ?>
            <p class="small text-muted mt-2 mb-0">Comentario: <?= esc($it['comentario']) ?></p>
        <?php endif; ?>
    </div>
<?php endforeach; ?>
<?= $this->endSection() ?>
