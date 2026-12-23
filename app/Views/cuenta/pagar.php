<?= $this->extend('layouts/panel') ?>
<?= $this->section('contenido') ?>

<?php $pe = $pago['estado'] ?? null; ?>

<div class="d-flex align-items-center gap-2 mb-3">
    <a href="<?= site_url('cuenta/reservas') ?>" class="btn btn-sm btn-outline-secondary"><i data-lucide="arrow-left" style="width:15px"></i></a>
    <h1 class="h4 mb-0">Pagar reserva <?= esc($reserva['codigo']) ?></h1>
</div>

<div class="row g-3" style="max-width:860px">
    <div class="col-12 col-lg-5">
        <div class="bt-glass p-3 h-100">
            <h2 class="h6 mb-2"><?= esc($reserva['alojamiento']) ?></h2>
            <p class="text-muted small mb-2">Anfitrión: <strong><?= esc($reserva['anfitrion']) ?></strong></p>
            <div class="p-3 rounded-3 bg-white border text-center mb-2">
                <div class="text-muted small">Total a transferir</div>
                <div class="fs-3 fw-bold" style="color:var(--bt-verde)"><?= clp((int) $reserva['monto_total']) ?></div>
            </div>
            <?php if (! empty($reserva['expira_en'])): $ts = strtotime((string) $reserva['expira_en']); ?>
                <?php $restante = $ts ? $ts - time() : 0; ?>
                <?php // Muestra el tiempo restante configurado en admin/parametros. ?>
                <p class="small <?= $restante > 0 ? 'text-warning' : 'text-danger' ?> mb-0">
                    <i data-lucide="timer" style="width:14px;vertical-align:-2px"></i>
                    <?php if ($restante > 0): ?>
                        Tienes <?= (int) floor($restante / 3600) ?>h <?= (int) floor(($restante % 3600) / 60) ?>m para pagar (hasta el <?= date('d/m/Y H:i', $ts) ?>).
                    <?php else: ?>
                        El plazo para pagar venció el <?= date('d/m/Y H:i', $ts) ?>.
                    <?php endif; ?>
                </p>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <div class="bt-glass p-3 mb-3">
            <h2 class="h6 mb-2"><i data-lucide="landmark" style="width:16px;vertical-align:-3px"></i> Datos para transferir</h2>
            <?php if (empty($cuentas)): ?>
                <p class="text-muted small mb-0">El anfitrión aún no cargó una cuenta bancaria. Escríbele por mensajes para coordinar el pago.</p>
            <?php else: foreach ($cuentas as $c): ?>
                <div class="p-2 rounded-3 bg-white border mb-2 small">
                    <div class="fw-semibold"><?= esc($c['banco']) ?> · <?= esc($c['tipo_cuenta']) ?></div>
                    <div>N° <strong><?= esc($c['numero_cuenta']) ?></strong></div>
                    <div>Titular: <?= esc($c['titular']) ?><?php if (! empty($c['rut_titular'])): ?> · RUT <?= esc($c['rut_titular']) ?><?php endif; ?></div>
                    <?php if (! empty($c['email_transferencia'])): ?><div>Enviar aviso a: <?= esc($c['email_transferencia']) ?></div><?php endif; ?>
                </div>
            <?php endforeach; endif; ?>
        </div>

        <div class="bt-glass p-3">
            <h2 class="h6 mb-2"><i data-lucide="upload" style="width:16px;vertical-align:-3px"></i> Subir comprobante</h2>
            <?php if ($pe === 'validado'): ?>
                <div class="alert alert-success mb-0 small"><i data-lucide="check-circle" style="width:16px;vertical-align:-3px"></i> Tu pago ya fue validado por el anfitrión. ¡No tienes que hacer nada más!</div>
            <?php elseif ($pe === 'por_validar'): ?>
                <div class="alert alert-info mb-0 small"><i data-lucide="clock" style="width:16px;vertical-align:-3px"></i> Ya recibimos tu comprobante (<?= date('d/m/Y H:i', strtotime((string) $pago['subido_en'])) ?>). El anfitrión lo está revisando.</div>
            <?php else: ?>
                <?php if ($pe === 'rechazado' && ! empty($pago['motivo_rechazo'])): ?>
                    <div class="alert alert-warning small"><strong>Comprobante anterior rechazado:</strong> <?= esc($pago['motivo_rechazo']) ?></div>
                <?php endif; ?>
                <form method="post" action="<?= site_url('cuenta/reservas/pagar/' . esc($reserva['codigo'], 'url')) ?>" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <input type="file" name="comprobante" class="form-control" accept="image/jpeg,image/png,image/webp" required>
                        <div class="form-text">Foto o captura de la transferencia. JPG, PNG o WEBP, máx. 3 MB.</div>
                    </div>
                    <button class="btn btn-bt-accent fw-bold"><i data-lucide="send" style="width:16px;vertical-align:-3px"></i> Enviar comprobante</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
