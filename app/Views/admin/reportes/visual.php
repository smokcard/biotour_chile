<?php
/**
 * Reporte visual imprimible de estadisticas (standalone, no usa el layout del panel).
 * Pensado para "Imprimir > Guardar como PDF" con la identidad de BioTour.
 * No incluye datos personales de viajeros (solo agregados y por emprendimiento).
 */
$mesCorto = static function (string $ym): string {
    $meses = [1 => 'ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sep', 'oct', 'nov', 'dic'];
    [$y, $m] = array_map('intval', explode('-', $ym));
    return ($meses[$m] ?? $m) . ' ' . substr((string) $y, 2);
};
$maxVenta = 0;
foreach ($ventasMes as $v) {
    $maxVenta = max($maxVenta, (int) $v['n']);
}
$maxVenta = max(1, $maxVenta);
$maxTop = 1;
foreach ($topPymes as $p) {
    $maxTop = max($maxTop, (int) $p['n']);
}
?>
<!DOCTYPE html>
<html lang="es-CL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BioTour · Reporte de estadísticas</title>
    <link rel="icon" href="<?= base_url('assets/img/favicon.svg') ?>" type="image/svg+xml">
    <style>
        :root {
            --verde: #4d6d48; --verde-osc: #2f4a2b; --crema: #f6f4e4;
            --tinta: #243a22; --cielo: #3d7e92; --naranja: #ed832b;
            --borde: #e2e6da; --gris: #6b7a6a;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; background: #eef0ea; color: var(--tinta);
            font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
            -webkit-print-color-adjust: exact; print-color-adjust: exact;
        }
        .hoja { max-width: 900px; margin: 0 auto; background: #fff; }
        .barra {
            background: var(--verde); color: #fff; padding: 26px 34px;
            display: flex; align-items: center; justify-content: space-between; gap: 20px;
        }
        .barra img { height: 40px; }
        .barra h1 { font-size: 1.2rem; margin: 0; font-weight: 600; }
        .barra .meta { text-align: right; font-size: .8rem; opacity: .9; }
        .cuerpo { padding: 28px 34px 40px; }
        h2 { font-size: 1rem; color: var(--verde-osc); margin: 30px 0 12px; border-bottom: 2px solid var(--crema); padding-bottom: 6px; }
        .kpis { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; }
        .kpi { background: var(--crema); border: 1px solid var(--borde); border-radius: 12px; padding: 16px; }
        .kpi .v { font-size: 1.35rem; font-weight: 700; color: var(--verde); line-height: 1.1; }
        .kpi .e { font-size: .72rem; color: var(--gris); margin-top: 4px; text-transform: uppercase; letter-spacing: .03em; }
        table { width: 100%; border-collapse: collapse; font-size: .85rem; }
        th, td { padding: 8px 10px; text-align: left; border-bottom: 1px solid var(--borde); }
        th { background: var(--verde); color: #fff; font-weight: 600; }
        th.num, td.num { text-align: right; }
        tbody tr:nth-child(even) { background: #f7f8f3; }
        .barrita { height: 9px; border-radius: 5px; background: var(--verde); min-width: 2px; }
        .barrita--cielo { background: var(--cielo); }
        .celda-barra { width: 42%; }
        .pie { text-align: center; color: var(--gris); font-size: .72rem; padding: 18px; border-top: 1px solid var(--borde); }
        .imprimir {
            position: fixed; top: 16px; right: 16px; z-index: 10;
            background: var(--verde); color: #fff; border: 0; border-radius: 10px;
            padding: 10px 18px; font-size: .9rem; font-weight: 600; cursor: pointer;
            box-shadow: 0 4px 14px rgba(0,0,0,.18);
        }
        .vacio { color: var(--gris); font-style: italic; }
        @media print {
            body { background: #fff; }
            .imprimir { display: none; }
            .hoja { max-width: none; }
            h2 { break-after: avoid; }
            tr, .kpi { break-inside: avoid; }
            @page { margin: 12mm; }
        }
    </style>
</head>
<body>
    <button class="imprimir" data-print type="button">Imprimir / Guardar PDF</button>

    <div class="hoja">
        <div class="barra">
            <img src="<?= base_url('assets/img/logo-biotour-blanco.svg') ?>" alt="BioTour">
            <div class="meta">
                <div style="font-size:.95rem;font-weight:600">Reporte de estadísticas</div>
                <div>Generado el <?= date('d/m/Y H:i') ?></div>
            </div>
        </div>

        <div class="cuerpo">
            <h2>Resumen general</h2>
            <div class="kpis">
                <div class="kpi"><div class="v"><?= (int) $kpis['ventas_n'] ?></div><div class="e">Reservas concretadas</div></div>
                <div class="kpi"><div class="v"><?= (float) $kpis['conversion'] ?>%</div><div class="e">Conversión</div></div>
                <div class="kpi"><div class="v"><?= clp((int) $kpis['planes_monto']) ?></div><div class="e">Venta de planes</div></div>
                <div class="kpi"><div class="v"><?= (int) $kpis['pymes_activas'] ?></div><div class="e">Pymes activas</div></div>
                <div class="kpi"><div class="v"><?= (int) $kpis['reservas_tot'] ?></div><div class="e">Reservas totales</div></div>
            </div>

            <h2>Reservas por mes</h2>
            <table>
                <thead><tr><th>Mes</th><th class="num">Reservas</th><th class="celda-barra"></th></tr></thead>
                <tbody>
                <?php foreach ($ventasMes as $ym => $v): $w = round(100 * (int) $v['n'] / $maxVenta, 1); ?>
                    <tr>
                        <td><?= esc($mesCorto($ym)) ?></td>
                        <td class="num"><?= (int) $v['n'] ?></td>
                        <td class="celda-barra"><div class="barrita" style="width:<?= $w ?>%"></div></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($ventasMes)): ?><tr><td colspan="3" class="vacio">Sin reservas registradas todavía.</td></tr><?php endif; ?>
                </tbody>
            </table>

            <h2>Emprendimientos con más reservas</h2>
            <table>
                <thead><tr><th>Emprendimiento</th><th class="num">Reservas</th><th class="celda-barra"></th></tr></thead>
                <tbody>
                <?php foreach ($topPymes as $p): $w = round(100 * (int) $p['n'] / $maxTop, 1); ?>
                    <tr>
                        <td><?= esc($p['nombre']) ?></td>
                        <td class="num"><?= (int) $p['n'] ?></td>
                        <td class="celda-barra"><div class="barrita barrita--cielo" style="width:<?= $w ?>%"></div></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($topPymes)): ?><tr><td colspan="3" class="vacio">Sin datos.</td></tr><?php endif; ?>
                </tbody>
            </table>

            <h2>Ingresos por tipo de plan</h2>
            <table>
                <thead><tr><th>Plan</th><th class="num">Monto</th></tr></thead>
                <tbody>
                <?php foreach ($ventasPlanPlan as $nombre => $monto): ?>
                    <tr><td><?= esc($nombre) ?></td><td class="num"><?= clp((int) $monto) ?></td></tr>
                <?php endforeach; ?>
                <?php if (empty($ventasPlanPlan)): ?><tr><td colspan="2" class="vacio">Sin suscripciones pagadas.</td></tr><?php endif; ?>
                </tbody>
            </table>

            <h2>Resumen por emprendimiento</h2>
            <table>
                <thead><tr><th>Emprendimiento</th><th>Plan</th><th class="num">Reservas concretadas</th></tr></thead>
                <tbody>
                <?php foreach ($resumenPymes as $r): ?>
                    <tr>
                        <td><?= esc($r['nombre']) ?></td>
                        <td><?= esc($r['plan']) ?></td>
                        <td class="num"><?= (int) $r['n'] ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($resumenPymes)): ?><tr><td colspan="3" class="vacio">Sin datos de reservas todavía.</td></tr><?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="pie">BioTour · Turismo de la Región del Biobío — Documento generado automáticamente desde el panel de gestión.</div>
    </div>
</body>
</html>
