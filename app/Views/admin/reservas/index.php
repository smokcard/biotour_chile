<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<?php
// Mapea el codigo de estado a la clase del badge.
$badge = static function (string $cod): string {
    return match ($cod) {
        'completada', 'reservada' => 'ok',
        'cancelada', 'expirada'   => 'no',
        default                   => 'pend',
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
            <a href="<?= site_url('admin/reservas') ?>" class="btn btn-sm btn-outline-secondary">Limpiar</a>
        <?php endif; ?>
        <div class="text-muted ms-auto" style="font-size:.9em"><?= (int) $total ?> reserva(s)</div>
    </form>
</div>

<div class="admin__panel">
    <table class="tabla-admin">
        <thead><tr><th>Código</th><th>Oferta</th><th>Pyme</th><th>Viajero</th><th>Fechas</th><th>Personas</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        <?php if ($items === []): ?>
            <tr><td colspan="8" class="text-muted text-center py-3">No hay reservas para este filtro.</td></tr>
        <?php endif; ?>
        <?php foreach ($items as $r): ?>
            <tr>
                <td data-etq="Código"><code><?= esc($r['codigo']) ?></code></td>
                <td data-etq="Oferta"><?= esc($r['oferta'] ?? '—') ?></td>
                <td data-etq="Pyme"><?= esc($r['pyme'] ?? '—') ?></td>
                <td data-etq="Viajero"><?= esc($r['viajero'] ?? '—') ?></td>
                <td data-etq="Fechas"><?= esc(date('d/m/Y', strtotime((string) $r['fecha_inicio']))) ?> → <?= esc(date('d/m/Y', strtotime((string) $r['fecha_fin']))) ?></td>
                <td data-etq="Personas"><?= (int) $r['personas'] ?></td>
                <td data-etq="Estado"><span class="estado estado--<?= $badge($r['estado_cod'] ?? '') ?>"><?= esc($r['estado'] ?? '—') ?></span></td>
                <td data-etq="Acciones" class="text-end"><a href="<?= site_url('admin/reservas/' . (int) $r['id']) ?>" class="btn btn-sm btn-outline-secondary">Ver</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>

    <?php if ($paginas > 1): ?>
        <nav class="d-flex justify-content-center gap-2 mt-3" aria-label="Paginación">
            <?php for ($i = 1; $i <= $paginas; $i++): ?>
                <a class="btn btn-sm <?= $i === $pagina ? 'btn-biotour' : 'btn-outline-secondary' ?>"
                   href="<?= site_url('admin/reservas') . '?' . http_build_query(array_filter(['estado' => $filtro, 'pagina' => $i])) ?>"><?= $i ?></a>
            <?php endfor; ?>
        </nav>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
