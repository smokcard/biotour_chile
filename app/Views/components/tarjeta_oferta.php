<?php
/**
 * Tarjeta de oferta reutilizable.
 * @var array $oferta  (con comuna, categoria, precio_base, unidad_precio, media_principal, rating)
 */
$cfg      = config('Biotour');
$soloReg  = $cfg->imagenesSoloRegistrados && ! autenticado();
$media    = $oferta['media_principal'] ?? null;
$urlFicha = site_url('ofertas/' . $oferta['slug']);

// Textos en el idioma activo (fallback al español).
$oid        = (int) ($oferta['id'] ?? 0);
$tNombre    = t_contenido('oferta', $oid, 'nombre', $oferta['nombre'] ?? '');
$tDescrip   = t_contenido('oferta', $oid, 'descripcion', $oferta['descripcion'] ?? '');
$tCategoria = t_contenido('categoria', (int) ($oferta['categoria_id'] ?? 0), 'nombre', $oferta['categoria'] ?? '');
$tComuna    = t_contenido('comuna', (int) ($oferta['comuna_id'] ?? 0), 'nombre', $oferta['comuna'] ?? '');
?>
<article class="bt-oferta aparece">
    <div class="bt-oferta__media">
        <?php if ($media): ?>
            <?php // Anonimo: el controlador Media sirve automaticamente la variante difuminada. ?>
            <img src="<?= esc(site_url('media/ofertas/' . basename($media['ruta'])), 'attr') ?>"
                 alt="Foto de <?= esc($tNombre, 'attr') ?>" loading="lazy"
                 data-img-fallback="hide-grad">
        <?php else: ?>
            <div class="w-100 h-100" style="background:linear-gradient(135deg,#2f4a2b,#6b7a3a)"></div>
        <?php endif; ?>

        <?php if ($soloReg): ?>
            <div class="bt-oferta__bloqueada">
                <div>
                    <i data-lucide="lock" class="bt-oferta__candado" aria-hidden="true"></i>
                    <small><?= tt('Registrate gratis para ver las fotos') ?></small>
                </div>
            </div>
        <?php endif; ?>

        <?php if (autenticado() && es_rol('viajero') && ! empty($oferta['id'])): ?>
            <button type="button" class="bt-fav" data-oferta="<?= (int) $oferta['id'] ?>" aria-pressed="false"
                    data-fav-add="<?= esc(tt('Guardar en favoritos'), 'attr') ?>" data-fav-remove="<?= esc(tt('Quitar de favoritos'), 'attr') ?>"
                    aria-label="<?= esc(tt('Guardar en favoritos'), 'attr') ?>" title="<?= esc(tt('Guardar en favoritos'), 'attr') ?>">
                <i data-lucide="heart" aria-hidden="true"></i>
            </button>
        <?php endif; ?>

        <span class="bt-badge-oferta position-absolute" style="left:.6rem; bottom:.6rem;"><?= esc($tCategoria) ?></span>

        <?php if (isset($oferta['disponible']) && (int) $oferta['disponible'] === 0): ?>
            <span class="bt-badge-nodisp position-absolute" style="right:.6rem; top:.6rem;"><i data-lucide="calendar-x" style="width:13px" aria-hidden="true"></i> <?= tt('No disponible') ?></span>
        <?php endif; ?>
    </div>

    <div class="bt-oferta__cuerpo">
        <div class="d-flex justify-content-between align-items-start gap-2">
            <h3 class="bt-oferta__titulo"><a class="text-decoration-none text-reset stretched-link" href="<?= esc($urlFicha, 'attr') ?>"><?= esc($tNombre) ?></a></h3>
            <?php if (! empty($oferta['rating'])): ?>
                <span class="bt-estrellas text-nowrap"><i data-lucide="star" style="width:14px" aria-hidden="true"></i> <?= esc($oferta['rating']['promedio']) ?> <span class="text-muted">(<?= (int) $oferta['rating']['total'] ?>)</span></span>
            <?php else: ?>
                <span class="bt-rango bt-rango--nuevo text-nowrap"><?= tt('Nuevo') ?></span>
            <?php endif; ?>
        </div>
        <p class="bt-oferta__meta mb-1"><i data-lucide="map-pin" style="width:14px" aria-hidden="true"></i> <?= esc($tComuna) ?></p>
        <p class="bt-oferta__meta lineas-2 mb-2"><?= esc(recorta($tDescrip, 90)) ?></p>
        <p class="bt-oferta__precio mb-0"><?= precio((int) $oferta['precio_base']) ?> <small>/ <?= esc(tt($oferta['unidad_precio'])) ?></small></p>
    </div>
</article>
