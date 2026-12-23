<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<?php
$badge = match ($r['estado_cod'] ?? '') {
    'completada', 'reservada' => 'ok',
    'cancelada', 'expirada'   => 'no',
    default                   => 'pend',
};
?>

<p><a href="<?= site_url('admin/reservas') ?>" class="btn btn-sm btn-outline-secondary">&larr; Volver a reservas</a></p>

<div class="admin__panel">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h2 class="h5 mb-0">Reserva <code><?= esc($r['codigo']) ?></code></h2>
        <span class="estado estado--<?= $badge ?>"><?= esc($r['estado'] ?? '—') ?></span>
    </div>

    <dl class="row mb-0">
        <dt class="col-sm-4">Oferta</dt><dd class="col-sm-8"><?= esc($r['oferta'] ?? '—') ?></dd>
        <dt class="col-sm-4">Pyme</dt><dd class="col-sm-8"><?= esc($r['pyme'] ?? '—') ?></dd>
        <dt class="col-sm-4">Viajero</dt><dd class="col-sm-8"><?= esc($r['viajero'] ?? '—') ?></dd>
        <dt class="col-sm-4">Correo del viajero</dt><dd class="col-sm-8"><?= esc($r['viajero_email'] ?? '—') ?></dd>
        <dt class="col-sm-4">Fecha de inicio</dt><dd class="col-sm-8"><?= esc(date('d/m/Y', strtotime((string) $r['fecha_inicio']))) ?></dd>
        <dt class="col-sm-4">Fecha de término</dt><dd class="col-sm-8"><?= esc(date('d/m/Y', strtotime((string) $r['fecha_fin']))) ?></dd>
        <dt class="col-sm-4">Personas</dt><dd class="col-sm-8"><?= (int) $r['personas'] ?></dd>
        <dt class="col-sm-4">Origen</dt><dd class="col-sm-8"><?= esc($r['origen'] ?? '—') ?></dd>
        <dt class="col-sm-4">Código de confirmación</dt><dd class="col-sm-8"><code><?= esc($r['codigo_confirmacion'] ?: '—') ?></code></dd>
        <dt class="col-sm-4">Creada</dt><dd class="col-sm-8"><?= esc(date('d/m/Y H:i', strtotime((string) $r['creado_en']))) ?></dd>
        <?php if (! empty($r['expira_en'])): ?>
            <dt class="col-sm-4">Vence el plazo</dt><dd class="col-sm-8"><?= esc(date('d/m/Y H:i', strtotime((string) $r['expira_en']))) ?></dd>
        <?php endif; ?>
    </dl>
</div>

<p class="text-muted mt-2" style="font-size:.9em">Vista de solo lectura. La gestión de reservas y pagos se opera desde su módulo.</p>
<?= $this->endSection() ?>
