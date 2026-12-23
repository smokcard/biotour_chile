<?= $this->extend('layouts/panel') ?>

<?= $this->section('contenido') ?>

<?php
$avatarUrl = avatar_url($perfil['avatar_ruta'] ?? null);
?>

<div class="bt-glass p-4 p-md-5 mb-4">
  <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(77,109,72,0.15); color: var(--bt-verde);"><?= tt('Mi cuenta') ?></span>
  <h1 class="display-6 fw-bold mb-1"><?= tt('Mi perfil') ?></h1>
  <p class="text-muted mb-0"><?= tt('Actualiza tus datos personales y tu foto. Así los anfitriones te reconocen en tus reservas.') ?></p>
</div>

<form method="post" action="<?= site_url('cuenta/perfil') ?>" enctype="multipart/form-data" class="bt-glass p-4 p-md-5">
  <?= csrf_field() ?>

  <div class="row g-4">
    <!-- Avatar -->
    <div class="col-12 col-lg-4 text-center">
      <div class="mb-3">
        <?php if ($avatarUrl): ?>
          <img src="<?= esc($avatarUrl, 'attr') ?>" alt="<?= esc(tt('Tu foto'), 'attr') ?>" class="rounded-circle" style="width:140px;height:140px;object-fit:cover;border:4px solid var(--bt-verde);" data-img-fallback="hide">
        <?php else: ?>
          <span class="rounded-circle d-inline-flex align-items-center justify-content-center" style="width:140px;height:140px;background:#e9ecef;color:var(--bt-verde);"><i data-lucide="user-round" style="width:56px;height:56px"></i></span>
        <?php endif; ?>
      </div>
      <label class="form-label fw-bold small d-block"><?= tt('Cambiar foto') ?></label>
      <input type="file" name="foto" accept="image/*" class="form-control form-control-sm">
      <small class="text-muted d-block mt-1"><?= tt('JPG, PNG o WebP · máx 3 MB.') ?></small>
    </div>

    <!-- Datos -->
    <div class="col-12 col-lg-8">
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label fw-bold small"><?= tt('Nombre') ?> *</label>
          <input type="text" name="nombre" class="form-control" required maxlength="100" value="<?= esc(old('nombre', $usuario['nombre'] ?? '')) ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-bold small"><?= tt('Apellidos') ?></label>
          <input type="text" name="apellidos" class="form-control" maxlength="100" value="<?= esc(old('apellidos', $usuario['apellidos'] ?? '')) ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label fw-bold small"><?= tt('Correo') ?></label>
          <input type="email" class="form-control" value="<?= esc($usuario['email'] ?? '') ?>" disabled>
          <small class="text-muted"><?= tt('El correo no se puede cambiar.') ?></small>
        </div>
        <div class="col-md-6">
          <label class="form-label fw-bold small"><?= tt('Teléfono') ?></label>
          <input type="text" name="telefono" class="form-control" maxlength="20" value="<?= esc(old('telefono', $usuario['telefono'] ?? '')) ?>" placeholder="+56 9 ...">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-bold small"><?= tt('País') ?></label>
          <?php $paisSel = old('pais', $perfil['pais'] ?? ''); ?>
          <select name="pais" class="form-select">
            <option value=""><?= tt('Sin especificar') ?></option>
            <?php foreach (($paises ?? []) as $p): ?>
              <option value="<?= esc($p, 'attr') ?>" <?= $paisSel === $p ? 'selected' : '' ?>><?= esc($p) ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label fw-bold small"><?= tt('Ciudad') ?></label>
          <input type="text" name="ciudad" class="form-control" maxlength="80" value="<?= esc(old('ciudad', $perfil['ciudad'] ?? '')) ?>">
        </div>
        <div class="col-md-4">
          <label class="form-label fw-bold small"><?= tt('Fecha de nacimiento') ?></label>
          <input type="date" name="fecha_nacimiento" class="form-control" value="<?= esc(old('fecha_nacimiento', $perfil['fecha_nacimiento'] ?? '')) ?>">
        </div>
        <div class="col-12">
          <div class="form-check">
            <input type="checkbox" class="form-check-input" id="novedades" name="novedades" value="1" <?= ! empty($perfil['recibir_novedades']) ? 'checked' : '' ?>>
            <label class="form-check-label" for="novedades"><?= tt('Quiero recibir novedades y ofertas de BioTour por correo.') ?></label>
          </div>
        </div>
      </div>

      <div class="text-end mt-4 pt-3 border-top">
        <a href="<?= site_url('cuenta/reservas') ?>" class="btn btn-outline-secondary"><?= tt('Volver') ?></a>
        <button type="submit" class="btn btn-bt-primary px-4"><?= tt('Guardar cambios') ?></button>
      </div>
    </div>
  </div>
</form>

<!-- Cambio de contraseña -->
<form method="post" action="<?= site_url('cuenta/password') ?>" class="bt-glass p-4 p-md-5 mt-4" autocomplete="off">
  <?= csrf_field() ?>
  <h2 class="h5 fw-bold mb-1"><?= tt('Cambiar contraseña') ?></h2>
  <p class="text-muted small mb-4"><?= tt('Para cambiarla necesitas tu contraseña actual. La nueva debe tener al menos 8 caracteres.') ?></p>
  <div class="row g-3">
    <div class="col-md-4">
      <label class="form-label fw-bold small"><?= tt('Contraseña actual') ?></label>
      <input type="password" name="password_actual" class="form-control" required autocomplete="current-password">
    </div>
    <div class="col-md-4">
      <label class="form-label fw-bold small"><?= tt('Nueva contraseña') ?></label>
      <input type="password" name="password_nueva" class="form-control" required minlength="8" autocomplete="new-password">
    </div>
    <div class="col-md-4">
      <label class="form-label fw-bold small"><?= tt('Repetir nueva') ?></label>
      <input type="password" name="password_repetir" class="form-control" required minlength="8" autocomplete="new-password">
    </div>
  </div>
  <div class="text-end mt-4 pt-3 border-top">
    <button type="submit" class="btn btn-bt-primary px-4"><?= tt('Actualizar contraseña') ?></button>
  </div>
</form>

<section class="bt-glass p-4 p-md-5 mt-4">
  <h2 class="h5 fw-bold mb-1"><?= tt('Invita y gana') ?></h2>
  <p class="text-muted small mb-4"><?= tt('Comparte tu enlace. Cuando alguien crea su cuenta desde él, queda registrado como tu referido.') ?></p>
  <div class="row g-3 align-items-end">
    <div class="col-md-8">
      <label class="form-label small fw-bold"><?= tt('Tu enlace de referido') ?></label>
      <div class="input-group">
        <input type="text" id="enlaceRef" class="form-control" value="<?= esc($enlaceRef, 'attr') ?>" readonly>
        <button type="button" class="btn btn-bt-primary fw-bold" data-copy="enlaceRef" data-copy-label="<?= esc(tt('Copiar'), 'attr') ?>"><?= tt('Copiar') ?></button>
      </div>
      <small class="text-muted"><?= tt('Tu código:') ?> <strong><?= esc($codigoRef) ?></strong></small>
    </div>
    <div class="col-md-4">
      <div class="text-center p-3 rounded-4" style="background:rgba(0,0,0,.03)">
        <div class="display-6 fw-bold" style="color:var(--bt-verde)"><?= (int) $totalReferidos ?></div>
        <div class="small text-muted"><?= (int) $totalReferidos === 1 ? tt('referido') : tt('referidos') ?></div>
      </div>
    </div>
  </div>
</section>

<?= $this->endSection() ?>
