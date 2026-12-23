<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>

<div class="admin__panel">
    <table class="tabla-admin">
        <thead><tr><th>Asunto</th><th>Viajero</th><th>Pyme</th><th>Oferta</th><th>Último mensaje</th><th>Mensajes</th><th>Actualizada</th><th></th></tr></thead>
        <tbody>
        <?php if ($items === []): ?>
            <tr><td colspan="8" class="text-muted text-center py-3">No hay conversaciones.</td></tr>
        <?php endif; ?>
        <?php foreach ($items as $c): ?>
            <tr>
                <td data-etq="Asunto"><?= esc($c['asunto'] ?: '—') ?></td>
                <td data-etq="Viajero"><?= esc($c['viajero_nombre'] ?? '—') ?></td>
                <td data-etq="Pyme"><?= esc($c['pyme_nombre'] ?? '—') ?></td>
                <td data-etq="Oferta"><?= esc($c['oferta_nombre'] ?? '—') ?></td>
                <td data-etq="Último mensaje"><?= esc(recorta((string) ($c['ultimo'] ?? ''), 60)) ?></td>
                <td data-etq="Mensajes"><?= (int) $c['total'] ?></td>
                <td data-etq="Actualizada"><?= ! empty($c['actualizada_en']) ? esc(date('d/m/Y H:i', strtotime((string) $c['actualizada_en']))) : '—' ?></td>
                <td data-etq="Acciones" class="text-end"><a href="<?= site_url('admin/mensajes/' . (int) $c['id']) ?>" class="btn btn-sm btn-outline-secondary">Ver</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<p class="text-muted mt-2" style="font-size:.9em">Vista de solo lectura de la mensajería entre viajeros y pymes.</p>
<?= $this->endSection() ?>
