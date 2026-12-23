<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0"><?= count($filas) ?> prestador(es) sin inicio de actividades</p>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-biotour" href="<?= site_url('admin/pymes') ?>"><i data-lucide="arrow-left" style="width:16px"></i> Pymes</a>
        <?php if ($filas): ?>
            <a class="btn btn-biotour" href="<?= site_url('admin/pymes/sii?csv=1') ?>"><i data-lucide="download" style="width:16px"></i> Exportar CSV (F1966)</a>
        <?php endif; ?>
    </div>
</div>

<div class="admin__panel mb-3">
    <p class="small text-muted mb-0">
        Listado base para la <strong>Declaracion Jurada F1966</strong> (Ley 21.713 / Resolucion SII N° 115):
        prestadores registrados en BioTour que declararon <strong>no tener inicio de actividades</strong>.
        Revisa y usa el CSV para informar al SII dentro del plazo que fije el Servicio.
    </p>
</div>

<div class="admin__panel">
    <?php if (! $filas): ?>
        <p class="text-muted mb-0">No hay prestadores sin inicio de actividades. 👍</p>
    <?php else: ?>
    <table class="tabla-admin">
        <thead><tr><th>Pyme</th><th>Tipo</th><th>RUT</th><th>Contacto</th><th>Registrado</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($filas as $f): ?>
            <tr>
                <td><?= esc($f['nombre_fantasia']) ?><?= $f['razon_social'] ? '<br><small class="text-muted">' . esc($f['razon_social']) . '</small>' : '' ?></td>
                <td><span class="badge bg-warning text-dark"><?= esc($f['tipo_contribuyente'] ?: 'no_formalizado') ?></span></td>
                <td><?= esc($f['rut'] ?: '—') ?></td>
                <td><small><?= esc($f['email'] ?: '—') ?><?= $f['telefono'] ? '<br>' . esc($f['telefono']) : '' ?></small></td>
                <td><small><?= esc($f['creado_en']) ?></small></td>
                <td><a class="btn btn-sm btn-outline-biotour" href="<?= site_url('admin/pymes/' . $f['id'] . '/editar') ?>">Ver</a></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>
