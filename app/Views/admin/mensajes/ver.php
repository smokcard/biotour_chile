<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<?php $viajeroId = (int) ($conv['viajero_id'] ?? 0); ?>

<p><a href="<?= site_url('admin/mensajes') ?>" class="btn btn-sm btn-outline-secondary">&larr; Volver a mensajes</a></p>

<div class="admin__panel" style="margin-bottom:16px">
    <dl class="row mb-0">
        <dt class="col-sm-3">Asunto</dt><dd class="col-sm-9"><?= esc($conv['asunto'] ?: '—') ?></dd>
        <dt class="col-sm-3">Viajero</dt><dd class="col-sm-9"><?= esc($conv['viajero_nombre'] ?? '—') ?></dd>
        <dt class="col-sm-3">Pyme</dt><dd class="col-sm-9"><?= esc($conv['pyme_nombre'] ?? '—') ?></dd>
        <dt class="col-sm-3">Oferta</dt><dd class="col-sm-9"><?= esc($conv['oferta_nombre'] ?? '—') ?></dd>
    </dl>
</div>

<div class="admin__panel">
    <?php if ($hilo === []): ?>
        <p class="text-muted mb-0">Esta conversación no tiene mensajes.</p>
    <?php endif; ?>
    <?php foreach ($hilo as $m): ?>
        <?php $esViajero = (int) $m['autor_id'] === $viajeroId; ?>
        <div class="mb-3 <?= $esViajero ? '' : 'text-end' ?>">
            <div class="d-inline-block text-start p-2 rounded"
                 style="max-width:80%;background:<?= $esViajero ? '#eef2f7' : '#e8f4ec' ?>">
                <div class="fw-bold" style="font-size:.85em"><?= esc($m['autor_nombre'] ?? 'Usuario') ?><?= $esViajero ? ' (viajero)' : ' (pyme)' ?></div>
                <?php if (trim((string) $m['cuerpo']) !== ''): ?>
                    <div><?= nl2br(esc($m['cuerpo'])) ?></div>
                <?php endif; ?>
                <?php if (! empty($m['adjunto_ruta'])): ?>
                    <div class="text-muted" style="font-size:.85em"><i data-lucide="paperclip" style="width:13px"></i> Adjunto</div>
                <?php endif; ?>
                <div class="text-muted" style="font-size:.78em"><?= esc(date('d/m/Y H:i', strtotime((string) $m['creado_en']))) ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<p class="text-muted mt-2" style="font-size:.9em">Vista de solo lectura. El administrador no participa en las conversaciones.</p>
<?= $this->endSection() ?>
