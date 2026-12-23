<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>
<?php
$img = ! empty($oferta['imagen_ruta']) ? site_url('media/ofertas/' . basename((string) $oferta['imagen_ruta'])) : null;
$precio = (int) $oferta['precio_base'];
$unidad = strtolower((string) ($oferta['unidad_precio'] ?? 'noche'));
$cap    = max(1, (int) $oferta['capacidad']);
$hoy    = date('Y-m-d');
$manana = date('Y-m-d', strtotime('+1 day'));
// El titulo y la unidad de duracion se adaptan: alojamiento (noches) vs experiencia (dias).
$esNoche        = ($unidad === 'noche');
$tituloReservar = $esNoche ? tt('Reservar alojamiento') : tt('Reservar experiencia');
$duraLabel      = $esNoche ? tt('noche(s)') : tt('día(s)');
?>
<section class="bt-seccion">
  <div class="bt-contenedor" style="max-width:900px">
    <a href="<?= site_url('buscar') ?>" class="text-muted small d-inline-flex align-items-center gap-1 mb-3" style="text-decoration:none">
      <i data-lucide="arrow-left" style="width:15px"></i> <?= tt('Volver a explorar') ?>
    </a>

    <?php if (session('error')): ?>
      <div class="alert alert-danger rounded-4"><?= esc(session('error')) ?></div>
    <?php endif; ?>

    <h1 class="h3 mb-1"><?= esc($tituloReservar) ?></h1>
    <p class="text-muted mb-4"><?= tt('Elige tus fechas y cuántas personas. Tu solicitud se enviará al anfitrión para que la apruebe.') ?></p>

    <div class="row g-4">
      <!-- Resumen de la oferta -->
      <div class="col-md-5">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
          <?php if ($img): ?>
            <img src="<?= esc($img, 'attr') ?>" alt="<?= esc($oferta['nombre'], 'attr') ?>" style="width:100%;height:190px;object-fit:cover">
          <?php else: ?>
            <div class="d-flex align-items-center justify-content-center" style="height:190px;background:#e9ecef">
              <i data-lucide="image" style="width:40px;opacity:.5"></i>
            </div>
          <?php endif; ?>
          <div class="card-body">
            <h2 class="h5 mb-1"><?= esc(t_contenido('oferta', (int)($oferta['id'] ?? 0), 'nombre', $oferta['nombre'])) ?></h2>
            <p class="small text-muted mb-2">
              <i data-lucide="map-pin" style="width:14px;vertical-align:-2px"></i> <?= esc(tt($oferta['comuna_nombre'] ?? '')) ?>
              <?php if (! empty($oferta['pyme_nombre'])): ?> · <?= esc($oferta['pyme_nombre']) ?><?php endif; ?>
            </p>
            <p class="mb-1"><strong><?= clp($precio) ?></strong> <small class="text-muted">/ <?= esc(tt($unidad)) ?></small></p>
            <p class="small text-muted mb-0"><i data-lucide="users" style="width:14px;vertical-align:-2px"></i> <?= tt('Hasta') ?> <?= $cap ?> <?= tt('persona(s)') ?></p>
          </div>
        </div>
      </div>

      <!-- Formulario -->
      <div class="col-md-7">
        <form method="post" action="<?= site_url('reservar/confirmar') ?>" class="card border-0 shadow-sm rounded-4">
          <?= csrf_field() ?>
          <input type="hidden" name="oferta_id" value="<?= (int) $oferta['id'] ?>">
          <div class="card-body p-4">
            <div class="row g-3">
              <div class="col-sm-6">
                <label class="form-label fw-semibold" for="fEntrada"><?= tt('Entrada') ?></label>
                <input type="date" class="form-control" id="fEntrada" name="fecha_entrada" min="<?= $hoy ?>" value="<?= esc(old('fecha_entrada', $hoy), 'attr') ?>" required>
              </div>
              <div class="col-sm-6">
                <label class="form-label fw-semibold" for="fSalida"><?= tt('Salida') ?></label>
                <input type="date" class="form-control" id="fSalida" name="fecha_salida" min="<?= $manana ?>" value="<?= esc(old('fecha_salida', $manana), 'attr') ?>" required>
              </div>
              <div class="col-sm-6">
                <label class="form-label fw-semibold" for="fHuespedes"><?= tt('Huéspedes') ?></label>
                <input type="number" class="form-control" id="fHuespedes" name="huespedes" min="1" max="<?= $cap ?>" value="<?= esc(old('huespedes', 1), 'attr') ?>" required>
                <div class="form-text"><?= tt('Máximo') ?> <?= $cap ?></div>
              </div>
            </div>

            <div id="avisoOcupadas" class="alert alert-warning rounded-4 mt-3 mb-0 small d-none"></div>

            <div class="bt-resumen mt-4 p-3 rounded-4" style="background:#f6f4e4">
              <div class="d-flex justify-content-between small"><span id="rNoches">0 <?= esc($duraLabel) ?></span><span id="rCalc"></span></div>
              <div class="d-flex justify-content-between align-items-center mt-1">
                <strong><?= tt('Total estimado') ?></strong>
                <strong class="h4 mb-0 text-verde" id="rTotal"><?= clp(0) ?></strong>
              </div>
            </div>

            <button type="submit" class="btn btn-biotour w-100 mt-3">
              <i data-lucide="calendar-check" style="width:16px;vertical-align:-3px"></i> <?= tt('Confirmar reserva') ?>
            </button>
            <p class="small text-muted mt-3 mb-0">
              <i data-lucide="shield-check" style="width:14px;vertical-align:-2px"></i>
              <?= tt('Al reservar recibes una') ?> <strong><?= tt('palabra clave de confirmación') ?></strong>. <?= tt('El contacto es siempre dentro de BioTour.') ?>
            </p>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<script nonce="<?= csp_nonce() ?>">
(function () {
  var precio = <?= $precio ?>, porPersona = <?= $unidad === 'persona' ? 'true' : 'false' ?>;
  var T = {
    noches: <?= json_encode($duraLabel) ?>,
    pers: <?= json_encode(tt('pers.')) ?>,
    ocupadas: <?= json_encode(tt('Esas fechas ya están reservadas. Elige otro rango disponible.')) ?>,
    noDisp: <?= json_encode(tt('Fechas no disponibles:')) ?>
  };
  var ent = document.getElementById('fEntrada'), sal = document.getElementById('fSalida'),
      hue = document.getElementById('fHuespedes');
  var oN = document.getElementById('rNoches'), oC = document.getElementById('rCalc'), oT = document.getElementById('rTotal');
  function fmt(n) { return '$' + n.toLocaleString('es-CL') + ' CLP'; }
  function calc() {
    var a = new Date(ent.value), b = new Date(sal.value);
    // salida siempre despues de la entrada
    if (ent.value) { var min = new Date(ent.value); min.setDate(min.getDate() + 1); sal.min = min.toISOString().slice(0, 10); }
    var noches = (a && b && b > a) ? Math.round((b - a) / 86400000) : 0;
    var p = Math.max(1, parseInt(hue.value || '1', 10));
    var total = porPersona ? precio * p * noches : precio * noches;
    oN.textContent = noches + ' ' + T.noches;
    oC.textContent = porPersona ? (fmt(precio) + ' × ' + p + ' ' + T.pers + ' × ' + noches) : (fmt(precio) + ' × ' + noches);
    oT.textContent = fmt(total);
  }
  [ent, sal, hue].forEach(function (el) { el && el.addEventListener('change', calc); el && el.addEventListener('input', calc); });
  calc();

  // Disponibilidad: fechas ya ocupadas de esta oferta.
  var ocupadas = [];
  var aviso = document.getElementById('avisoOcupadas');
  var btn = document.querySelector('form button[type="submit"]');
  var base = (window.BT_BASE || '/');
  var ofertaId = <?= (int) $oferta['id'] ?>;

  function seSolapa(aIni, aFin) {
    return ocupadas.some(function (r) {
      return (aIni < r.fin) && (aFin > r.ini);
    });
  }
  function revisar() {
    if (!ent.value || !sal.value || !(new Date(sal.value) > new Date(ent.value))) return;
    if (seSolapa(ent.value, sal.value)) {
      aviso.textContent = T.ocupadas;
      aviso.classList.remove('d-none');
      if (btn) btn.disabled = true;
    } else {
      aviso.classList.add('d-none');
      if (btn) btn.disabled = false;
    }
  }
  fetch(base + 'reservar/ocupadas/' + ofertaId, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
    .then(function (r) { return r.ok ? r.json() : null; })
    .then(function (d) {
      if (!d || !d.ocupadas) return;
      ocupadas = d.ocupadas.map(function (o) { return { ini: o.fecha_inicio, fin: o.fecha_fin }; });
      if (ocupadas.length) {
        var lista = ocupadas.map(function (o) {
          return o.ini.split('-').reverse().join('/') + ' → ' + o.fin.split('-').reverse().join('/');
        }).join(' · ');
        var info = document.createElement('p');
        info.className = 'small text-muted mt-2 mb-0';
        info.innerHTML = '<strong>' + T.noDisp + '</strong> ' + lista;
        sal.closest('.row').after(info);
      }
      revisar();
    })
    .catch(function () {});
  [ent, sal].forEach(function (el) { el && el.addEventListener('change', revisar); });
})();
</script>
<?= $this->endSection() ?>
