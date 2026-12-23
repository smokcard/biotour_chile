<?= $this->extend('layouts/panel') ?>

<?= $this->section('contenido') ?>
<div class="bt-glass p-4 p-md-5 mb-4">
  <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(77,109,72,0.15); color: var(--bt-verde);">
    Espacio para Anfitriones Biobío
  </span>
  <h1 class="display-6 fw-bold mb-1">Publicar oferta</h1>
  <p class="text-muted mb-0">Completa los 3 pasos para publicar tu experiencia, alojamiento o servicio directamente en BioTour.</p>
</div>

<form method="post" action="<?= site_url('emprendedor/publicar') ?>" enctype="multipart/form-data" class="bt-glass p-4 p-md-5 d-flex flex-column gap-4">
  <?= csrf_field() ?>

  <!-- PASO 1 -->
  <div>
    <h2 class="h4 fw-bold border-bottom pb-2 mb-3">Paso 1: Datos y Servicios</h2>
    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label fw-bold small">Nombre de tu cabaña o camping *</label>
        <input type="text" name="nombre_lugar" class="form-control form-control-lg rounded-3" placeholder="Ej: Cabaña El Roble Nativo" required>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold small">Precio (CLP) *</label>
        <input type="number" name="precio_base" value="45000" min="1000" step="1000" class="form-control form-control-lg rounded-3" required>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold small">Cobro *</label>
        <select name="unidad_precio" class="form-select form-select-lg rounded-3">
          <option value="noche" selected>por noche</option>
          <option value="persona">por persona</option>
        </select>
        <div class="form-text">Ej: cabañas por noche; tours/camping por persona.</div>
      </div>
      <div class="col-md-2">
        <label class="form-label fw-bold small">Capacidad (personas)</label>
        <input type="number" name="capacidad" value="4" min="1" max="30" class="form-control form-control-lg rounded-3" required>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-bold small">Comuna</label>
        <select name="comuna_id" class="form-select rounded-3">
          <?php foreach ($comunas as $c): ?>
            <option value="<?= (int) $c['id'] ?>" <?= (int) $c['id'] === 11 ? 'selected' : '' ?>><?= esc($c['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label fw-bold small">Categoría</label>
        <select name="categoria_id" class="form-select rounded-3">
          <?php foreach ($categorias as $cat): ?>
            <option value="<?= (int) $cat['id'] ?>" <?= (int) $cat['id'] === 14 ? 'selected' : '' ?>><?= esc($cat['nombre']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-12">
        <label class="form-label fw-bold small">Dirección exacta <span class="text-muted fw-normal">(se muestra al viajero solo al confirmar y pagar)</span></label>
        <input type="text" name="direccion_exacta" class="form-control rounded-3" placeholder="Camino, número, referencia...">
      </div>
      <div class="col-12">
        <link rel="stylesheet" href="<?= base_url('assets/vendor/leaflet/leaflet.css') ?>">
        <label class="form-label fw-bold small d-block">Marca en el mapa dónde queda tu lugar</label>
        <p class="text-muted small mb-2">Haz clic en el mapa o arrastra el marcador hasta el punto exacto. Si no lo sabes, deja el centro de tu comuna.</p>
        <div id="mapaSel" style="height:280px" class="rounded-3 border"></div>
        <input type="hidden" id="latitud" name="latitud" value="">
        <input type="hidden" id="longitud" name="longitud" value="">
      </div>
      <div class="col-12">
        <label class="form-label fw-bold small">Descripción</label>
        <textarea name="descripcion" rows="3" class="form-control rounded-3" placeholder="Cuenta cómo es el camino, si aceptas mascotas, si incluye leña..."></textarea>
      </div>
      <div class="col-12">
        <label class="form-label fw-bold small d-block">Servicios / Etiquetas</label>
        <div class="d-flex flex-wrap gap-2">
          <?php foreach ($etiquetas as $etq): ?>
            <input type="checkbox" class="btn-check" name="etiquetas[]" value="<?= (int) $etq['id'] ?>" id="etq-<?= (int) $etq['id'] ?>">
            <label class="btn btn-outline-success btn-sm rounded-pill fw-bold" for="etq-<?= (int) $etq['id'] ?>"><?= esc($etq['nombre']) ?></label>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>

  <!-- PASO 2 -->
  <div>
    <h2 class="h4 fw-bold border-bottom pb-2 mb-3">Paso 2: Fotos de tu lugar</h2>
    <input type="file" name="fotos[]" accept="image/*" multiple class="form-control form-control-lg rounded-3">
    <small class="text-muted d-block mt-1">
      <i data-lucide="shield-check" style="width:14px;vertical-align:-2px;"></i>
      Las fotos se publican automáticamente con la <strong>marca de agua de BioTour</strong> y en formato optimizado.
    </small>
  </div>

  <!-- PASO 3 -->
  <div>
    <h2 class="h4 fw-bold border-bottom pb-2 mb-3">Paso 3: Marca los días que ya tienes ocupados</h2>
    <p class="small text-muted">Toca un día para marcarlo como ocupado (rojo) y bloquear reservas en esa fecha.</p>
    <div class="d-flex justify-content-between align-items-center gap-3 border-bottom pb-3 mb-3">
      <span class="small fw-bold text-muted">Días ocupados</span>
      <div class="btn-group">
        <button type="button" data-mes="-1" class="btn btn-sm btn-light border" aria-label="Mes anterior">‹</button>
        <span id="cal-titulo" class="btn btn-sm btn-light border fw-bold px-3 disabled text-dark">Mes</span>
        <button type="button" data-mes="1" class="btn btn-sm btn-light border" aria-label="Mes siguiente">›</button>
      </div>
    </div>
    <div class="text-center small fw-bold text-muted text-uppercase mb-1" style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px;">
      <div>Lun</div><div>Mar</div><div>Mié</div><div>Jue</div><div>Vie</div><div>Sáb</div><div>Dom</div>
    </div>
    <div id="cal-grilla" style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px;"></div>
    <div id="dias-ocupados"></div>
  </div>

  <div class="text-center pt-3 border-top">
    <button type="submit" class="btn btn-bt-accent btn-lg px-5">Publicar oferta ahora</button>
  </div>
</form>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script nonce="<?= csp_nonce() ?>">
  // Set conserva las fechas marcadas aunque el usuario navegue entre meses.
  const diasOcupados = new Set();
  const meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
  let anio = new Date().getFullYear();
  let mes = new Date().getMonth();

  function actualizarInputs() {
    // Los campos ocultos mantienen compatibilidad con el POST existente.
    const contenedor = document.getElementById('dias-ocupados');
    contenedor.innerHTML = '';
    diasOcupados.forEach(function (fecha) {
      const input = document.createElement('input');
      input.type = 'hidden';
      input.name = 'dias_ocupados[]';
      input.value = fecha;
      contenedor.appendChild(input);
    });
  }

  function toggleDia(fecha, btn) {
    if (diasOcupados.has(fecha)) {
      diasOcupados.delete(fecha);
      btn.className = 'btn btn-light border text-start p-2 rounded-3';
      btn.innerHTML = '<span class="fw-bold small">' + Number(fecha.slice(-2)) + '</span>';
    } else {
      diasOcupados.add(fecha);
      btn.className = 'btn btn-danger text-white text-start p-2 rounded-3';
      btn.innerHTML = '<span class="fw-bold small">' + Number(fecha.slice(-2)) + '</span><small class="d-block" style="font-size:10px;">Ocupado</small>';
    }
    actualizarInputs();
  }

  function cambiarMes(delta) {
    mes += delta;
    if (mes > 11) { mes = 0; anio++; }
    if (mes < 0) { mes = 11; anio--; }
    renderCal();
  }

  function renderCal() {
    // Usa la misma grilla mensual de los paneles de reservas.
    document.getElementById('cal-titulo').innerText = meses[mes] + ' ' + anio;
    const grilla = document.getElementById('cal-grilla');
    grilla.innerHTML = '';
    const primero = new Date(anio, mes, 1).getDay();
    const offset = primero === 0 ? 6 : primero - 1;
    const diasMes = new Date(anio, mes + 1, 0).getDate();

    for (let i = 0; i < offset; i++) {
      const vacio = document.createElement('div');
      vacio.style.minHeight = '76px';
      grilla.appendChild(vacio);
    }

    for (let dia = 1; dia <= diasMes; dia++) {
      const fecha = anio + '-' + String(mes + 1).padStart(2, '0') + '-' + String(dia).padStart(2, '0');
      const ocupado = diasOcupados.has(fecha);
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.style.minHeight = '76px';
      btn.className = ocupado
        ? 'btn btn-danger text-white text-start p-2 rounded-3'
        : 'btn btn-light border text-start p-2 rounded-3';
      btn.innerHTML = '<span class="fw-bold small">' + dia + '</span>' +
        (ocupado ? '<small class="d-block" style="font-size:10px;">Ocupado</small>' : '');
      btn.onclick = function () { toggleDia(fecha, btn); };
      grilla.appendChild(btn);
    }
  }

  renderCal();
</script>
<script src="<?= base_url('assets/vendor/leaflet/leaflet.js') ?>"></script>
<script nonce="<?= csp_nonce() ?>">
(function () {
    var el = document.getElementById('mapaSel'); if (!el || !window.L) return;
    var lat = parseFloat(document.getElementById('latitud').value) || -37.666;
    var lng = parseFloat(document.getElementById('longitud').value) || -72.016;
    var map = L.map(el).setView([lat, lng], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap', maxZoom: 17 }).addTo(map);
    var marcador = L.marker([lat, lng], { draggable: true }).addTo(map);
    function set(ll) { document.getElementById('latitud').value = ll.lat.toFixed(6); document.getElementById('longitud').value = ll.lng.toFixed(6); }
    map.on('click', function (e) { marcador.setLatLng(e.latlng); set(e.latlng); });
    marcador.on('dragend', function () { set(marcador.getLatLng()); });
    var fix = function () { map.invalidateSize(); };
    setTimeout(fix, 250);
    window.addEventListener('load', fix);
    window.addEventListener('resize', fix);
})();
</script>
<?= $this->endSection() ?>
