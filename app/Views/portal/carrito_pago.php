<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>

<section class="bt-seccion">
    <div class="bt-contenedor" style="max-width:960px">
        <div class="mb-4">
            <a class="text-decoration-none small text-muted" href="<?= site_url('carrito') ?>"><i data-lucide="arrow-left" style="width:14px;vertical-align:-2px"></i> <?= tt('Volver al carrito') ?></a>
            <h1 class="h3 mt-1 mb-1"><i data-lucide="credit-card" style="width:24px;vertical-align:-4px" aria-hidden="true"></i> <?= tt('Resumen de pago') ?></h1>
            <p class="text-muted mb-0"><?= tt('El pago de cada experiencia se coordina directo con la pyme por transferencia, y BioTour valida el comprobante.') ?></p>
        </div>

        <div class="row g-4">
            <!-- Detalle de la reserva -->
            <div class="col-12 col-lg-7">
                <div class="bt-panel d-grid gap-3">
                    <h2 class="h6 mb-0"><?= tt('Detalle de tu reserva') ?></h2>
                    <?php foreach ($ofertas as $o): ?>
                        <div class="border rounded-4 p-3">
                            <div class="d-flex justify-content-between gap-2">
                                <div>
                                    <strong><?= esc(t_contenido('oferta', (int)($o['id'] ?? 0), 'nombre', $o['nombre'])) ?></strong>
                                    <div class="text-muted small"><?= esc(tt($o['categoria'])) ?> · <?= esc(tt($o['comuna'])) ?> · <?= tt('hasta') ?> <?= (int) $o['capacidad'] ?> <?= tt('personas') ?></div>
                                </div>
                                <div class="text-end text-nowrap ps-2">
                                    <div class="small text-muted"><?= clp((int) $o['precio_base']) ?> × <?= (int) $o['cantidad'] ?></div>
                                    <strong><?= clp((int) $o['subtotal']) ?></strong>
                                </div>
                            </div>
                            <?php if (! empty($o['servicios'])): ?>
                                <div class="d-flex flex-wrap gap-1 mt-2">
                                    <?php foreach ($o['servicios'] as $s): ?>
                                        <span class="badge rounded-pill text-bg-light border fw-normal"><i data-lucide="check" style="width:11px;vertical-align:-1px"></i> <?= esc(tt($s)) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <a class="btn btn-outline-biotour btn-sm mt-3" href="<?= site_url('reservar/' . (int) $o['id']) ?>"><i data-lucide="calendar-check" style="width:14px" aria-hidden="true"></i> <?= tt('Reservar esta experiencia') ?></a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Resumen / total -->
            <div class="col-12 col-lg-5">
                <div class="bt-panel position-lg-sticky" style="top:90px">
                    <h2 class="h6 mb-3"><?= tt('Total') ?></h2>
                    <ul class="list-unstyled d-grid gap-2 mb-3">
                        <li class="d-flex justify-content-between"><span class="text-muted"><?= tt('Subtotal') ?></span> <span><?= clp((int) $total) ?></span></li>
                        <?php if ((int) $descuento > 0): ?>
                            <li class="d-flex justify-content-between text-success"><span><?= tt('Descuento cupón') ?><?= ! empty($cupon['codigo']) ? ' (' . esc($cupon['codigo']) . ')' : '' ?></span> <span>- <?= clp((int) $descuento) ?></span></li>
                        <?php endif; ?>
                        <li class="d-flex justify-content-between fs-4 fw-bold border-top pt-2"><span><?= tt('A pagar') ?></span> <span><?= clp((int) $totalFinal) ?></span></li>
                    </ul>

                    <div class="bg-crema rounded-4 p-3">
                        <p class="fw-semibold small mb-2"><i data-lucide="info" style="width:15px;vertical-align:-3px" aria-hidden="true"></i> <?= tt('¿Cómo se paga?') ?></p>
                        <ol class="small mb-0 ps-3">
                            <li><?= tt('Reserva cada experiencia con su botón.') ?></li>
                            <li><?= tt('Coordinas el pago con la pyme y envías el comprobante.') ?></li>
                            <li><?= tt('BioTour valida el comprobante y confirma tu reserva.') ?></li>
                        </ol>
                        <?php $horario = ajuste('validacion_horario', ''); ?>
                        <?php if ($horario !== ''): ?>
                            <p class="small text-muted mb-0 mt-2"><i data-lucide="clock" style="width:13px;vertical-align:-2px"></i> <?= tt('Validación:') ?> <?= esc($horario) ?>. <?= tt('Fuera de ese horario queda en revisión.') ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?= $this->endSection() ?>
