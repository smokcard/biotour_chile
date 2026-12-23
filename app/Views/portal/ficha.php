<?= $this->extend('layouts/portal') ?>

<?= $this->section('head') ?>
<link rel="stylesheet" href="<?= base_url('assets/vendor/leaflet/leaflet.css') ?>">
<?= $this->endSection() ?>

<?= $this->section('contenido') ?>
<?php
$cfg = config('Biotour');
$soloReg = $cfg->imagenesSoloRegistrados && ! autenticado();
$media = $oferta['media'] ?? [];

// Textos en el idioma activo (fallback al español).
$oid        = (int) ($oferta['id'] ?? 0);
$tNombre    = t_contenido('oferta', $oid, 'nombre', $oferta['nombre'] ?? '');
$tDescrip   = t_contenido('oferta', $oid, 'descripcion', $oferta['descripcion'] ?? '');
$tComuna    = t_contenido('comuna', (int) ($oferta['comuna_id'] ?? 0), 'nombre', $oferta['comuna'] ?? '');
$tCategoria = t_contenido('categoria', (int) ($oferta['categoria_id'] ?? 0), 'nombre', $oferta['categoria'] ?? '');
?>
<section class="bt-seccion-sm">
    <div class="bt-contenedor">
        <nav aria-label="Migas de pan" class="small mb-2 text-muted">
            <a href="<?= site_url('/') ?>"><?= tt('Inicio') ?></a> /
            <a href="<?= site_url('comunas/' . $oferta['comuna_slug']) ?>"><?= esc($tComuna) ?></a> /
            <span><?= esc($tNombre) ?></span>
        </nav>

        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
            <div>
                <h1 class="mb-1"><?= esc($tNombre) ?></h1>
                <p class="text-muted mb-0">
                    <i data-lucide="map-pin" style="width:16px" aria-hidden="true"></i> <?= esc($tComuna) ?>
                    · <span class="badge text-bg-light"><?= esc($tCategoria) ?></span>
                    <?php if (! empty($oferta['rating'])): ?>
                        <?php $rango = rango_calificacion((float) $oferta['rating']['promedio']); ?>
                        · <span class="bt-estrellas"><i data-lucide="star" style="width:14px"></i> <?= esc($oferta['rating']['promedio']) ?> (<?= (int) $oferta['rating']['total'] ?>)</span>
                        <span class="bt-rango bt-rango--<?= esc($rango['clase'], 'attr') ?>"><?= esc(tt($rango['label'])) ?></span>
                    <?php else: ?>
                        · <span class="bt-rango bt-rango--nuevo"><?= tt('Nuevo en BioTour') ?></span>
                    <?php endif; ?>
                </p>
            </div>
        </div>

        <!-- Galeria -->
        <div class="rounded-4 overflow-hidden mb-4" style="aspect-ratio:16/7; position:relative; background:linear-gradient(135deg,#2f4a2b,#6b7a3a)">
            <?php if (! empty($media)): ?>
                <?php // Anonimo: el controlador Media sirve automaticamente la variante difuminada. ?>
                <img src="<?= esc(site_url('media/ofertas/' . basename($media[0]['ruta'])), 'attr') ?>" alt="Foto de <?= esc($oferta['nombre'], 'attr') ?>" style="width:100%;height:100%;object-fit:cover" data-img-fallback="hide">
            <?php endif; ?>
            <?php if ($soloReg): ?>
                <div class="bt-oferta__bloqueada">
                    <div>
                        <i data-lucide="lock" class="bt-oferta__candado" aria-hidden="true"></i>
                        <small><?= tt('Registrate gratis para ver las fotos') ?></small>
                        <div class="mt-2"><a class="btn btn-biotour btn-sm" href="<?= site_url('registro') ?>"><?= tt('Crear cuenta') ?></a></div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="row g-4">
            <div class="col-12 col-lg-8">
                <h2 class="h4"><?= tt('Sobre esta experiencia') ?></h2>
                <p class="texto-largo"><?= nl2br(esc($tDescrip)) ?></p>

                <h2 class="h5 mt-4"><?= tt('Servicios') ?></h2>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach (($oferta['etiquetas'] ?? []) as $et): ?>
                        <span class="chip"><i data-lucide="check" style="width:14px"></i> <?= esc(tt($et['nombre'])) ?></span>
                    <?php endforeach; ?>
                    <?php if (empty($oferta['etiquetas'])): ?><span class="text-muted"><?= tt('Sin servicios listados.') ?></span><?php endif; ?>
                </div>

                <h2 class="h5 mt-4"><?= tt('Ubicación aproximada') ?></h2>
                <?php if (! empty($oferta['latitud'])): ?>
                    <div id="mapa" style="height:320px" class="rounded-4 overflow-hidden" data-lat="<?= esc($oferta['latitud'], 'attr') ?>" data-lng="<?= esc($oferta['longitud'], 'attr') ?>" data-nombre="<?= esc($oferta['nombre'], 'attr') ?>"></div>
                <?php endif; ?>
                <p class="small text-muted mt-2"><i data-lucide="info" style="width:14px"></i> <?= tt('La ubicacion exacta se revela al confirmar y pagar la reserva.') ?></p>
                <?php $zona = trim(($oferta['comuna'] ?? '') . ', Región del Biobío, Chile'); ?>
                <a class="btn btn-sm btn-outline-success mt-1" target="_blank" rel="noopener"
                   href="https://www.google.com/maps/search/?api=1&query=<?= esc(rawurlencode($zona), 'attr') ?>">
                    <i data-lucide="map" style="width:15px;vertical-align:-2px"></i> <?= tt('Ver la zona en Google Maps') ?>
                </a>
            </div>

            <aside class="col-12 col-lg-4">
                <div class="admin__panel position-lg-sticky" style="top:90px">
                    <p class="bt-oferta__precio fs-4 mb-1"><?= precio((int) $oferta['precio_base']) ?> <small>/ <?= esc(tt($oferta['unidad_precio'])) ?></small></p>
                    <p class="text-muted small mb-3"><i data-lucide="users" style="width:14px"></i> <?= tt('Hasta') ?> <?= (int) $oferta['capacidad'] ?> <?= tt('personas') ?></p>

                    <?php $disp = ! isset($oferta['disponible']) || (int) $oferta['disponible'] === 1; ?>
                    <?php if ($disp): ?>
                        <form method="post" action="<?= site_url('carrito/agregar') ?>" class="mb-2">
                            <?= csrf_field() ?>
                            <input type="hidden" name="oferta_id" value="<?= (int) $oferta['id'] ?>">
                            <button class="btn btn-biotour w-100" type="submit"><i data-lucide="shopping-cart" style="width:16px" aria-hidden="true"></i> <?= tt('Agregar al carrito') ?></button>
                        </form>
                        <a class="btn btn-outline-biotour w-100 mb-2" href="<?= esc($urlReservar, 'attr') ?>"><?= tt('Reservar ahora') ?></a>
                    <?php else: ?>
                        <div class="alert alert-secondary d-flex align-items-center gap-2 mb-2"><i data-lucide="calendar-x" style="width:16px" aria-hidden="true"></i> <span><?= tt('No disponible por ahora. Consúltanos por WhatsApp.') ?></span></div>
                    <?php endif; ?>
                    <a class="btn btn-outline-biotour w-100" href="<?= esc(wa_link('Hola BioTour, me interesa: ' . $oferta['nombre']), 'attr') ?>" target="_blank" rel="noopener">
                        <i class="fa-brands fa-whatsapp"></i> <?= tt('Consultar por WhatsApp') ?>
                    </a>

                    <hr>
                    <?php $pol = politica_cancelacion($oferta['politica_cancelacion'] ?? 'flexible'); ?>
                    <div class="bt-politica">
                        <p class="small fw-semibold mb-1"><i data-lucide="calendar-clock" style="width:15px;vertical-align:-3px"></i>
                            <?= tt('Política de cancelación:') ?> <span style="color:var(--bt-verde-nativo)"><?= esc(tt($pol['nombre'])) ?></span></p>
                        <p class="small text-muted mb-0"><?= esc(tt($pol['resumen'])) ?></p>
                        <div class="bt-politica__tramos">
                            <?php foreach ($pol['tramos'] as [$anticipacion, $devolucion]): ?>
                                <div class="bt-politica__tramo"><span><?= esc($anticipacion) ?></span> <b><?= esc($devolucion) ?></b></div>
                            <?php endforeach; ?>
                        </div>
                        <p class="small text-muted mb-0 mt-2"><?= tt('Los plazos se calculan desde el inicio del servicio.') ?>
                            <a href="<?= site_url('terminos/viajeros') ?>" target="_blank" rel="noopener"><?= tt('Ver condiciones') ?></a>.</p>
                    </div>

                    <hr>
                    <?php if ($contactoVisible): ?>
                        <p class="small mb-1"><strong><?= tt('Contacto directo:') ?></strong></p>
                        <p class="small mb-0"><?= esc($oferta['direccion_exacta'] ?? '') ?></p>
                    <?php else: ?>
                        <p class="small text-muted mb-2"><i data-lucide="lock" style="width:14px"></i> <?= tt('El contacto y la direccion exacta de la pyme se muestran una vez confirmada y pagada la reserva.') ?></p>
                        <p class="small text-muted mb-0"><i data-lucide="shield-check" style="width:14px"></i> El pago lo coordinas directo con la pyme. Al reservar te entregamos una <strong>palabra clave de confirmación</strong> para validar tu llegada de forma segura.</p>
                    <?php endif; ?>

                    <hr>
                    <p class="small fw-semibold mb-2"><?= tt('Compartir esta experiencia') ?></p>
                    <div class="d-flex gap-2">
                        <a class="btn btn-sm btn-outline-biotour flex-grow-1" target="_blank" rel="noopener"
                           href="<?= esc(wa_link(($oferta['nombre'] ?? 'Mira esta experiencia en BioTour') . ' ' . current_url()), 'attr') ?>">
                            <i class="fa-brands fa-whatsapp"></i> WhatsApp
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-biotour flex-grow-1" id="btnCopiar" data-url="<?= esc(current_url(), 'attr') ?>">
                            <i data-lucide="link" style="width:14px"></i> <span id="btnCopiarTxt"><?= tt('Copiar enlace') ?></span>
                        </button>
                    </div>
                </div>
            </aside>
        </div>

        <!-- Recomendaciones EN ESTE LUGAR (misma comuna) -->
        <?php if (! empty($experienciasCerca)): ?>
            <h2 class="h4 mt-5 mb-3">
                <i data-lucide="compass" style="width:22px;vertical-align:-3px" aria-hidden="true"></i>
                <?= tt('Experiencias cerca en') ?> <?= esc($tComuna) ?>
            </h2>
            <div class="bt-grilla">
                <?php foreach ($experienciasCerca as $rel): ?>
                    <?= view('components/tarjeta_oferta', ['oferta' => $rel]) ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (! empty($gastronomiaCerca)): ?>
            <h2 class="h4 mt-5 mb-3">
                <i data-lucide="utensils" style="width:22px;vertical-align:-3px" aria-hidden="true"></i>
                <?= tt('Gastronomía cerca en') ?> <?= esc($tComuna) ?>
            </h2>
            <div class="bt-grilla">
                <?php foreach ($gastronomiaCerca as $rel): ?>
                    <?= view('components/tarjeta_oferta', ['oferta' => $rel]) ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <h2 class="h4 mt-5"><?= tt('Reseñas') ?></h2>
        <?php if (empty($oferta['rating'])): ?>
            <p class="text-muted"><span class="bt-rango bt-rango--nuevo"><?= tt('Nuevo en BioTour') ?></span> · <?= tt('esta experiencia aún no tiene reseñas verificadas.') ?></p>
        <?php else: ?>
            <?php $rango = rango_calificacion((float) $oferta['rating']['promedio']); ?>
            <p class="mb-3"><span class="bt-estrellas fs-5"><i data-lucide="star"></i> <?= esc($oferta['rating']['promedio']) ?></span> <?= tt('sobre 5') ?>
                <span class="bt-rango bt-rango--<?= esc($rango['clase'], 'attr') ?>"><?= esc(tt($rango['label'])) ?></span>
                · <?= (int) $oferta['rating']['total'] ?> <?= tt('resena(s)') ?></p>
            <div class="row g-3">
                <?php foreach (($resenas ?? []) as $r): ?>
                    <div class="col-12 col-md-6">
                        <div class="bt-panel h-100">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <strong><?= esc($r['autor']) ?></strong>
                                <span class="bt-estrellas" aria-label="<?= (int) $r['estrellas'] ?> de 5 estrellas"><?= str_repeat('★', (int) $r['estrellas']) . str_repeat('☆', 5 - (int) $r['estrellas']) ?></span>
                            </div>
                            <p class="mb-0 text-muted"><?= esc($r['comentario']) ?></p>
                            <?php if (! empty($r['fotos'])): ?>
                                <div class="d-flex flex-wrap gap-2 mt-2">
                                    <?php foreach ($r['fotos'] as $foto): ?>
                                        <a href="<?= esc(avatar_url($foto), 'attr') ?>" target="_blank" rel="noopener">
                                            <img src="<?= esc(avatar_url($foto), 'attr') ?>" alt="Foto de la reseña" class="rounded-3" style="width:72px;height:72px;object-fit:cover" loading="lazy" data-img-fallback="hide">
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <?php if (! empty($r['respuesta'])): ?>
                                <div class="mt-2 ps-3" style="border-left: 3px solid var(--bt-verde);">
                                    <div class="small fw-bold" style="color:var(--bt-verde)"><?= tt('Respuesta del anfitrión') ?></div>
                                    <p class="mb-0 small text-muted"><?= esc($r['respuesta']) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/vendor/leaflet/leaflet.js') ?>"></script>
<script nonce="<?= csp_nonce() ?>">
(function () {
    var el = document.getElementById('mapa');
    if (!el || !window.L) return;
    var lat = parseFloat(el.dataset.lat), lng = parseFloat(el.dataset.lng);
    var map = L.map(el, { scrollWheelZoom: false }).setView([lat, lng], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap', maxZoom: 17
    }).addTo(map);
    L.circle([lat, lng], { radius: 1500, color: '#4d6d48', fillColor: '#4d6d48', fillOpacity: 0.15 }).addTo(map)
        .bindPopup(el.dataset.nombre + ' (ubicacion aproximada)');

    // Corrige el "mapa gris": recalcula el tamano cuando el contenedor ya tiene
    // su medida real (tras carga, fuentes, layout) y al mostrarse/redimensionar.
    var fix = function () { map.invalidateSize(); };
    setTimeout(fix, 250);
    window.addEventListener('load', fix);
    window.addEventListener('resize', fix);
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entradas) {
            entradas.forEach(function (e) { if (e.isIntersecting) { fix(); } });
        });
        io.observe(el);
    }
})();

// Copiar enlace de la ficha
(function () {
    var b = document.getElementById('btnCopiar');
    if (!b) return;
    b.addEventListener('click', function () {
        var url = b.getAttribute('data-url');
        var ok = function () {
            var t = document.getElementById('btnCopiarTxt');
            if (t) { var o = t.textContent; t.textContent = '¡Copiado!'; setTimeout(function () { t.textContent = o; }, 1800); }
        };
        if (navigator.clipboard && navigator.clipboard.writeText) {
            navigator.clipboard.writeText(url).then(ok).catch(function () { prompt('Copia el enlace:', url); });
        } else {
            prompt('Copia el enlace:', url);
        }
    });
})();
</script>
<?= $this->endSection() ?>
