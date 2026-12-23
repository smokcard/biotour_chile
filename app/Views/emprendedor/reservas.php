<?= $this->extend('layouts/panel') ?>

<?= $this->section('contenido') ?>

<?php
$cTodas = count($todas);
$cPend  = count(array_filter($todas, fn ($r) => in_array((int) $r['estado_id'], [9, 10], true)));
$cAprob = count(array_filter($todas, fn ($r) => in_array((int) $r['estado_id'], [11, 13], true)));
$cRech  = count(array_filter($todas, fn ($r) => (int) $r['estado_id'] === 14));
?>

<div class="bt-glass p-4 p-md-5 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
  <div>
    <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(77,109,72,0.15); color: var(--bt-verde);">
      Panel del Emprendedor / Anfitrión
    </span>
    <h1 class="display-6 fw-bold mb-1">Solicitudes y Reservas de Viajeros</h1>
    <p class="text-muted mb-0">Aprueba o rechaza las solicitudes recibidas, revisa tu calendario y consulta las calificaciones.</p>
  </div>
  <a href="<?= site_url('emprendedor/publicar') ?>" class="btn btn-bt-primary">Publicar alojamiento</a>
</div>

<!-- Filtros -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><a href="?estado=todas" class="text-decoration-none"><div class="bt-glass p-3 <?= $filtro === 'todas' ? 'border border-2 border-success' : '' ?>"><small class="text-muted fw-bold d-block">TOTAL</small><span class="h2 fw-bold"><?= $cTodas ?></span></div></a></div>
  <div class="col-6 col-lg-3"><a href="?estado=pendiente" class="text-decoration-none"><div class="bt-glass p-3 <?= $filtro === 'pendiente' ? 'border border-2 border-warning' : '' ?>"><small class="fw-bold d-block" style="color:var(--bt-naranjo);">POR APROBAR</small><span class="h2 fw-bold"><?= $cPend ?></span></div></a></div>
  <div class="col-6 col-lg-3"><a href="?estado=aprobada" class="text-decoration-none"><div class="bt-glass p-3 <?= $filtro === 'aprobada' ? 'border border-2 border-success' : '' ?>"><small class="fw-bold d-block" style="color:var(--bt-verde);">APROBADAS</small><span class="h2 fw-bold"><?= $cAprob ?></span></div></a></div>
  <div class="col-6 col-lg-3"><a href="?estado=rechazada" class="text-decoration-none"><div class="bt-glass p-3 <?= $filtro === 'rechazada' ? 'border border-2 border-danger' : '' ?>"><small class="text-danger fw-bold d-block">RECHAZADAS</small><span class="h2 fw-bold"><?= $cRech ?></span></div></a></div>
</div>

<!-- Calendario -->
<section class="bt-glass p-4 p-md-5 mb-4">
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom pb-3 mb-3">
    <div><h2 class="h4 fw-bold mb-0">Calendario de Reservas</h2><p class="small text-muted mb-0">Días ocupados o solicitados en tus alojamientos. Haz clic en uno para ver el detalle.</p></div>
    <div class="btn-group">
      <button type="button" data-mes="-1" class="btn btn-sm btn-light border">‹</button>
      <span id="cal-titulo" class="btn btn-sm btn-light border fw-bold px-3 disabled text-dark">Mes</span>
      <button type="button" data-mes="1" class="btn btn-sm btn-light border">›</button>
    </div>
  </div>
  <div class="d-flex flex-wrap gap-3 small fw-bold mb-3">
    <span class="d-inline-flex align-items-center gap-1"><span class="rounded-1 d-inline-block" style="width:14px;height:14px;background:var(--bt-verde);"></span> Aprobada / Completada</span>
    <span class="d-inline-flex align-items-center gap-1"><span class="rounded-1 d-inline-block" style="width:14px;height:14px;background:var(--bt-naranjo);"></span> Por Aprobar / Pendiente</span>
  </div>
  <div class="text-center small fw-bold text-muted text-uppercase mb-1" style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px;">
    <div>Lun</div><div>Mar</div><div>Mié</div><div>Jue</div><div>Vie</div><div>Sáb</div><div>Dom</div>
  </div>
  <div id="cal-grilla" style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px;"></div>
  <div id="cal-detalle" class="d-none mt-3 p-3 rounded-4 bg-white border d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
    <div><strong id="cal-det-titulo" class="d-block"></strong><span id="cal-det-sub" class="small text-muted"></span></div>
    <a id="cal-det-link" href="#lista-reservas" class="btn btn-sm btn-bt-primary">Ir a la reserva</a>
  </div>
</section>

<!-- Listado -->
<div id="lista-reservas" class="d-flex flex-column gap-3">
  <?php if (empty($reservas)): ?>
    <div class="bt-glass p-5 text-center text-muted">No hay reservas en esta categoría.</div>
  <?php else: ?>
    <?php foreach ($reservas as $res):
        $est     = (int) $res['estado_id'];
        $esPend  = in_array($est, [9, 10], true);
        $esAprob = in_array($est, [11, 13], true);
        $borde   = $esAprob ? 'border-success' : ($esPend ? 'border-warning' : 'border-danger');
        $cliente = trim(($res['cli_nombre'] ?? 'Viajero') . ' ' . ($res['cli_apellidos'] ?? ''));
        $expiraRaw = $res['expira_en'] ?? null;
        if (empty($expiraRaw) && $est === 9 && ! empty($res['creado_en'])) {
            $expiraRaw = date('Y-m-d H:i:s', strtotime((string) $res['creado_en'] . ' +24 hours'));
        }
        $estrellasRes  = (int) ($res['resena_estrellas'] ?? 0);
        $comentarioRes = trim((string) ($res['resena_comentario'] ?? ''));
        $estadoResId   = (int) ($res['resena_estado_id'] ?? 0);
        $estadoResNom  = (string) ($res['resena_estado_nombre'] ?? '');
    ?>
      <article id="res-<?= esc($res['codigo']) ?>" class="bt-glass p-4 border-start border-5 <?= $borde ?>">
        <div class="row g-4 align-items-start">
          <div class="col-lg-8">
            <div class="d-flex flex-wrap gap-2 mb-2">
              <span class="badge bg-light text-dark border">Código: <?= esc($res['codigo']) ?></span>
              <span class="badge bg-light text-dark border"><?= esc($res['alojamiento']) ?></span>
              <span class="badge rounded-pill <?= $esAprob ? 'bg-success' : ($esPend ? 'bg-warning text-dark' : 'bg-danger') ?>"><?= esc($res['estado_nombre']) ?></span>
            </div>
            <h3 class="h4 fw-bold mb-1"><?= esc($cliente) ?></h3>
            <p class="small text-muted mb-3"><?= esc($res['cli_telefono'] ?? '-') ?> · <?= esc($res['cli_email'] ?? '-') ?> · <?= (int) $res['personas'] ?> personas</p>
            <div class="row g-2 p-3 rounded-3 bg-white bg-opacity-75 border small">
              <div class="col-4"><span class="text-muted d-block">Llegada</span><strong><?= date('d/m/Y', strtotime($res['fecha_inicio'])) ?></strong></div>
              <div class="col-4"><span class="text-muted d-block">Salida</span><strong><?= date('d/m/Y', strtotime($res['fecha_fin'])) ?></strong></div>
              <div class="col-4"><span class="text-muted d-block">Total</span><strong style="color:var(--bt-verde);">$<?= number_format((int) $res['monto_total'], 0, ',', '.') ?> CLP</strong></div>
            </div>

            <?php if ($est === 9 && ! empty($expiraRaw)):
                $tsExpira = strtotime((string) $expiraRaw);
                $restante = $tsExpira ? ($tsExpira - time()) : 0;
            ?>
              <div class="mt-2 px-3 py-2 rounded-3 border small <?= $restante > 0 ? 'bg-warning bg-opacity-10 border-warning text-dark' : 'bg-danger bg-opacity-10 border-danger text-danger' ?>">
                <?php if ($restante > 0): ?>
                  <strong>Plazo de pago:</strong> vence el <?= date('d/m/Y H:i', $tsExpira) ?> (quedan <?= (int) floor($restante / 3600) ?>h <?= (int) floor(($restante % 3600) / 60) ?>m)
                <?php else: ?>
                  <strong>Plazo de pago vencido</strong> (<?= date('d/m/Y H:i', $tsExpira) ?>)
                <?php endif; ?>
              </div>
            <?php endif; ?>

            <?php if ($estrellasRes > 0 || $comentarioRes !== ''): ?>
              <div class="mt-3 p-3 rounded-3 bg-white border">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                  <div class="d-flex align-items-center gap-2">
                    <strong class="small text-uppercase text-muted">Calificación del viajero:</strong>
                    <span class="fw-bold" style="color:#f59e0b;letter-spacing:1px;"><?= str_repeat('★', $estrellasRes) . str_repeat('☆', max(0, 5 - $estrellasRes)) ?></span>
                    <span class="small fw-bold text-dark">(<?= $estrellasRes ?>/5)</span>
                  </div>
                  <?php if ($estadoResNom !== ''): ?>
                    <span class="badge rounded-pill <?= $estadoResId === 21 ? 'bg-success' : ($estadoResId === 22 ? 'bg-danger' : 'bg-secondary') ?>"><?= esc($estadoResNom) ?></span>
                  <?php endif; ?>
                </div>
                <?php if ($comentarioRes !== ''): ?>
                  <p class="small mb-0 text-dark">“<?= esc($comentarioRes) ?>”</p>
                <?php else: ?>
                  <p class="small mb-0 text-muted fst-italic">El viajero no dejó comentario escrito.</p>
                <?php endif; ?>
              </div>
            <?php elseif ($est === 13): ?>
              <div class="mt-3 px-3 py-2 rounded-3 bg-light border small text-muted">Estadía completada · Aún sin calificación registrada por el viajero.</div>
            <?php endif; ?>
          </div>

          <div class="col-lg-4 d-flex flex-column gap-2">
            <?php if ($esPend): ?>
              <form method="post" action="<?= site_url('emprendedor/reservas/estado') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="codigo_reserva" value="<?= esc($res['codigo']) ?>">
                <input type="hidden" name="accion_reserva" value="aprobar">
                <button type="submit" class="btn btn-bt-primary w-100">✓ Aprobar Reserva</button>
              </form>
              <form method="post" action="<?= site_url('emprendedor/reservas/estado') ?>" data-confirmar="¿Rechazar la solicitud <?= esc($res['codigo'], 'attr') ?>?" data-confirmar-titulo="Rechazar solicitud" data-confirmar-ok="Rechazar" data-confirmar-peligro>
                <?= csrf_field() ?>
                <input type="hidden" name="codigo_reserva" value="<?= esc($res['codigo']) ?>">
                <input type="hidden" name="accion_reserva" value="rechazar">
                <button type="submit" class="btn btn-outline-danger w-100 fw-bold">Rechazar</button>
              </form>
            <?php elseif ($est === 11): ?>
              <form method="post" action="<?= site_url('emprendedor/reservas/estado') ?>" data-confirmar="¿Anular la reserva aprobada <?= esc($res['codigo'], 'attr') ?>? El viajero sera notificado." data-confirmar-titulo="Anular reserva aprobada" data-confirmar-ok="Anular reserva" data-confirmar-peligro>
                <?= csrf_field() ?>
                <input type="hidden" name="codigo_reserva" value="<?= esc($res['codigo']) ?>">
                <input type="hidden" name="accion_reserva" value="rechazar">
                <button type="submit" class="btn btn-outline-danger w-100 fw-bold">Cancelar Aprobación</button>
              </form>
            <?php elseif ($est === 13): ?>
              <div class="text-center small text-muted fw-semibold py-2">
                <i data-lucide="check-circle" style="width:16px;vertical-align:-3px"></i> Estadía completada
              </div>
            <?php else: ?>
              <form method="post" action="<?= site_url('emprendedor/reservas/estado') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="codigo_reserva" value="<?= esc($res['codigo']) ?>">
                <input type="hidden" name="accion_reserva" value="aprobar">
                <button type="submit" class="btn btn-outline-success w-100 fw-bold">Reconsiderar y Aprobar</button>
              </form>
            <?php endif; ?>
          </div>
        </div>
      </article>
    <?php endforeach; ?>

    <?php if (($paginas ?? 1) > 1): ?>
      <nav class="d-flex justify-content-center mt-4" aria-label="Paginación de reservas">
        <ul class="pagination mb-0">
          <li class="page-item <?= $pagina <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="?estado=<?= esc($filtro, 'url') ?>&page=<?= $pagina - 1 ?>">Anterior</a>
          </li>
          <?php for ($i = 1; $i <= $paginas; $i++): ?>
            <li class="page-item <?= $i === $pagina ? 'active' : '' ?>">
              <a class="page-link" href="?estado=<?= esc($filtro, 'url') ?>&page=<?= $i ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>
          <li class="page-item <?= $pagina >= $paginas ? 'disabled' : '' ?>">
            <a class="page-link" href="?estado=<?= esc($filtro, 'url') ?>&page=<?= $pagina + 1 ?>">Siguiente</a>
          </li>
        </ul>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script nonce="<?= csp_nonce() ?>">
  const eventos = <?= json_encode($eventos, JSON_UNESCAPED_UNICODE) ?>;
  const meses = ['Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'];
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
        const esAprob = ev.estado==='aprobada';
        btn.className='btn text-white text-start p-2 rounded-3 shadow-sm d-flex flex-column justify-content-between';
        btn.style.background = esAprob ? 'var(--bt-verde)' : 'var(--bt-naranjo)';
        btn.innerHTML=`<div class="d-flex justify-content-between w-100"><strong>${d}</strong><span class="badge bg-dark bg-opacity-25" style="font-size:9px;">${ev.tramo}</span></div><small class="text-truncate w-100 fw-bold" style="font-size:11px;">${ev.nombre_corto}</small>`;
        btn.onclick=()=>{ document.getElementById('cal-detalle').classList.remove('d-none');
          document.getElementById('cal-det-titulo').innerText=`${ev.alojamiento} · ${ev.cliente} (${esAprob?'Aprobada':'Por aprobar'})`;
          document.getElementById('cal-det-sub').innerText=`${ev.tramo} · ${ev.rango} · Código ${ev.codigo}`;
          document.getElementById('cal-det-link').href=`#res-${ev.codigo}`; };
      } else { btn.className='btn btn-light border text-start p-2 rounded-3'; btn.innerHTML=`<span class="fw-bold small">${d}</span>`; }
      grilla.appendChild(btn);
    }
    window.lucide && window.lucide.createIcons();
  }
  renderCal();
</script>
<?= $this->endSection() ?>
