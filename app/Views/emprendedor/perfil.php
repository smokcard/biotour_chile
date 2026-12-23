<?= $this->extend('layouts/panel') ?>

<?= $this->section('contenido') ?>

<link rel="stylesheet" href="<?= base_url('assets/vendor/leaflet/leaflet.css') ?>">

<div class="bt-glass p-4 p-md-5 mb-4">
  <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(77,109,72,0.15); color: var(--bt-verde);">Mi cuenta</span>
  <h1 class="display-6 fw-bold mb-1">Mi cuenta</h1>
  <p class="text-muted mb-0">Edita los datos de tu negocio y cambia tu contraseña.</p>
</div>

<!-- Datos editables de la pyme -->
<form method="post" action="<?= site_url('emprendedor/perfil') ?>" enctype="multipart/form-data" class="bt-glass p-4 p-md-5 mb-4">
  <?= csrf_field() ?>
  <h2 class="h5 fw-bold mb-4">Datos del negocio</h2>

  <div class="row g-3">
    <div class="col-md-6">
      <label class="form-label fw-bold small">Nombre de fantasía</label>
      <input type="text" class="form-control" value="<?= esc($pyme['nombre_fantasia'] ?? '') ?>" disabled>
      <small class="text-muted">Para cambiar el nombre, escríbele al equipo de BioTour.</small>
    </div>
    <div class="col-md-6">
      <label class="form-label fw-bold small">Correo de acceso</label>
      <input type="email" class="form-control" value="<?= esc($usuario['email'] ?? '') ?>" disabled>
    </div>
    <div class="col-md-6">
      <label class="form-label fw-bold small">Teléfono de contacto *</label>
      <input type="text" name="telefono_contacto" class="form-control" maxlength="20" required value="<?= esc(old('telefono_contacto', $pyme['telefono_contacto'] ?? '')) ?>" placeholder="+56 9 ...">
    </div>
    <div class="col-md-6">
      <label class="form-label fw-bold small">Comuna *</label>
      <select name="comuna_id" class="form-select" required>
        <option value="">Elige…</option>
        <?php foreach (($comunas ?? []) as $c): ?>
          <option value="<?= (int) $c['id'] ?>" <?= (int) old('comuna_id', $pyme['comuna_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-8">
      <label class="form-label fw-bold small">Dirección *</label>
      <input type="text" name="direccion" class="form-control" maxlength="200" required value="<?= esc(old('direccion', $pyme['direccion'] ?? '')) ?>">
    </div>
    <div class="col-md-4">
      <label class="form-label fw-bold small">Sitio web</label>
      <input type="url" name="web" class="form-control" maxlength="255" value="<?= esc(old('web', $pyme['web'] ?? '')) ?>" placeholder="https://...">
    </div>
    <div class="col-12">
      <label class="form-label fw-bold small">Descripción *</label>
      <textarea name="descripcion" class="form-control" rows="4" required minlength="10"><?= esc(old('descripcion', $pyme['descripcion'] ?? '')) ?></textarea>
    </div>

    <!-- Logo -->
    <div class="col-md-6">
      <label class="form-label fw-bold small">Logo</label>
      <?php if (! empty($pyme['logo_ruta'])): ?>
        <div class="mb-2"><img src="<?= esc(avatar_url($pyme['logo_ruta']), 'attr') ?>" alt="Logo actual" class="rounded-3" style="max-height:60px" data-img-fallback="hide"></div>
      <?php endif; ?>
      <input type="file" name="logo" accept="image/*" class="form-control form-control-sm">
      <small class="text-muted d-block mt-1">JPG, PNG o WebP · máx 3 MB.</small>
    </div>

    <!-- Mapa: la pyme fija su punto -->
    <div class="col-12">
      <label class="form-label fw-bold small">Ubicación en el mapa</label>
      <p class="text-muted small mb-2">Haz clic en el mapa o arrastra el marcador para fijar el punto exacto de tu negocio.</p>
      <div id="mapaSel" style="height:300px" class="rounded-3"></div>
      <input type="hidden" id="latitud" name="latitud" value="<?= esc($pyme['latitud'] ?? '', 'attr') ?>">
      <input type="hidden" id="longitud" name="longitud" value="<?= esc($pyme['longitud'] ?? '', 'attr') ?>">
    </div>
  </div>

  <div class="text-end mt-4 pt-3 border-top">
    <button type="submit" class="btn btn-bt-primary px-4">Guardar cambios</button>
  </div>
</form>

<!-- Cambio de contraseña -->
<form method="post" action="<?= site_url('emprendedor/password') ?>" class="bt-glass p-4 p-md-5" autocomplete="off">
  <?= csrf_field() ?>
  <h2 class="h5 fw-bold mb-1">Cambiar contraseña</h2>
  <p class="text-muted small mb-4">Si entraste con una clave temporal, cámbiala aquí. La nueva debe tener al menos 8 caracteres.</p>
  <div class="row g-3">
    <div class="col-md-4">
      <label class="form-label fw-bold small">Contraseña actual</label>
      <input type="password" name="password_actual" class="form-control" required autocomplete="current-password">
    </div>
    <div class="col-md-4">
      <label class="form-label fw-bold small">Nueva contraseña</label>
      <input type="password" name="password_nueva" class="form-control" required minlength="8" autocomplete="new-password">
    </div>
    <div class="col-md-4">
      <label class="form-label fw-bold small">Repetir nueva</label>
      <input type="password" name="password_repetir" class="form-control" required minlength="8" autocomplete="new-password">
    </div>
  </div>
  <div class="text-end mt-4 pt-3 border-top">
    <button type="submit" class="btn btn-bt-primary px-4">Actualizar contraseña</button>
  </div>
</form>

<script src="<?= base_url('assets/vendor/leaflet/leaflet.js') ?>"></script>
<script nonce="<?= csp_nonce() ?>">
(function () {
  var el = document.getElementById('mapaSel');
  if (!el || typeof L === 'undefined') { return; }
  var lat = parseFloat(document.getElementById('latitud').value) || -37.666;
  var lng = parseFloat(document.getElementById('longitud').value) || -72.016;
  var tiene = !!document.getElementById('latitud').value;
  var map = L.map(el).setView([lat, lng], tiene ? 14 : 9);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap', maxZoom: 17 }).addTo(map);
  var marcador = L.marker([lat, lng], { draggable: true }).addTo(map);
  function set(ll) {
    document.getElementById('latitud').value = ll.lat.toFixed(6);
    document.getElementById('longitud').value = ll.lng.toFixed(6);
  }
  map.on('click', function (e) { marcador.setLatLng(e.latlng); set(e.latlng); });
  marcador.on('dragend', function () { set(marcador.getLatLng()); });
})();
</script>

<?= $this->endSection() ?>
