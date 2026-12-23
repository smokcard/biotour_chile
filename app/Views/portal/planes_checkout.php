<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>

<section class="bt-seccion">
    <div class="bt-contenedor" style="max-width:520px">

        <?php if (session('error')): ?>
            <div class="alert alert-danger"><?= esc(session('error')) ?></div>
        <?php endif; ?>

        <div class="bt-pago">
            <div class="bt-pago__head">
                <span class="bt-pago__mp">
                    <i class="fa-solid fa-wallet" aria-hidden="true"></i> <?= esc($gateway) ?>
                </span>
                <?php if (! empty($simulado)): ?>
                    <span class="bt-pago__demo"><?= tt('Modo demo · pago simulado') ?></span>
                <?php endif; ?>
            </div>

            <div class="bt-pago__body">
                <p class="text-muted mb-1"><?= tt('Estás contratando') ?></p>
                <h1 class="h4 mb-3"><?= tt('Plan') ?> <?= esc(t_contenido('plan', (int)($plan['id'] ?? 0), 'nombre', $plan['nombre'] ?? '')) ?></h1>

                <div class="bt-pago__monto">
                    <span class="bt-pago__clp"><?= clp((int) $venta['monto']) ?></span>
                    <small class="text-muted">/ <?= tt('mes') ?></small>
                </div>

                <ul class="bt-pago__detalle">
                    <li><span><?= tt('Emprendimiento') ?></span><b>BioTour · <?= tt('plan mensual') ?></b></li>
                    <li><span><?= tt('Referencia') ?></span><b><?= esc($venta['referencia']) ?></b></li>
                    <li><span><?= tt('Medio de pago') ?></span><b><?= esc($gateway) ?></b></li>
                </ul>

                <?php if (! empty($simulado)): ?>
                    <p class="bt-pago__aviso">
                        <i data-lucide="info" aria-hidden="true"></i>
                        <?= tt('Esta es una pasarela') ?> <b><?= tt('simulada') ?></b> <?= tt('para la demostración: no se realiza ningún cobro real ni se piden datos de tarjeta. Al confirmar, se activa tu plan y se registra la venta.') ?>
                    </p>
                <?php endif; ?>

                <form method="post" action="<?= site_url('planes/checkout/' . rawurlencode($venta['referencia'])) ?>">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-biotour w-100 btn-lg">
                        <i class="fa-solid fa-lock" aria-hidden="true"></i>
                        <?= tt('Pagar') ?> <?= clp((int) $venta['monto']) ?>
                    </button>
                </form>
                <a class="btn btn-link w-100 mt-2 text-muted" href="<?= site_url('planes/cancelar/' . rawurlencode($venta['referencia'])) ?>">
                    <?= tt('Cancelar y volver a los planes') ?>
                </a>
            </div>
        </div>

        <p class="text-center text-muted small mt-3">
            <i data-lucide="shield-check" style="width:15px"></i>
            <?= tt('Pago protegido. BioTour no guarda los datos de tu tarjeta.') ?>
        </p>
    </div>
</section>

<style>
.bt-pago{background:#fff;border:1px solid var(--bt-borde,#e6e6e6);border-radius:1rem;overflow:hidden;box-shadow:0 10px 30px rgba(0,0,0,.06)}
.bt-pago__head{display:flex;align-items:center;justify-content:space-between;gap:.5rem;padding:1rem 1.25rem;background:#009ee3;color:#fff}
.bt-pago__mp{font-weight:700;letter-spacing:.2px}
.bt-pago__demo{font-size:.75rem;background:rgba(255,255,255,.2);padding:.2rem .6rem;border-radius:999px}
.bt-pago__body{padding:1.5rem 1.25rem}
.bt-pago__monto{display:flex;align-items:baseline;gap:.4rem;margin-bottom:1rem}
.bt-pago__clp{font-size:2.1rem;font-weight:800;color:var(--bt-verde-nativo,#243318)}
.bt-pago__detalle{list-style:none;padding:0;margin:0 0 1rem;border-top:1px solid #eee}
.bt-pago__detalle li{display:flex;justify-content:space-between;gap:1rem;padding:.6rem 0;border-bottom:1px solid #eee;font-size:.95rem}
.bt-pago__detalle li span{color:#777}
.bt-pago__aviso{background:#f3f8ec;border:1px solid #d9e8c4;color:#3b5323;border-radius:.6rem;padding:.75rem .9rem;font-size:.85rem;display:flex;gap:.5rem;align-items:flex-start}
.bt-pago__aviso i{flex:0 0 auto;width:18px}
</style>

<?= $this->endSection() ?>
