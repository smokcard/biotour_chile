<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>

<section class="bt-seccion">
    <div class="bt-contenedor" style="max-width:920px">
        <h1 class="h3 mb-4"><i data-lucide="shopping-cart" style="width:26px;vertical-align:-4px" aria-hidden="true"></i> <?= tt('Tu carrito') ?></h1>

        <?php if (empty($ofertas)): ?>
            <div class="bt-panel text-center py-5">
                <i data-lucide="shopping-cart" style="width:48px;opacity:.4" aria-hidden="true"></i>
                <p class="fs-5 mt-3 mb-1"><?= tt('Tu carrito está vacío.') ?></p>
                <p class="text-muted mb-3"><?= tt('Agrega experiencias desde sus fichas para armar tu viaje.') ?></p>
                <a class="btn btn-biotour" href="<?= site_url('buscar') ?>"><?= tt('Explorar experiencias') ?></a>
            </div>
        <?php else: ?>
            <div class="row g-3">
                <!-- Detalle de la reserva -->
                <div class="col-12 col-lg-7">
                    <div class="bt-panel d-grid gap-3">
                        <h2 class="h6 mb-0"><?= tt('Detalle de tu reserva') ?></h2>
                        <?php foreach ($ofertas as $o): ?>
                            <div class="d-flex flex-wrap align-items-start gap-3 border-bottom pb-3">
                                <div class="flex-grow-1" style="min-width:12rem">
                                    <a class="h6 mb-1 d-block text-decoration-none" href="<?= site_url('ofertas/' . $o['slug']) ?>"><?= esc(t_contenido('oferta', (int)($o['id'] ?? 0), 'nombre', $o['nombre'])) ?></a>
                                    <p class="text-muted small mb-1">
                                        <span class="badge rounded-pill text-bg-light border fw-normal"><?= esc(tt($o['categoria'])) ?></span>
                                        <i data-lucide="map-pin" style="width:13px;vertical-align:-2px" aria-hidden="true"></i> <?= esc(tt($o['comuna'])) ?>
                                        · <i data-lucide="users" style="width:13px;vertical-align:-2px" aria-hidden="true"></i> <?= tt('hasta') ?> <?= (int) $o['capacidad'] ?>
                                    </p>
                                    <p class="small mb-1"><?= clp((int) $o['precio_base']) ?> <small class="text-muted">/ <?= esc(tt($o['unidad_precio'])) ?></small></p>
                                    <?php if (! empty($o['descripcion'])): ?>
                                        <p class="text-muted small mb-1"><?= esc(recorta(t_contenido('oferta', (int)($o['id'] ?? 0), 'descripcion', $o['descripcion']), 120)) ?></p>
                                    <?php endif; ?>
                                    <?php if (! empty($o['servicios'])): ?>
                                        <div class="d-flex flex-wrap gap-1 mb-1">
                                            <?php foreach ($o['servicios'] as $s): ?>
                                                <span class="badge rounded-pill text-bg-light border fw-normal"><i data-lucide="check" style="width:11px;vertical-align:-1px" aria-hidden="true"></i> <?= esc(tt($s)) ?></span>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ((int) $o['disponible'] === 0): ?>
                                        <p class="small text-danger mb-0"><i data-lucide="calendar-x" style="width:13px;vertical-align:-2px"></i> <?= tt('No disponible por ahora') ?></p>
                                    <?php endif; ?>
                                </div>
                                <form method="post" action="<?= site_url('carrito/actualizar') ?>" class="d-flex align-items-center gap-1">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="oferta_id" value="<?= (int) $o['id'] ?>">
                                    <label class="small text-muted mb-0" for="cant<?= (int) $o['id'] ?>"><?= tt('Cant.') ?></label>
                                    <input class="form-control form-control-sm" style="width:4.4rem" id="cant<?= (int) $o['id'] ?>" type="number" name="cantidad" min="1" max="<?= (int) ($o['capacidad'] ?: 99) ?>" value="<?= (int) $o['cantidad'] ?>">
                                    <button class="btn btn-sm btn-outline-biotour" type="submit" title="Actualizar cantidad" aria-label="Actualizar cantidad"><i data-lucide="refresh-cw" style="width:14px" aria-hidden="true"></i></button>
                                </form>
                                <div class="text-end" style="min-width:5.5rem">
                                    <strong><?= clp((int) $o['subtotal']) ?></strong>
                                </div>
                                <form method="post" action="<?= site_url('carrito/' . (int) $o['id'] . '/quitar') ?>">
                                    <?= csrf_field() ?>
                                    <button class="btn btn-sm btn-outline-secondary" type="submit" title="Quitar" aria-label="Quitar del carrito"><i data-lucide="trash-2" style="width:14px" aria-hidden="true"></i></button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-outline-biotour btn-sm" href="<?= site_url('buscar') ?>"><?= tt('Seguir explorando') ?></a>
                            <form method="post" action="<?= site_url('carrito/vaciar') ?>" class="ms-auto" data-confirmar="<?= esc(tt('¿Vaciar el carrito?'), 'attr') ?>" data-confirmar-titulo="<?= esc(tt('Vaciar el carrito'), 'attr') ?>" data-confirmar-ok="<?= esc(tt('Vaciar'), 'attr') ?>" data-confirmar-cancelar="<?= esc(tt('Cancelar'), 'attr') ?>" data-confirmar-peligro>
                                <?= csrf_field() ?>
                                <button class="btn btn-outline-secondary btn-sm" type="submit"><i data-lucide="trash-2" style="width:14px" aria-hidden="true"></i> <?= tt('Vaciar') ?></button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Resumen + cupon (siempre visible) -->
                <div class="col-12 col-lg-5">
                    <div class="bt-panel position-lg-sticky" style="top:90px">
                        <h2 class="h6 mb-3"><?= tt('Resumen') ?></h2>

                        <!-- Codigo de cupon (siempre visible) -->
                        <form method="post" action="<?= site_url('carrito/cupon') ?>" class="mb-2">
                            <?= csrf_field() ?>
                            <label class="form-label small mb-1" for="cupon"><i data-lucide="ticket-percent" style="width:15px;vertical-align:-3px"></i> <?= tt('Código de cupón') ?> <span class="text-muted"><?= tt('(válido solo en cabañas)') ?></span></label>
                            <div class="d-flex gap-2">
                                <input class="form-control" id="cupon" name="cupon" value="<?= esc($cupon['codigo'] ?? '', 'attr') ?>" placeholder="Ej: BIOTOUR10" autocomplete="off">
                                <button class="btn btn-outline-biotour" type="submit"><?= tt('Aplicar') ?></button>
                            </div>
                        </form>
                        <?php if (! empty($cupon['ok'])): ?>
                            <div class="alert alert-success py-2 small d-flex justify-content-between align-items-center mb-3">
                                <span><i data-lucide="check-circle" style="width:14px"></i> <?= tt('Cupón') ?> <strong><?= esc($cupon['codigo']) ?></strong> <?= tt('aplicado sobre cabañas.') ?></span>
                                <form method="post" action="<?= site_url('carrito/cupon/quitar') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-link text-danger p-0" type="submit"><?= tt('Quitar') ?></button></form>
                            </div>
                        <?php elseif (! empty($cupon['codigo']) && ! empty($cupon['error'])): ?>
                            <p class="small text-danger mb-3"><i data-lucide="alert-triangle" style="width:14px"></i> <?= esc(tt($cupon['error'])) ?></p>
                        <?php endif; ?>

                        <ul class="list-unstyled d-grid gap-2 mb-3">
                            <li class="d-flex justify-content-between"><span class="text-muted"><?= tt('Subtotal') ?></span> <span><?= clp((int) $total) ?></span></li>
                            <?php if ((int) $descuento > 0): ?>
                                <li class="d-flex justify-content-between text-success"><span><?= tt('Descuento (cabañas)') ?></span> <span>- <?= clp((int) $descuento) ?></span></li>
                            <?php endif; ?>
                            <li class="d-flex justify-content-between fs-5 fw-bold border-top pt-2"><span><?= tt('Total') ?></span> <span><?= clp((int) $totalFinal) ?></span></li>
                        </ul>
                        <p class="text-muted small"><?= tt('El total es referencial. El pago se coordina al reservar cada experiencia (transferencia validada por BioTour).') ?></p>

                        <a class="btn btn-biotour btn-lg w-100" href="<?= site_url('carrito/pago') ?>"><i data-lucide="arrow-right" style="width:18px" aria-hidden="true"></i> <?= tt('Continuar al pago') ?></a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>
