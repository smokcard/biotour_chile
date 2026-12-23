<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>

<?php if ($simulado): ?>
    <div class="alert alert-info d-flex align-items-center gap-2">
        <i data-lucide="info"></i> Pagos en modo demo: los cobros son simulados, así que algunos montos son preliminares.
    </div>
<?php endif; ?>

<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="kpi kpi--verde"><div class="kpi__valor"><?= (int) $kpis['ofertas'] ?></div><div class="kpi__etq">Ofertas publicadas</div></div></div>
    <div class="col-6 col-lg-3"><div class="kpi kpi--cielo"><div class="kpi__valor"><?= (int) $kpis['pymes'] ?></div><div class="kpi__etq">Pymes activas</div></div></div>
    <div class="col-6 col-lg-3"><div class="kpi kpi--pastizal"><div class="kpi__valor"><?= (int) $kpis['reservas'] ?></div><div class="kpi__etq">Reservas (total)</div></div></div>
    <div class="col-6 col-lg-3"><div class="kpi kpi--naranja"><div class="kpi__valor" style="font-size:1.5rem"><?= clp((int) $kpis['planes']) ?></div><div class="kpi__etq">Recaudado en planes</div></div></div>
</div>

<div class="row g-3">
    <div class="col-12 col-lg-7">
        <div class="admin__panel h-100">
            <h2 class="h6 mb-3">Reservas por estado</h2>
            <div id="chartReservas"></div>
        </div>
    </div>
    <div class="col-12 col-lg-5">
        <div class="admin__panel mb-3">
            <h2 class="h6 mb-2">Pendientes de tu revision</h2>
            <ul class="list-unstyled d-grid gap-2 mb-0">
                <li class="d-flex justify-content-between"><span>Nuevas pymes</span> <a href="<?= site_url('admin/cambios') ?>" class="estado estado--pend"><?= (int) ($pymesPendientes ?? 0) ?></a></li>
                <li class="d-flex justify-content-between"><span>Cambios de datos</span> <a href="<?= site_url('admin/cambios') ?>" class="estado estado--pend"><?= (int) $cambiosPendientes ?></a></li>
                <li class="d-flex justify-content-between"><span>Reseñas por moderar</span> <a href="<?= site_url('admin/resenas') ?>" class="estado estado--pend"><?= (int) $resenasPendientes ?></a></li>
            </ul>
        </div>
        <div class="admin__panel">
            <h2 class="h6 mb-2">Accesos rapidos</h2>
            <div class="d-grid gap-2">
                <a class="btn btn-biotour" href="<?= site_url('admin/ofertas/nueva') ?>">Nueva oferta</a>
                <a class="btn btn-outline-biotour" href="<?= site_url('admin/pymes/nueva') ?>">Nueva pyme</a>
                <a class="btn btn-outline-biotour" href="<?= site_url('admin/comisiones/csv') ?>">Exportar comisiones (CSV)</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script nonce="<?= csp_nonce() ?>">
(function () {
  const el = document.getElementById('chartReservas');
  if (!el || !window.ApexCharts) return;
  const datos = <?= json_encode($porEstado, JSON_UNESCAPED_UNICODE) ?>;
  const etiquetas = Object.keys(datos);
  const paleta = ['#4d6d48', '#3d7e92', '#c3b43f', '#ed832b', '#6b372c', '#838d2c'];
  new ApexCharts(el, {
    chart: { type: 'bar', height: 260, fontFamily: 'inherit', toolbar: { show: false } },
    series: [{ name: 'Reservas', data: etiquetas.length ? Object.values(datos) : [0] }],
    xaxis: { categories: etiquetas.length ? etiquetas : ['sin datos'] },
    plotOptions: { bar: { borderRadius: 6, distributed: true, columnWidth: '55%' } },
    colors: paleta,
    legend: { show: false },
    dataLabels: { enabled: false },
    yaxis: { labels: { formatter: (v) => Math.round(v) } },
  }).render();
})();
</script>
<?= $this->endSection() ?>
