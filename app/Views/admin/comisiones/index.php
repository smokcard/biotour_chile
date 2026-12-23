<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<div class="d-flex justify-content-between flex-wrap gap-2 align-items-center mb-3">
    <?php $nPorCobrar = 0; foreach ($items as $__c) { if (($__c['estado'] ?? '') === 'por_cobrar') { $nPorCobrar++; } } ?>
    <div class="kpi"><div class="kpi__valor" style="font-size:1.6rem"><?= $nPorCobrar ?></div><div class="kpi__etq">Comisiones por cobrar (filtro actual)</div></div>
    <a class="btn btn-outline-biotour" href="<?= site_url('admin/comisiones/csv') ?>"><i data-lucide="download" style="width:16px"></i> Exportar CSV</a>
</div>

<form method="get" class="admin__panel d-flex flex-wrap gap-2 align-items-end mb-3">
    <div><label class="form-label small" for="pyme">Pyme</label>
        <select class="form-select form-select-sm" id="pyme" name="pyme">
            <option value="">Todas</option>
            <?php foreach ($pymes as $p): ?><option value="<?= $p['id'] ?>" <?= (string) ($filtros['pyme'] ?? '') === (string) $p['id'] ? 'selected' : '' ?>><?= esc($p['nombre_fantasia']) ?></option><?php endforeach; ?>
        </select>
    </div>
    <div><label class="form-label small" for="desde">Desde</label><input type="date" class="form-control form-control-sm" id="desde" name="desde" value="<?= esc($filtros['desde'] ?? '', 'attr') ?>"></div>
    <div><label class="form-label small" for="hasta">Hasta</label><input type="date" class="form-control form-control-sm" id="hasta" name="hasta" value="<?= esc($filtros['hasta'] ?? '', 'attr') ?>"></div>
    <button class="btn btn-sm btn-biotour">Filtrar</button>
</form>

<div class="admin__panel">
    <table class="tabla-admin">
        <thead><tr><th>Reserva</th><th>Oferta</th><th>Pyme</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($items as $c): ?>
            <tr>
                <td data-etq="Reserva"><?= esc($c['reserva_codigo']) ?></td>
                <td data-etq="Oferta"><?= esc($c['oferta']) ?></td>
                <td data-etq="Pyme"><?= esc($c['pyme']) ?></td>
                <td data-etq="Estado"><span class="estado estado--<?= $c['estado'] === 'cobrada' ? 'ok' : 'pend' ?>"><?= esc($c['estado_nombre']) ?></span></td>
                <td data-etq="Accion">
                    <?php if ($c['estado'] === 'por_cobrar'): ?>
                    <form method="post" action="<?= site_url('admin/comisiones/' . $c['id'] . '/cobrar') ?>" data-confirmar="¿Marcar como cobrada?"><?= csrf_field() ?><button class="btn btn-sm btn-biotour">Cobrada</button></form>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?><tr><td colspan="5" class="text-muted">Aun no hay comisiones registradas. Se generan al confirmarse una reserva.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
