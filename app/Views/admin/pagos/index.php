<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<?php
$badge = static function (string $cod): string {
    return match ($cod) {
        'validado'  => 'ok',
        'rechazado' => 'no',
        default     => 'pend',
    };
};
?>

<div class="admin__panel" style="margin-bottom:16px">
    <form method="get" class="d-flex flex-wrap align-items-end gap-2">
        <div>
            <label class="form-label mb-1" style="font-size:.85em">Estado</label>
            <select name="estado" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Todos</option>
                <?php foreach ($estados as $e): ?>
                    <option value="<?= esc($e['codigo'], 'attr') ?>" <?= $filtro === $e['codigo'] ? 'selected' : '' ?>><?= esc($e['nombre']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php if ($filtro !== ''): ?>
            <a href="<?= site_url('admin/pagos') ?>" class="btn btn-sm btn-outline-secondary">Limpiar</a>
        <?php endif; ?>
        <div class="text-muted ms-auto" style="font-size:.9em"><?= (int) $total ?> pago(s)</div>
    </form>
</div>

<div class="admin__panel">
    <table class="tabla-admin">
        <thead><tr><th>Reserva</th><th>Oferta</th><th>Viajero</th><th>Comprobante</th><th>Subido</th><th>Validado</th><th>Estado</th></tr></thead>
        <tbody>
        <?php if ($items === []): ?>
            <tr><td colspan="7" class="text-muted text-center py-3">No hay pagos para este filtro.</td></tr>
        <?php endif; ?>
        <?php foreach ($items as $p): ?>
            <tr>
                <td data-etq="Reserva"><code><?= esc($p['reserva'] ?? '—') ?></code></td>
                <td data-etq="Oferta"><?= esc($p['oferta'] ?? '—') ?></td>
                <td data-etq="Viajero"><?= esc($p['viajero'] ?? '—') ?></td>
                <td data-etq="Comprobante">
                    <?php if ((int) $p['tiene_comprobante'] === 1): ?>
                        <span class="estado estado--ok"><i data-lucide="paperclip" style="width:13px"></i> Sí</span>
                    <?php else: ?>
                        <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>
                <td data-etq="Subido"><?= ! empty($p['subido_en']) ? esc(date('d/m/Y H:i', strtotime((string) $p['subido_en']))) : '—' ?></td>
                <td data-etq="Validado"><?= ! empty($p['validado_en']) ? esc(date('d/m/Y H:i', strtotime((string) $p['validado_en']))) : '—' ?></td>
                <td data-etq="Estado"><span class="estado estado--<?= $badge($p['estado_cod'] ?? '') ?>"><?= esc($p['estado'] ?? '—') ?></span></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?php if ($paginas > 1): ?>
        <nav class="d-flex justify-content-center gap-2 mt-3" aria-label="Paginación">
            <?php for ($i = 1; $i <= $paginas; $i++): ?>
                <a class="btn btn-sm <?= $i === $pagina ? 'btn-biotour' : 'btn-outline-secondary' ?>"
                   href="<?= site_url('admin/pagos') . '?' . http_build_query(array_filter(['estado' => $filtro, 'pagina' => $i])) ?>"><?= $i ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</div>

<p class="text-muted mt-2" style="font-size:.9em">Vista de solo lectura. Los comprobantes son privados y se validan desde el módulo de reservas.</p>
<?= $this->endSection() ?>
