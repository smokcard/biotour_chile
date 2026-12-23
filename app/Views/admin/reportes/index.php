<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>

<?php
// 'YYYY-MM' -> 'mmm aa' (ej. 2026-01 -> ene 26)
$mesCorto = static function (string $ym): string {
    $meses = [1 => 'ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    [$y, $m] = array_map('intval', explode('-', $ym));
    return ($meses[$m] ?? $m) . ' ' . substr((string) $y, 2);
};
$labelsMes = array_map($mesCorto, array_keys($ventasMes));
?>

<div class="d-flex flex-wrap gap-2 align-items-center justify-content-between mb-3">
    <form method="get" class="d-flex align-items-center gap-2">
        <label class="text-muted small mb-0">Emprendimiento:</label>
        <select name="pyme" class="form-select form-select-sm" style="width:auto" data-autosubmit>
            <option value="">Todos</option>
            <?php foreach ($pymes as $p): ?>
                <option value="<?= (int) $p['id'] ?>" <?= $pymeId === (int) $p['id'] ? 'selected' : '' ?>><?= esc($p['nombre']) ?></option>
            <?php endforeach; ?>
        </select>
        <?php if ($pymeId): ?><a href="<?= site_url('admin/reportes') ?>" class="btn btn-sm btn-outline-secondary">Quitar filtro</a><?php endif; ?>
    </form>
    <div class="d-flex gap-2 flex-wrap">
        <a href="<?= site_url('admin/reportes/excel.xlsx') ?>" class="btn btn-sm btn-biotour"><i data-lucide="sheet" style="width:15px"></i> Excel con diseño</a>
        <a href="<?= site_url('admin/reportes/visual') ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-biotour"><i data-lucide="file-text" style="width:15px"></i> Reporte visual (PDF)</a>
        <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i data-lucide="download" style="width:15px"></i> CSV</button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="<?= site_url('admin/reportes/excel') ?>">Resumen de ventas (CSV)</a></li>
                <li><a class="dropdown-item" href="<?= site_url('admin/reportes/reservas.csv') ?>">Detalle de reservas (CSV)</a></li>
            </ul>
        </div>
    </div>
</div>

<!-- KPIs -->
<?php $planesN = array_sum(array_map(fn ($v) => (int) $v['n'], $ventasPlanMes)); ?>
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="kpi kpi--verde"><div class="kpi__valor"><?= (int) $kpis['ventas_n'] ?></div><div class="kpi__etq">Reservas concretadas</div></div></div>
    <div class="col-6 col-lg-3"><div class="kpi kpi--cielo"><div class="kpi__valor"><?= count($pymes) ?></div><div class="kpi__etq">Emprendimientos</div></div></div>
    <div class="col-6 col-lg-3"><div class="kpi kpi--pastizal"><div class="kpi__valor"><?= $planesN ?></div><div class="kpi__etq">Planes vendidos</div></div></div>
    <div class="col-6 col-lg-3"><div class="kpi kpi--naranja"><div class="kpi__valor" style="font-size:1.5rem"><?= clp((int) $kpis['planes_monto']) ?></div><div class="kpi__etq">Venta de planes</div></div></div>
</div>

<div class="row g-3">
    <!-- Venta general por mes -->
    <div class="col-12 col-lg-7">
        <div class="admin__panel h-100">
            <h2 class="h6 mb-3">Reservas por mes <?= $pymeId ? '· ' . esc(current(array_filter($pymes, fn ($p) => (int) $p['id'] === $pymeId))['nombre'] ?? '') : '' ?></h2>
            <div id="chartVentas"></div>
        </div>
    </div>
    <!-- Top pymes -->
    <div class="col-12 col-lg-5">
        <div class="admin__panel h-100">
            <h2 class="h6 mb-3">Emprendimientos con más reservas</h2>
            <div id="chartTop"></div>
        </div>
    </div>
</div>

<div class="row g-3 mt-0">
    <!-- Venta de planes por mes -->
    <div class="col-12 col-lg-7">
        <div class="admin__panel h-100">
            <h2 class="h6 mb-3">Venta de planes por mes</h2>
            <div id="chartPlanes"></div>
        </div>
    </div>
    <!-- Planes por tipo -->
    <div class="col-12 col-lg-5">
        <div class="admin__panel h-100">
            <h2 class="h6 mb-3">Ingresos por tipo de plan</h2>
            <div id="chartPlanTipo"></div>
        </div>
    </div>
</div>

<!-- Mapa de calor pyme x mes -->
<div class="admin__panel mt-3">
    <h2 class="h6 mb-1">Mapa de calor · reservas por emprendimiento y mes</h2>
    <p class="text-muted small mb-3">Cuanto más intenso el verde, más reservas. Útil para ver las mejores fechas de cada emprendimiento.</p>
    <div class="table-responsive">
        <table class="tabla-admin tabla-calor" style="font-size:.82rem">
            <thead>
                <tr>
                    <th style="text-align:left">Emprendimiento</th>
                    <?php foreach ($heatmap['meses'] as $m): ?><th><?= esc($mesCorto($m)) ?></th><?php endforeach; ?>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $max = max(1, (int) $heatmap['max']); ?>
                <?php foreach ($heatmap['filas'] as $fila): ?>
                    <tr>
                        <td style="text-align:left;white-space:nowrap"><?= esc($fila['nombre']) ?></td>
                        <?php foreach ($heatmap['meses'] as $m): ?>
                            <?php $val = (int) ($fila['valores'][$m] ?? 0); $op = $val > 0 ? round(0.12 + 0.88 * ($val / $max), 2) : 0; ?>
                            <td style="text-align:center;<?= $op > 0 ? 'background:rgba(77,109,72,' . $op . ');color:' . ($op > .55 ? '#fff' : '#243a22') : 'color:#c4ccc0' ?>"
                                title="<?= esc($fila['nombre']) ?> · <?= esc($mesCorto($m)) ?>: <?= (int) $val ?> reserva(s)">
                                <?= $val > 0 ? (int) $val : '·' ?>
                            </td>
                        <?php endforeach; ?>
                        <td style="text-align:right;font-weight:700;white-space:nowrap"><?= (int) $fila['total'] ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Resumen por pyme -->
<div class="admin__panel mt-3">
    <h2 class="h6 mb-3">Resumen por emprendimiento</h2>
    <div class="table-responsive">
        <table class="tabla-admin">
            <thead><tr><th>Emprendimiento</th><th>Plan</th><th>Reservas concretadas</th></tr></thead>
            <tbody>
                <?php foreach ($resumenPymes as $r): ?>
                    <tr>
                        <td data-etq="Emprendimiento"><?= esc($r['nombre']) ?></td>
                        <td data-etq="Plan"><?= esc($r['plan']) ?></td>
                        <td data-etq="Reservas"><?= (int) $r['n'] ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($resumenPymes)): ?><tr><td colspan="3" class="text-muted">Sin datos de reservas todavía.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script nonce="<?= csp_nonce() ?>">
(function () {
  if (!window.ApexCharts) return;
  const verde = '#4d6d48', cielo = '#3d7e92';
  const paleta = ['#4d6d48', '#3d7e92', '#c3b43f', '#ed832b', '#6b372c', '#838d2c', '#2f4a2b', '#b08a1e'];
  const clp = (v) => '$' + Number(v || 0).toLocaleString('es-CL');
  const miles = (v) => '$' + Math.round(v / 1000) + 'k';
  const base = { chart: { fontFamily: 'inherit', toolbar: { show: false }, animations: { speed: 500 } }, dataLabels: { enabled: false } };
  const render = (id, opt) => { const el = document.getElementById(id); if (el) new ApexCharts(el, opt).render(); };

  const labelsMes = <?= json_encode($labelsMes, JSON_UNESCAPED_UNICODE) ?>;

  // Reservas por mes (area) — cantidades, no montos
  const ventas = <?= json_encode(array_values(array_map(fn ($v) => (int) $v['n'], $ventasMes))) ?>;
  render('chartVentas', { ...base,
    chart: { ...base.chart, type: 'area', height: 300 },
    series: [{ name: 'Reservas', data: ventas }],
    xaxis: { categories: labelsMes },
    yaxis: { labels: { formatter: (v) => Math.round(v) } },
    colors: [verde], stroke: { curve: 'smooth', width: 3 },
    fill: { type: 'gradient', gradient: { opacityFrom: .4, opacityTo: .05 } },
    tooltip: { y: { formatter: (v) => Math.round(v) + ' reserva(s)' } },
  });

  // Top pymes (barra horizontal) — por cantidad de reservas
  const topL = <?= json_encode(array_map(fn ($p) => $p['nombre'], $topPymes), JSON_UNESCAPED_UNICODE) ?>;
  const topD = <?= json_encode(array_map(fn ($p) => (int) $p['n'], $topPymes)) ?>;
  render('chartTop', { ...base,
    chart: { ...base.chart, type: 'bar', height: 300 },
    series: [{ name: 'Reservas', data: topD }],
    xaxis: { categories: topL, labels: { formatter: (v) => Math.round(v) } },
    plotOptions: { bar: { horizontal: true, borderRadius: 4, distributed: true } },
    colors: paleta, legend: { show: false },
    tooltip: { y: { formatter: (v) => Math.round(v) + ' reserva(s)' } },
  });

  // Venta de planes por mes (barra)
  const planMesL = <?= json_encode(array_map($mesCorto, array_keys($ventasPlanMes)), JSON_UNESCAPED_UNICODE) ?>;
  const planMesD = <?= json_encode(array_values(array_map(fn ($v) => (int) $v['monto'], $ventasPlanMes))) ?>;
  render('chartPlanes', { ...base,
    chart: { ...base.chart, type: 'bar', height: 300 },
    series: [{ name: 'Planes', data: planMesD }],
    xaxis: { categories: planMesL },
    yaxis: { labels: { formatter: miles } },
    plotOptions: { bar: { borderRadius: 4, columnWidth: '55%' } },
    colors: [cielo],
    tooltip: { y: { formatter: clp } },
  });

  // Ingresos por tipo de plan (donut)
  const ptL = <?= json_encode(array_keys($ventasPlanPlan), JSON_UNESCAPED_UNICODE) ?>;
  const ptD = <?= json_encode(array_values($ventasPlanPlan)) ?>;
  render('chartPlanTipo', { ...base,
    chart: { ...base.chart, type: 'donut', height: 300 },
    series: ptD, labels: ptL, colors: paleta,
    legend: { position: 'bottom' },
    tooltip: { y: { formatter: clp } },
  });
})();
</script>
<?= $this->endSection() ?>
