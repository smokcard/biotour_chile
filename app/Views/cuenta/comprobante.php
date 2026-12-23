<?php
$noches = max(1, (int) round((strtotime($reserva['fecha_fin']) - strtotime($reserva['fecha_inicio'])) / 86400));
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= esc($titulo) ?></title>
<link rel="icon" href="<?= base_url('assets/img/favicon.svg') ?>" type="image/svg+xml">
<style>
    :root { --verde:#4a5d23; --crema:#f6f4e4; --tinta:#2b3a1f; }
    * { box-sizing:border-box; }
    body { margin:0; background:#e9ead9; color:var(--tinta); font-family:Arial,Helvetica,sans-serif; padding:28px 16px; }
    .hoja { max-width:720px; margin:0 auto; background:#fff; border-radius:14px; overflow:hidden; box-shadow:0 4px 22px rgba(0,0,0,.12); }
    .cab { background:var(--verde); color:var(--crema); padding:26px 32px; display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:8px; }
    .cab h1 { margin:0; font-size:26px; letter-spacing:.5px; }
    .cab .sub { color:#d4e2a3; font-size:13px; }
    .cab .cod { text-align:right; font-size:13px; }
    .cab .cod strong { display:block; font-size:22px; letter-spacing:1px; }
    .cuerpo { padding:28px 32px; }
    .estado { display:inline-block; background:var(--verde); color:#fff; border-radius:999px; padding:4px 14px; font-size:13px; font-weight:bold; margin-bottom:18px; }
    h2 { font-size:19px; margin:0 0 4px; }
    .lugar { color:#6b7a52; margin:0 0 20px; }
    table { width:100%; border-collapse:collapse; margin:0 0 20px; }
    td { padding:11px 12px; border-bottom:1px solid #eceee0; font-size:15px; vertical-align:top; }
    td.k { color:#6b7a52; width:42%; }
    td.v { font-weight:bold; text-align:right; }
    .total td { border-top:2px solid var(--verde); border-bottom:none; font-size:18px; }
    .total .v { color:var(--verde); }
    .nota { background:var(--crema); border-radius:10px; padding:14px 16px; font-size:13px; line-height:1.6; color:#55603f; }
    .acciones { max-width:720px; margin:18px auto 0; display:flex; gap:10px; justify-content:center; }
    .btn { border:none; border-radius:9px; padding:12px 22px; font-size:15px; font-weight:bold; cursor:pointer; text-decoration:none; display:inline-block; }
    .btn-p { background:var(--verde); color:#fff; }
    .btn-s { background:#fff; color:var(--verde); border:1px solid var(--verde); }
    @media print {
        body { background:#fff; padding:0; }
        .hoja { box-shadow:none; border-radius:0; max-width:none; }
        .acciones { display:none; }
    }
</style>
</head>
<body>
<div class="hoja">
    <div class="cab">
        <div>
            <h1>BioTour</h1>
            <div class="sub">Comprobante de reserva · Turismo del Biobío</div>
        </div>
        <div class="cod">
            Código de reserva
            <strong><?= esc($reserva['codigo']) ?></strong>
        </div>
    </div>
    <div class="cuerpo">
        <span class="estado"><?= esc($reserva['estado_nombre']) ?></span>
        <h2><?= esc($reserva['alojamiento']) ?></h2>
        <p class="lugar"><?= esc($reserva['comuna']) ?> · Anfitrión: <?= esc($reserva['anfitrion']) ?></p>

        <table>
            <tr><td class="k">Viajero</td><td class="v"><?= esc($viajero) ?></td></tr>
            <?php $esNoche = strtolower((string) ($reserva['unidad_precio'] ?? 'noche')) === 'noche'; ?>
            <tr><td class="k"><?= $esNoche ? 'Entrada' : 'Inicio' ?></td><td class="v"><?= date('d/m/Y', strtotime($reserva['fecha_inicio'])) ?></td></tr>
            <tr><td class="k"><?= $esNoche ? 'Salida' : 'Término' ?></td><td class="v"><?= date('d/m/Y', strtotime($reserva['fecha_fin'])) ?></td></tr>
            <tr><td class="k"><?= $esNoche ? 'Noches' : 'Días' ?></td><td class="v"><?= $noches ?></td></tr>
            <tr><td class="k">Personas</td><td class="v"><?= (int) $reserva['personas'] ?></td></tr>
            <?php if (! empty($reserva['codigo_confirmacion'])): ?>
            <tr><td class="k">Palabra clave de confirmación</td><td class="v"><?= esc($reserva['codigo_confirmacion']) ?></td></tr>
            <?php endif; ?>
            <tr class="total"><td class="k">Total estimado</td><td class="v"><?= clp((int) $reserva['monto_total']) ?> CLP</td></tr>
        </table>

        <div class="nota">
            BioTour no cobra comisión. El pago y los últimos detalles se coordinan directamente con el anfitrión
            a través de los mensajes de la plataforma. Presenta este comprobante y tu palabra clave al llegar.
        </div>
    </div>
</div>

<div class="acciones">
    <button class="btn btn-p" data-print>Imprimir / Guardar PDF</button>
    <a class="btn btn-s" href="<?= site_url('cuenta/reservas') ?>">Volver a mis reservas</a>
</div>
</body>
</html>
