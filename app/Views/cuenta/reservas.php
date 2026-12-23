<?= $this->extend('layouts/panel') ?>

<?= $this->section('head') ?>
<style>
  .bt-stars-group { display:inline-flex; flex-direction:row-reverse; gap:4px; }
  .bt-stars-group input[type="radio"] { display:none; }
  .bt-stars-group label { cursor:pointer; font-size:1.65rem; line-height:1; color:#cbd5e1; transition:color .15s ease, transform .12s ease; user-select:none; }
  .bt-stars-group label:hover, .bt-stars-group label:hover ~ label, .bt-stars-group input[type="radio"]:checked ~ label { color:#f59e0b; }
  .bt-stars-group label:hover { transform:scale(1.1); }
</style>
<?= $this->endSection() ?>

<?= $this->section('contenido') ?>

<?php
$totalTodas      = count($todas);
$totalListas     = count(array_filter($todas, fn ($r) => in_array((int) $r['estado_id'], [11, 13], true)));
$totalPendientes = count(array_filter($todas, fn ($r) => in_array((int) $r['estado_id'], [9, 10], true)));
?>

<!-- Banner Superior -->
<div class="bt-glass p-4 p-md-5 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
  <div>
    <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(77,109,72,0.15); color: var(--bt-verde);">
      <?= tt('Panel del Viajero BioTour') ?>
    </span>
    <h1 class="display-6 fw-bold mb-1"><?= tt('Mis Reservas y Estadías') ?></h1>
    <p class="text-muted mb-0"><?= tt('Tus días reservados aparecen marcados en verde (Listas) y naranjo (Pendientes).') ?></p>
  </div>
  <a href="<?= site_url('buscar') ?>" class="btn btn-bt-primary btn-lg d-inline-flex align-items-center gap-2">
    <i data-lucide="plus-circle"></i><span><?= tt('Nueva Reserva') ?></span>
  </a>
</div>

<!-- Tarjetas Resumen -->
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <a href="<?= site_url('cuenta/reservas?estado=todas') ?>" class="text-decoration-none">
      <div class="bt-glass p-4 d-flex justify-content-between align-items-center <?= $filtro === 'todas' ? 'border border-2 border-success' : '' ?>">
        <div><span class="small text-uppercase fw-bold text-muted d-block"><?= tt('Total Reservas') ?></span><span class="display-6 fw-bold"><?= $totalTodas ?></span></div>
        <i data-lucide="calendar-days" style="width:36px;height:36px;color:var(--bt-verde);"></i>
      </div>
    </a>
  </div>
  <div class="col-md-4">
    <a href="<?= site_url('cuenta/reservas?estado=lista') ?>" class="text-decoration-none">
      <div class="bt-glass p-4 d-flex justify-content-between align-items-center <?= $filtro === 'lista' ? 'border border-2 border-success' : '' ?>">
        <div><span class="small text-uppercase fw-bold d-block" style="color: var(--bt-verde);"><?= tt('Listas / Confirmadas') ?></span><span class="display-6 fw-bold"><?= $totalListas ?></span></div>
        <i data-lucide="check-circle-2" style="width:36px;height:36px;color:var(--bt-verde);"></i>
      </div>
    </a>
  </div>
  <div class="col-md-4">
    <a href="<?= site_url('cuenta/reservas?estado=pendiente') ?>" class="text-decoration-none">
      <div class="bt-glass p-4 d-flex justify-content-between align-items-center <?= $filtro === 'pendiente' ? 'border border-2 border-warning' : '' ?>">
        <div><span class="small text-uppercase fw-bold d-block" style="color: var(--bt-naranjo);"><?= tt('Pendientes') ?></span><span class="display-6 fw-bold"><?= $totalPendientes ?></span></div>
        <i data-lucide="clock" style="width:36px;height:36px;color:var(--bt-naranjo);"></i>
      </div>
    </a>
  </div>
</div>

<!-- Calendario Mensual -->
<section class="bt-glass p-4 p-md-5 mb-4">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom pb-3 mb-3">
    <div>
      <h2 class="h4 fw-bold mb-0"><?= tt('Calendario de Mis Reservas') ?></h2>
      <p class="small text-muted mb-0"><?= tt('Haz clic en un día marcado para ver el detalle.') ?></p>
    </div>
    <div class="d-flex flex-wrap align-items-center gap-2">
      <div class="btn-group">
        <button type="button" data-mes="-1" class="btn btn-sm btn-light border">‹</button>
        <span id="cal-titulo" class="btn btn-sm btn-light border fw-bold px-3 disabled text-dark"><?= tt('Mes') ?></span>
        <button type="button" data-mes="1" class="btn btn-sm btn-light border">›</button>
      </div>
    </div>
  </div>

  <div class="d-flex flex-wrap gap-3 small fw-bold mb-3">
    <span class="d-inline-flex align-items-center gap-1"><span class="rounded-1 d-inline-block" style="width:14px;height:14px;background:var(--bt-verde);"></span> <?= tt('Lista / Confirmada') ?></span>
    <span class="d-inline-flex align-items-center gap-1"><span class="rounded-1 d-inline-block" style="width:14px;height:14px;background:var(--bt-naranjo);"></span> <?= tt('Pendiente') ?></span>
  </div>

  <div class="text-center small fw-bold text-muted text-uppercase mb-1" style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px;">
    <div><?= tt('Lun') ?></div><div><?= tt('Mar') ?></div><div><?= tt('Mié') ?></div><div><?= tt('Jue') ?></div><div><?= tt('Vie') ?></div><div><?= tt('Sáb') ?></div><div><?= tt('Dom') ?></div>
  </div>
  <div id="cal-grilla" style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px;"></div>

  <div id="cal-detalle" class="d-none mt-3 p-3 rounded-4 bg-white border d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
    <div><strong id="cal-det-titulo" class="d-block"></strong><span id="cal-det-sub" class="small text-muted"></span></div>
    <a id="cal-det-link" href="#lista-reservas" class="btn btn-sm btn-bt-primary"><?= tt('Ir a la reserva') ?></a>
  </div>
</section>

<!-- Listado -->
<!-- Busqueda local: no altera el filtro de estado ni el calendario mensual. -->
<div class="bt-glass p-3 mb-3">
  <label for="buscar-reservas" class="form-label fw-bold small mb-2"><?= tt('Buscar reservas') ?></label>
  <div class="input-group">
    <span class="input-group-text bg-white"><i data-lucide="search" style="width:18px"></i></span>
    <input type="search" id="buscar-reservas" class="form-control" placeholder="<?= esc(tt('Código, alojamiento, anfitrión, comuna o estado...'), 'attr') ?>" autocomplete="off">
    <button type="button" id="limpiar-busqueda" class="btn btn-outline-secondary"><?= tt('Limpiar') ?></button>
  </div>
  <div id="resultado-busqueda" class="small text-muted mt-2" aria-live="polite"></div>
</div>

<div id="lista-reservas" class="d-flex flex-column gap-3">
  <?php if ($mostrarAprobadas): ?>
    <?php // Aviso contextual cuando el filtro pendiente ya no contiene solicitudes. ?>
    <div class="alert alert-success rounded-4 mb-0">
      <?= tt('No quedan solicitudes pendientes. Tus reservas aprobadas siguen visibles aquí.') ?>
    </div>
  <?php endif; ?>
  <?php if (empty($reservas)): ?>
    <div class="bt-glass p-5 text-center">
      <h3 class="h4 fw-bold"><?= tt('No tienes reservas en esta categoría') ?></h3>
      <a href="<?= site_url('buscar') ?>" class="btn btn-bt-primary mt-2"><?= tt('Buscar alojamientos') ?></a>
    </div>
  <?php else: ?>
    <?php foreach ($reservas as $res):
        $estadoId  = (int) $res['estado_id'];
        $esLista   = in_array($estadoId, [11, 13], true);
        $esComplet = ($estadoId === 13);
        $noches    = max(1, (int) round((strtotime($res['fecha_fin']) - strtotime($res['fecha_inicio'])) / 86400));
        $esNoche   = strtolower((string) ($res['unidad_precio'] ?? 'noche')) === 'noche';
        $duraLabel = $esNoche ? tt('noche(s)') : tt('día(s)');
        $estActual = (int) ($res['estrellas'] ?? 0);
        $textoActual = (string) ($res['resena_texto'] ?? '');
        $codSanit  = preg_replace('/[^a-zA-Z0-9_-]/', '', (string) $res['codigo']);
    ?>
      <article id="res-<?= esc($res['codigo']) ?>" class="bt-glass p-4 border-start border-5 <?= $esLista ? 'border-success' : 'border-warning' ?>">
        <div class="row g-4 align-items-start">
          <div class="col-lg-7">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
              <span class="badge bg-light text-dark border"><?= tt('Código:') ?> <?= esc($res['codigo']) ?></span>
              <span class="badge bg-light text-dark border"><?= esc($res['comuna']) ?></span>
              <span class="badge rounded-pill" style="background:<?= $esLista ? 'var(--bt-verde)' : 'var(--bt-naranjo)' ?>;"><?= esc($res['estado_nombre']) ?></span>
            </div>

            <h3 class="h4 fw-bold mb-1"><?= esc($res['alojamiento']) ?></h3>
            <p class="small text-muted mb-3">
              <?= tt('Anfitrión:') ?> <strong><?= esc($res['anfitrion']) ?></strong> · <?= (int) $res['personas'] ?> <?= (int) $res['personas'] === 1 ? tt('huésped') : tt('huéspedes') ?> · <?= $noches ?> <?= esc($duraLabel) ?>
              <?php if (! empty($res['codigo_confirmacion'])): ?> · <?= tt('Palabra clave:') ?> <strong class="text-dark"><?= esc($res['codigo_confirmacion']) ?></strong><?php endif; ?>
            </p>

            <div class="row g-2 p-3 rounded-3 bg-white bg-opacity-75 border small">
              <div class="col-4"><span class="text-muted d-block"><?= tt('Entrada') ?></span><strong><?= date('d/m/Y', strtotime($res['fecha_inicio'])) ?></strong></div>
              <div class="col-4"><span class="text-muted d-block"><?= tt('Salida') ?></span><strong><?= date('d/m/Y', strtotime($res['fecha_fin'])) ?></strong></div>
              <div class="col-4"><span class="text-muted d-block"><?= tt('Total') ?></span><strong style="color:var(--bt-verde);">$<?= number_format((int) $res['monto_total'], 0, ',', '.') ?> CLP</strong></div>
            </div>

            <?php if ($estadoId === 9 && ! empty($res['expira_en'])):
                $tsExpira   = strtotime((string) $res['expira_en']);
                $restante   = $tsExpira ? ($tsExpira - time()) : 0;
            ?>
              <div class="mt-2 px-3 py-2 rounded-3 border small <?= $restante > 0 ? 'bg-warning bg-opacity-10 border-warning text-dark' : 'bg-danger bg-opacity-10 border-danger text-danger' ?>">
                <i data-lucide="timer" style="width:15px;height:15px;vertical-align:-2px;"></i>
                <?php if ($restante > 0): ?>
                  <strong><?= tt('Tiempo para pagar:') ?></strong> <?= (int) floor($restante / 3600) ?>h <?= (int) floor(($restante % 3600) / 60) ?>m <?= tt('restantes (hasta el') ?> <?= date('d/m/Y H:i', $tsExpira) ?>)
                <?php else: ?>
                  <strong><?= tt('El plazo para pagar venció') ?></strong> (<?= date('d/m/Y H:i', $tsExpira) ?>)
                <?php endif; ?>
              </div>
            <?php endif; ?>

            <?php if ($esComplet): ?>
              <div class="mt-3 p-3 rounded-4 bg-white bg-opacity-75 border">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                  <strong class="small text-uppercase" style="color: var(--bt-verde);"><?= tt('Calificación de Estadía') ?></strong>
                  <?php if ($estActual > 0): ?><span class="badge rounded-pill bg-warning text-dark"><?= $estActual ?> / 5 ★</span><?php endif; ?>
                </div>
                <form method="post" action="<?= site_url('cuenta/reservas/calificar') ?>" enctype="multipart/form-data">
                  <?= csrf_field() ?>
                  <input type="hidden" name="codigo" value="<?= esc($res['codigo']) ?>">
                  <div class="mb-2">
                    <div class="bt-stars-group" role="radiogroup" aria-label="<?= esc(tt('Calificar de 1 a 5 estrellas'), 'attr') ?>">
                      <?php for ($i = 5; $i >= 1; $i--): $radioId = "star_{$codSanit}_{$i}"; ?>
                        <input type="radio" id="<?= $radioId ?>" name="estrellas" value="<?= $i ?>" <?= $estActual === $i ? 'checked' : '' ?> required>
                        <label for="<?= $radioId ?>" title="<?= $i ?> <?= $i > 1 ? esc(tt('estrellas'), 'attr') : esc(tt('estrella'), 'attr') ?>">★</label>
                      <?php endfor; ?>
                    </div>
                  </div>
                  <div class="mb-2">
                    <textarea name="comentario" rows="2" maxlength="1000" class="form-control form-control-sm" placeholder="<?= esc(tt('Escribe tu experiencia en el alojamiento (opcional)...'), 'attr') ?>"><?= esc($textoActual) ?></textarea>
                  </div>
                  <div class="mb-3">
                    <label class="form-label small fw-bold mb-1"><?= tt('Fotos (opcional, hasta 3)') ?></label>
                    <input type="file" name="fotos[]" accept="image/*" multiple class="form-control form-control-sm">
                    <small class="text-muted"><?= tt('JPG, PNG o WebP · máx 3 MB cada una.') ?></small>
                  </div>
                  <button type="submit" class="btn btn-sm btn-bt-primary fw-bold"><?= $estActual > 0 ? tt('Actualizar Calificación') : tt('Enviar Calificación') ?></button>
                </form>
              </div>
            <?php endif; ?>
          </div>

          <div class="col-lg-5 d-flex flex-column gap-2">
            <?php // El pago solo esta disponible antes de aprobar; luego se bloquea. ?>
            <?php if ($estadoId === 11): $pe = $res['pago_estado'] ?? null; ?>
              <button type="button" class="btn btn-secondary w-100 fw-bold" disabled>
                <i data-lucide="lock" style="width:16px;vertical-align:-3px"></i> <?= tt('Pagar / subir comprobante') ?>
              </button>
              <div class="small text-muted"><?= tt('La opción de pago queda bloqueada cuando la reserva es aprobada.') ?></div>
            <?php elseif (in_array($estadoId, [9, 10], true)): ?>
              <a href="<?= site_url('cuenta/reservas/pagar/' . esc($res['codigo'], 'url')) ?>" class="btn btn-bt-accent w-100 fw-bold">
                <i data-lucide="credit-card" style="width:16px;vertical-align:-3px"></i> <?= tt('Pagar / subir comprobante') ?>
              </a>
            <?php endif; ?>
            <form method="post" action="<?= site_url('cuenta/mensajes/iniciar') ?>">
              <?= csrf_field() ?>
              <input type="hidden" name="oferta_id" value="<?= (int) $res['oferta_id'] ?>">
              <button type="submit" class="btn btn-bt-primary w-100">
                <i data-lucide="message-circle" style="width:16px;vertical-align:-3px"></i> <?= tt('Enviar mensaje al anfitrión') ?>
              </button>
            </form>
            <?php if ($esLista):
                $calUrl = google_calendar_link(
                    'Reserva BioTour · ' . $res['alojamiento'],
                    (string) $res['fecha_inicio'],
                    (string) $res['fecha_fin'],
                    'Código ' . $res['codigo'] . (! empty($res['codigo_confirmacion']) ? ' · Palabra clave: ' . $res['codigo_confirmacion'] : ''),
                    (string) $res['comuna']
                );
            ?>
              <a href="<?= esc($calUrl, 'attr') ?>" target="_blank" rel="noopener" class="btn btn-outline-success w-100 fw-semibold">
                <i data-lucide="calendar-plus" style="width:16px;vertical-align:-3px"></i> <?= tt('Añadir a Google Calendar') ?>
              </a>
              <a href="<?= site_url('cuenta/reservas/comprobante/' . esc($res['codigo'], 'url')) ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary w-100 fw-semibold">
                <i data-lucide="file-text" style="width:16px;vertical-align:-3px"></i> <?= tt('Descargar comprobante') ?>
              </a>
            <?php endif; ?>
            <?php if (! $esLista): ?>
              <form method="post" action="<?= site_url('cuenta/reservas/cancelar') ?>" data-confirmar="<?= esc(tt('¿Cancelar la solicitud') . ' ' . $res['codigo'] . '?', 'attr') ?>" data-confirmar-titulo="<?= esc(tt('Cancelar solicitud'), 'attr') ?>" data-confirmar-ok="<?= esc(tt('Cancelar solicitud'), 'attr') ?>" data-confirmar-cancelar="<?= esc(tt('Volver'), 'attr') ?>" data-confirmar-peligro>
                <?= csrf_field() ?>
                <input type="hidden" name="cancelar_codigo" value="<?= esc($res['codigo']) ?>">
                <button type="submit" class="btn btn-outline-danger w-100 fw-bold"><?= tt('Cancelar Solicitud') ?></button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </article>
    <?php endforeach; ?>

    <?php if (($paginas ?? 1) > 1): ?>
      <nav class="d-flex justify-content-center mt-4" aria-label="<?= esc(tt('Paginación de reservas'), 'attr') ?>">
        <ul class="pagination mb-0">
          <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= site_url('cuenta/reservas') ?>?estado=<?= esc($filtro, 'url') ?>&page=<?= $pagina - 1 ?>"><?= tt('Anterior') ?></a>
          </li>
          <?php for ($i = 1; $i <= $paginas; $i++): ?>
            <li class="page-item <?= $i === $pagina ? 'active' : '' ?>">
              <a class="page-link" href="<?= site_url('cuenta/reservas') ?>?estado=<?= esc($filtro, 'url') ?>&page=<?= $i ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>
          <li class="page-item <?= $pagina >= $paginas ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= site_url('cuenta/reservas') ?>?estado=<?= esc($filtro, 'url') ?>&page=<?= $pagina + 1 ?>"><?= tt('Siguiente') ?></a>
          </li>
        </ul>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php
// Textos traducibles que usa el calendario y el buscador (van al JS ya traducidos).
$jsMeses = [tt('Enero'), tt('Febrero'), tt('Marzo'), tt('Abril'), tt('Mayo'), tt('Junio'), tt('Julio'), tt('Agosto'), tt('Septiembre'), tt('Octubre'), tt('Noviembre'), tt('Diciembre')];
?>
<script nonce="<?= csp_nonce() ?>">
  const eventos = <?= json_encode($eventos, JSON_UNESCAPED_UNICODE) ?>;
  const meses = <?= json_encode($jsMeses, JSON_UNESCAPED_UNICODE) ?>;
  const txtLista = <?= json_encode(tt('Lista'), JSON_UNESCAPED_UNICODE) ?>;
  const txtPendiente = <?= json_encode(tt('Pendiente'), JSON_UNESCAPED_UNICODE) ?>;
  const txtUnaReserva = <?= json_encode(tt('reserva encontrada.'), JSON_UNESCAPED_UNICODE) ?>;
  const txtVariasReservas = <?= json_encode(tt('reservas encontradas.'), JSON_UNESCAPED_UNICODE) ?>;
  const fechasEventos = Object.keys(eventos).sort();
  // Abrir siempre en el mes actual; las flechas permiten navegar a otros meses.
  let anio = new Date().getFullYear(), mes = new Date().getMonth();
  function cambiarMes(d){ mes += d; if(mes>11){mes=0;anio++;} if(mes<0){mes=11;anio--;} renderCal(); }
  function renderCal(){
    document.getElementById('cal-titulo').innerText = `${meses[mes]} ${anio}`;
    const grilla = document.getElementById('cal-grilla'); grilla.innerHTML='';
    const primero = new Date(anio,mes,1).getDay(); const offset = primero===0?6:primero-1;
    const diasMes = new Date(anio,mes+1,0).getDate();
    for(let i=0;i<offset;i++){ const v=document.createElement('div'); v.style.minHeight='76px'; grilla.appendChild(v); }
    for(let d=1;d<=diasMes;d++){
      const iso=`${anio}-${String(mes+1).padStart(2,'0')}-${String(d).padStart(2,'0')}`; const ev=eventos[iso];
      const btn=document.createElement('button'); btn.type='button'; btn.style.minHeight='76px';
      if(ev){
        const bg = ev.estado==='lista' ? 'var(--bt-verde)' : 'var(--bt-naranjo)';
        btn.className='btn text-white text-start p-2 rounded-3 shadow-sm d-flex flex-column justify-content-between';
        btn.style.background=bg;
        btn.innerHTML=`<div class="d-flex justify-content-between w-100"><strong>${d}</strong><span class="badge bg-dark bg-opacity-25" style="font-size:9px;">${ev.tramo}</span></div><small class="text-truncate w-100 fw-bold" style="font-size:11px;">${ev.nombre_corto}</small>`;
        btn.onclick=()=>{ document.getElementById('cal-detalle').classList.remove('d-none');
          document.getElementById('cal-det-titulo').innerText=`${ev.alojamiento} (${ev.estado==='lista'?txtLista:txtPendiente})`;
          document.getElementById('cal-det-sub').innerText=`${ev.tramo} · ${ev.rango} · Código ${ev.codigo}`;
          document.getElementById('cal-det-link').href=`#res-${ev.codigo}`; };
      } else { btn.className='btn btn-light border text-start p-2 rounded-3'; btn.innerHTML=`<span class="fw-bold small">${d}</span>`; }
      grilla.appendChild(btn);
    }
    window.lucide && window.lucide.createIcons();
  }
  renderCal();

  // Busca sobre el contenido visible del listado sin hacer consultas adicionales.
  const buscador = document.getElementById('buscar-reservas');
  const limpiar = document.getElementById('limpiar-busqueda');
  const resultado = document.getElementById('resultado-busqueda');
  const reservas = Array.from(document.querySelectorAll('#lista-reservas article'));

  function filtrarReservas() {
    const texto = buscador.value.trim().toLocaleLowerCase('es-CL');
    let visibles = 0;

    reservas.forEach(function (reserva) {
      const coincide = !texto || reserva.textContent.toLocaleLowerCase('es-CL').includes(texto);
      reserva.classList.toggle('d-none', !coincide);
      if (coincide) visibles++;
    });

    resultado.textContent = texto
      ? visibles + ' ' + (visibles === 1 ? txtUnaReserva : txtVariasReservas)
      : '';
  }

  buscador.addEventListener('input', filtrarReservas);
  limpiar.addEventListener('click', function () {
    buscador.value = '';
    filtrarReservas();
    buscador.focus();
  });
</script>
<?= $this->endSection() ?>
