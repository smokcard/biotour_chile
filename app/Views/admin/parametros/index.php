<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<?php $val = static fn ($clave) => array_values(array_filter($parametros, static fn ($p) => $p['clave'] === $clave))[0]['valor'] ?? ''; ?>
<div class="admin__panel" style="max-width:640px">
    <p class="small text-muted">Define los plazos de pago y validación, y el porcentaje de comisión vigente.</p>
    <form method="post" action="<?= site_url('admin/parametros') ?>" class="d-grid gap-3">
        <?= csrf_field() ?>
        <div>
            <label class="form-label" for="plazo_pago_horas">Plazo de pago (horas)</label>
            <input class="form-control" id="plazo_pago_horas" name="plazo_pago_horas" type="number" min="1" value="<?= esc($val('plazo_pago_horas'), 'attr') ?>">
        </div>
        <div>
            <label class="form-label" for="cooldown_pyme_horas">Enfriamiento con la misma pyme (horas)</label>
            <input class="form-control" id="cooldown_pyme_horas" name="cooldown_pyme_horas" type="number" min="0" value="<?= esc($val('cooldown_pyme_horas'), 'attr') ?>">
            <div class="form-text">Tiempo para volver a reservar con la misma pyme.</div>
        </div>
        <div>
            <label class="form-label" for="plazo_validacion_horas">Plazo de validación de la pyme (horas)</label>
            <input class="form-control" id="plazo_validacion_horas" name="plazo_validacion_horas" type="number" min="1" value="<?= esc($val('plazo_validacion_horas'), 'attr') ?>">
        </div>
        <div>
            <label class="form-label" for="validacion_horario">Horario de validación de comprobantes</label>
            <input class="form-control" id="validacion_horario" name="validacion_horario" value="<?= esc($val('validacion_horario'), 'attr') ?>" placeholder="Ej: Lunes a viernes de 9:00 a 18:00 h">
            <div class="form-text">Se muestra al viajero en el resumen de pago. Los comprobantes enviados fuera de este horario quedan en revisión.</div>
        </div>
        <div>
            <label class="form-label" for="trial_dias">Dias de prueba gratis (nuevas pymes)</label>
            <input class="form-control" id="trial_dias" name="trial_dias" type="number" min="0" max="365" value="<?= esc($val('trial_dias') ?: '14', 'attr') ?>">
            <div class="form-text">Se aplica al crear la pyme. 0 = sin prueba.</div>
        </div>
        <!-- Comision oculta: el modelo es por planes, sin comisiones.
        <div>
            <label class="form-label" for="porcentaje_comision">Porcentaje de comision (%)</label>
            <input class="form-control" id="porcentaje_comision" name="porcentaje_comision" type="number" min="0" max="100" step="0.1" value="<?= esc($val('porcentaje_comision'), 'attr') ?>">
        </div>
        -->
        <button class="btn btn-biotour" type="submit">Guardar parametros</button>
    </form>
</div>

<div class="admin__panel mt-3" style="max-width:640px">
    <h2 class="h6 d-flex align-items-center gap-2"><i data-lucide="megaphone" style="width:18px"></i> Aviso destacado del portal</h2>
    <p class="small text-muted">Barra de anuncio en la parte superior del sitio. Esta <strong>apagada</strong> por defecto; actívala solo cuando haya algo que comunicar (promociones, novedades).</p>
    <form method="post" action="<?= site_url('admin/parametros') ?>" class="d-grid gap-3">
        <?= csrf_field() ?>
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="aviso_activo" name="aviso_activo" value="1" <?= $val('aviso_activo') === '1' ? 'checked' : '' ?>>
            <label class="form-check-label" for="aviso_activo">Mostrar el aviso en el portal</label>
        </div>
        <div>
            <label class="form-label" for="aviso_texto">Texto del aviso</label>
            <textarea class="form-control" id="aviso_texto" name="aviso_texto" rows="2" maxlength="220"><?= esc($val('aviso_texto')) ?></textarea>
        </div>
        <div class="row g-2">
            <div class="col-12 col-sm-6">
                <label class="form-label" for="aviso_enlace_texto">Texto del enlace (opcional)</label>
                <input class="form-control" id="aviso_enlace_texto" name="aviso_enlace_texto" value="<?= esc($val('aviso_enlace_texto'), 'attr') ?>">
            </div>
            <div class="col-12 col-sm-6">
                <label class="form-label" for="aviso_enlace_url">Ruta del enlace (ej: buscar, planes)</label>
                <input class="form-control" id="aviso_enlace_url" name="aviso_enlace_url" value="<?= esc($val('aviso_enlace_url'), 'attr') ?>">
            </div>
        </div>
        <button class="btn btn-biotour" type="submit">Guardar aviso</button>
    </form>
</div>

<div class="admin__panel mt-3" style="max-width:640px">
    <h2 class="h6 d-flex align-items-center gap-2"><i data-lucide="share-2" style="width:18px"></i> Contacto y redes sociales</h2>
    <p class="small text-muted">Se muestran en el pie y en los botones de contacto. <strong>Si una red queda vacia, se oculta</strong> del sitio.</p>
    <form method="post" action="<?= site_url('admin/parametros') ?>" class="d-grid gap-3">
        <?= csrf_field() ?>
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label" for="contacto_whatsapp">WhatsApp <span class="text-muted">(solo numeros, con codigo pais)</span></label>
                <input class="form-control" id="contacto_whatsapp" name="contacto_whatsapp" inputmode="numeric"
                       value="<?= esc($val('contacto_whatsapp'), 'attr') ?>" placeholder="56993055993">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="contacto_email">Correo de contacto</label>
                <input class="form-control" id="contacto_email" name="contacto_email" type="email"
                       value="<?= esc($val('contacto_email'), 'attr') ?>" placeholder="contacto@biotour.cl">
            </div>
        </div>
        <hr class="my-1">
        <?php
        $redes = [
            ['red_instagram', 'Instagram', 'fa-instagram', 'https://instagram.com/tu_cuenta'],
            ['red_tiktok', 'TikTok', 'fa-tiktok', 'https://tiktok.com/@tu_cuenta'],
            ['red_facebook', 'Facebook', 'fa-facebook', 'https://facebook.com/tu_pagina'],
            ['red_youtube', 'YouTube', 'fa-youtube', 'https://youtube.com/@tu_canal'],
            ['red_x', 'X (Twitter)', 'fa-x-twitter', 'https://x.com/tu_cuenta'],
        ];
        foreach ($redes as [$clave, $nombre, $icono, $ph]): ?>
            <div>
                <label class="form-label d-flex align-items-center gap-2" for="<?= $clave ?>">
                    <i class="fa-brands <?= $icono ?>" aria-hidden="true"></i> <?= esc($nombre) ?>
                </label>
                <input class="form-control" id="<?= $clave ?>" name="<?= $clave ?>" type="url"
                       value="<?= esc($val($clave), 'attr') ?>" placeholder="<?= esc($ph, 'attr') ?>">
            </div>
        <?php endforeach; ?>
        <button class="btn btn-biotour" type="submit">Guardar contacto y redes</button>
    </form>
</div>
<?= $this->endSection() ?>
