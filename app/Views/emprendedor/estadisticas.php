<?= $this->extend('layouts/panel') ?>
<?= $this->section('contenido') ?>

<?php
$mesCorto = static function (string $ym): string {
    $m = [1 => 'ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    [$y, $mm] = array_map('intval', explode('-', $ym));
    return ($m[$mm] ?? $mm) . ' ' . substr((string) $y, 2);
};
$maxVenta = 1;
foreach ($ventasMes as $v) {
    $maxVenta = max($maxVenta, (int) $v['monto']);
}
?>

<h1 class="h4 mb-1">Estadísticas</h1>
<p class="text-muted small mb-3">Resumen de <?= esc($pyme['nombre_fantasia']) ?>.</p>

<div class="row g-3 mb-4">
    <?php
    $tarjetas = [
        ['Ventas concretadas', clp((int) $kpis['ventas_monto']), 'trending-up'],
        ['Reservas vendidas', (string) (int) $kpis['ventas_n'], 'calendar-check'],
        ['Ticket promedio', clp((int) $kpis['ticket']), 'receipt'],
        ['Pendientes por responder', (string) (int) $pendientes, 'clock'],
    ];
    foreach ($tarjetas as [$et, $val, $ico]): ?>
        <div class="col-6 col-lg-3">
            <div class="bt-glass p-3 h-100">
                <div class="d-flex align-items-center gap-2 text-muted small mb-1"><i data-lucide="<?= $ico ?>" style="width:15px"></i> <?= $et ?></div>
                <div class="fs-4 fw-bold" style="color:var(--bt-verde)"><?= $val ?></div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-8">
        <div class="bt-glass p-3 h-100">
            <h2 class="h6 mb-3">Venta por mes</h2>
            <?php if (empty($ventasMes)): ?>
                <p class="text-muted small mb-0">Aún no hay ventas registradas.</p>
            <?php else: ?>
                <?php foreach ($ventasMes as $ym => $v): $w = round(100 * (int) $v['monto'] / $maxVenta, 1); ?>
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div class="text-muted small" style="width:56px"><?= esc($mesCorto($ym)) ?></div>
                        <div class="flex-grow-1" style="background:#eef0ea;border-radius:6px;overflow:hidden">
                            <div style="width:<?= $w ?>%;min-width:2px;height:16px;background:var(--bt-verde);border-radius:6px"></div>
                        </div>
                        <div class="small fw-semibold text-end" style="width:90px"><?= clp((int) $v['monto']) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="bt-glass p-3 h-100 text-center d-flex flex-column justify-content-center">
            <h2 class="h6 mb-2">Calificación</h2>
            <?php if (($calif['n'] ?? 0) > 0): ?>
                <div class="display-6 fw-bold" style="color:var(--bt-naranjo)"><?= esc($calif['prom']) ?><span class="fs-5 text-muted">/5</span></div>
                <div class="text-warning fs-5"><?= str_repeat('★', (int) round((float) $calif['prom'])) . str_repeat('☆', 5 - (int) round((float) $calif['prom'])) ?></div>
                <div class="text-muted small"><?= (int) $calif['n'] ?> reseña(s)</div>
                <a href="<?= site_url('emprendedor/resenas') ?>" class="btn btn-sm btn-outline-secondary mt-2">Ver reseñas</a>
            <?php else: ?>
                <p class="text-muted small mb-0">Todavía sin reseñas publicadas.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
