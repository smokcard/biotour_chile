<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>

<p><a href="<?= site_url('admin/resenas') ?>" class="btn btn-sm btn-outline-secondary">&larr; Volver a moderacion</a></p>

<div class="admin__panel">
    <div class="d-flex flex-wrap align-items-start justify-content-between gap-3" style="margin-bottom:12px">
        <div>
            <h3 style="margin:0 0 4px"><?= esc($r['oferta']) ?></h3>
            <div class="text-muted">Autor: <?= esc(trim($r['autor'] . ' ' . ($r['autor_apellidos'] ?? ''))) ?></div>
        </div>
        <?php $badge = $r['estado'] === 'publicada' ? 'ok' : ($r['estado'] === 'pendiente' ? 'pend' : 'no'); ?>
        <span class="estado estado--<?= $badge ?>"><?= esc($r['estado_nombre'] ?? $r['estado']) ?></span>
    </div>

    <div style="margin:10px 0"><span class="bt-estrellas" style="font-size:1.4em"><?= str_repeat('★', (int) $r['estrellas']) . str_repeat('☆', 5 - (int) $r['estrellas']) ?></span> <strong><?= (int) $r['estrellas'] ?>/5</strong></div>

    <blockquote style="border-left:4px solid var(--bt-verde-nativo);padding:8px 14px;margin:14px 0;background:#f7f8f5;border-radius:6px">
        <?= $r['comentario'] ? nl2br(esc($r['comentario'])) : '<span class="text-muted">Sin comentario.</span>' ?>
    </blockquote>

    <dl class="row" style="margin-bottom:0">
        <dt class="col-sm-3 text-muted">Fecha</dt><dd class="col-sm-9"><?= esc($r['creada_en'] ?? '—') ?></dd>
        <?php if (! empty($r['revisada_en'])): ?>
            <dt class="col-sm-3 text-muted">Revisada</dt><dd class="col-sm-9"><?= esc($r['revisada_en']) ?></dd>
        <?php endif; ?>
    </dl>
</div>

<div class="admin__panel" style="margin-top:16px">
    <h4 style="margin-top:0">Evidencias (<?= count($evidencias) ?>)</h4>
    <?php if (empty($evidencias)): ?>
        <p class="text-muted" style="margin-bottom:0">Esta resena no adjunta evidencia.</p>
    <?php else: ?>
        <div class="d-flex flex-wrap gap-2">
            <?php foreach ($evidencias as $ev): ?>
                <a href="<?= esc(site_url('media/' . $ev['ruta']), 'attr') ?>" target="_blank" rel="noopener" style="display:block;width:150px;height:110px;border-radius:8px;overflow:hidden;border:1px solid #ddd">
                    <img src="<?= esc(site_url('media/' . $ev['ruta']), 'attr') ?>" alt="Evidencia" style="width:100%;height:100%;object-fit:cover" data-img-fallback="hide-eee">
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<div class="admin__panel" style="margin-top:16px">
    <div class="d-flex gap-2 flex-wrap">
        <?php if ($r['estado'] === 'pendiente'): ?>
            <form method="post" action="<?= site_url('admin/resenas/' . $r['id'] . '/moderar') ?>"><?= csrf_field() ?><input type="hidden" name="accion" value="publicar"><button class="btn btn-biotour">Publicar</button></form>
            <form method="post" action="<?= site_url('admin/resenas/' . $r['id'] . '/moderar') ?>"><?= csrf_field() ?><input type="hidden" name="accion" value="rechazar"><button class="btn btn-outline-secondary">Rechazar</button></form>
        <?php elseif ($r['estado'] === 'publicada'): ?>
            <form method="post" action="<?= site_url('admin/resenas/' . $r['id'] . '/ocultar') ?>"><?= csrf_field() ?><button class="btn btn-outline-secondary">Ocultar de la ficha</button></form>
        <?php elseif ($r['estado'] === 'oculta'): ?>
            <form method="post" action="<?= site_url('admin/resenas/' . $r['id'] . '/mostrar') ?>"><?= csrf_field() ?><button class="btn btn-biotour">Mostrar en la ficha</button></form>
        <?php endif; ?>
        <a href="<?= site_url('ofertas/' . $r['oferta_slug']) ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary">Ver oferta en el portal</a>
    </div>
</div>
<?= $this->endSection() ?>
