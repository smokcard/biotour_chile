<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<p class="text-muted"><?= count($usuarios) ?> usuario(s). Nunca se borran; solo se activan o desactivan.</p>

<details class="admin__panel mb-3" open>
    <summary class="fw-bold btn btn-biotour mb-2" style="cursor:pointer;list-style:none;display:inline-block">+ Crear usuario</summary>
    <p class="text-muted small mt-2 mb-3">Para viajeros o administradoras. Las pymes se crean en <a href="<?= site_url('admin/pymes') ?>">Pymes</a>. Se genera una clave temporal que se muestra una sola vez.</p>
    <form method="post" action="<?= site_url('admin/usuarios/crear') ?>" class="row g-2 align-items-end">
        <?= csrf_field() ?>
        <div class="col-12 col-md-4">
            <label class="form-label" for="nuevo_nombre">Nombre</label>
            <input class="form-control form-control-sm" id="nuevo_nombre" name="nombre" value="<?= esc(old('nombre'), 'attr') ?>" required>
        </div>
        <div class="col-12 col-md-3">
            <label class="form-label" for="nuevo_email">Correo</label>
            <input class="form-control form-control-sm" id="nuevo_email" type="email" name="email" value="<?= esc(old('email'), 'attr') ?>" required>
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label" for="nuevo_telefono">Teléfono</label>
            <input class="form-control form-control-sm" id="nuevo_telefono" name="telefono" value="<?= esc(old('telefono'), 'attr') ?>" placeholder="+56 9 ...">
        </div>
        <div class="col-6 col-md-2">
            <label class="form-label" for="nuevo_rol">Rol</label>
            <select class="form-select form-select-sm" id="nuevo_rol" name="rol">
                <option value="viajero">Viajero</option>
                <option value="administradora">Administradora</option>
            </select>
        </div>
        <div class="col-12 col-md-1">
            <button class="btn btn-sm btn-biotour w-100" type="submit">Crear</button>
        </div>
    </form>
</details>

<div class="admin__panel">
    <input class="form-control form-control-sm mb-3" data-filtra="tabla-usuarios" placeholder="Buscar usuario por nombre o correo...">
    <table class="tabla-admin" id="tabla-usuarios">
        <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th>Calificación / Sanción</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($usuarios as $u): ?>
            <tr>
                <td data-etq="Nombre"><?= esc(trim($u['nombre'] . ' ' . ($u['apellidos'] ?? ''))) ?></td>
                <td data-etq="Correo"><?= esc($u['email']) ?></td>
                <td data-etq="Rol">
                    <form method="post" action="<?= site_url('admin/usuarios/' . $u['id'] . '/rol') ?>" class="d-inline">
                        <?= csrf_field() ?>
                        <select class="form-select form-select-sm w-auto d-inline" name="rol" data-autosubmit>
                            <?php foreach ($roles as $r): ?><option value="<?= esc($r['codigo'], 'attr') ?>" <?= $u['rol'] === $r['codigo'] ? 'selected' : '' ?>><?= esc($r['nombre']) ?></option><?php endforeach; ?>
                        </select>
                    </form>
                </td>
                <td data-etq="Estado">
                    <span class="estado estado--<?= $u['estado'] === 'activo' ? 'ok' : 'off' ?>"><?= esc($u['estado']) ?></span>
                    <?php if (($u['sancion'] ?? 'ninguna') !== 'ninguna'): ?>
                        <span class="estado estado--pend d-block mt-1" title="<?= esc($u['sancion_motivo'] ?? '', 'attr') ?>"><?= esc($u['sancion']) ?><?= ! empty($u['sancion_hasta']) ? ' · hasta ' . esc($u['sancion_hasta']) : '' ?></span>
                    <?php endif; ?>
                </td>
                <td data-etq="Calificación / Sanción">
                    <form method="post" action="<?= site_url('admin/usuarios/' . $u['id'] . '/sancion') ?>" class="d-grid gap-1" style="min-width:12rem">
                        <?= csrf_field() ?>
                        <div class="d-flex gap-1 align-items-center">
                            <input class="form-control form-control-sm" style="width:4.6rem" type="number" name="calificacion" min="0" max="5" step="0.5" value="<?= esc($u['calificacion'] ?? '', 'attr') ?>" placeholder="0-5" title="Calificación (0-5)">
                            <select class="form-select form-select-sm" name="sancion">
                                <?php foreach (['ninguna' => 'Sin sanción', 'amonestada' => 'Amonestada', 'suspendida' => 'Suspendida', 'restringida' => 'Restringida'] as $k => $v): ?>
                                    <option value="<?= $k ?>" <?= ($u['sancion'] ?? 'ninguna') === $k ? 'selected' : '' ?>><?= $v ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <input class="form-control form-control-sm" name="sancion_motivo" value="<?= esc($u['sancion_motivo'] ?? '', 'attr') ?>" placeholder="Motivo (opcional)">
                        <div class="d-flex gap-1">
                            <input class="form-control form-control-sm" type="date" name="sancion_hasta" value="<?= esc($u['sancion_hasta'] ?? '', 'attr') ?>" title="Hasta (fecha de revisión)">
                            <button class="btn btn-sm btn-biotour" type="submit">Guardar</button>
                        </div>
                    </form>
                </td>
                <td data-etq="Acciones">
                    <form method="post" action="<?= site_url('admin/usuarios/' . $u['id'] . '/estado') ?>" data-confirmar="<?= $u['estado'] === 'activo' ? '¿Desactivar' : '¿Activar' ?> la cuenta de <?= esc($u['email'], 'attr') ?>?" data-confirmar-titulo="<?= $u['estado'] === 'activo' ? 'Desactivar cuenta' : 'Activar cuenta' ?>">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-secondary"><?= $u['estado'] === 'activo' ? 'Desactivar' : 'Activar' ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
