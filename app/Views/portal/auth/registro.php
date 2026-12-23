<?= $this->extend('layouts/auth') ?>
<?= $this->section('contenido') ?>

<h1 class="h3 mb-1"><?= tt('Crear cuenta') ?></h1>
<p class="text-muted small mb-4"><?= tt('Regístrate gratis para ver las fotos de las experiencias.') ?></p>

<?php if (session('error')): ?>
    <div class="alert alert-danger"><i data-lucide="alert-triangle" style="width:16px;vertical-align:-3px"></i> <?= esc(session('error')) ?></div>
<?php endif; ?>

<form method="post" action="<?= site_url('registro') ?>" class="d-grid gap-3" enctype="multipart/form-data">
    <?= csrf_field() ?>
    <?php if (! empty($redirect)): ?><input type="hidden" name="redirect" value="<?= esc($redirect, 'attr') ?>"><?php endif; ?>
    <?php if (! empty($ref)): ?><input type="hidden" name="ref" value="<?= esc($ref, 'attr') ?>"><?php endif; ?>
    <div class="row g-2">
        <div class="col-6"><label class="form-label" for="nombre"><?= tt('Nombres') ?></label><input class="form-control" id="nombre" name="nombre" value="<?= esc(old('nombre'), 'attr') ?>" required autocomplete="given-name"></div>
        <div class="col-6"><label class="form-label" for="apellidos"><?= tt('Apellidos') ?></label><input class="form-control" id="apellidos" name="apellidos" value="<?= esc(old('apellidos'), 'attr') ?>" required autocomplete="family-name"></div>
    </div>
    <div>
        <label class="form-label" for="email"><?= tt('Correo') ?></label>
        <input class="form-control" id="email" name="email" type="email" value="<?= esc(old('email'), 'attr') ?>" required autocomplete="email">
    </div>
    <div class="row g-2">
        <div class="col-6"><label class="form-label" for="password"><?= tt('Contraseña') ?></label><input class="form-control" id="password" name="password" type="password" required minlength="8" autocomplete="new-password"></div>
        <div class="col-6"><label class="form-label" for="password2"><?= tt('Repetir') ?></label><input class="form-control" id="password2" name="password2" type="password" required minlength="8" autocomplete="new-password"></div>
    </div>
    <div class="row g-2">
        <div class="col-6">
            <label class="form-label" for="pais"><?= tt('País de origen') ?></label>
            <select class="form-select" id="pais" name="pais" required>
                <?php $paises = ['Chile', 'Argentina', 'Peru', 'Bolivia', 'Brasil', 'Colombia', 'Uruguay', 'Paraguay', 'Ecuador', 'Venezuela', 'Mexico', 'Espana', 'Estados Unidos', 'Otro']; $pSel = old('pais', 'Chile'); foreach ($paises as $p): ?>
                    <option value="<?= esc($p, 'attr') ?>" <?= $pSel === $p ? 'selected' : '' ?>><?= esc($p) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6"><label class="form-label" for="ciudad"><?= tt('Ciudad') ?> <span class="text-muted"><?= tt('(opcional)') ?></span></label><input class="form-control" id="ciudad" name="ciudad" value="<?= esc(old('ciudad'), 'attr') ?>" autocomplete="address-level2"></div>
    </div>
    <div class="row g-2">
        <div class="col-6"><label class="form-label" for="telefono"><?= tt('Teléfono') ?> <span class="text-muted"><?= tt('(opcional)') ?></span></label><input class="form-control" id="telefono" name="telefono" value="<?= esc(old('telefono'), 'attr') ?>" autocomplete="tel"></div>
        <div class="col-6"><label class="form-label" for="fecha_nacimiento"><?= tt('Nacimiento') ?> <span class="text-muted"><?= tt('(opcional)') ?></span></label><input class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" type="date" value="<?= esc(old('fecha_nacimiento'), 'attr') ?>"></div>
    </div>
    <div>
        <label class="form-label" for="foto"><?= tt('Fotografía de perfil') ?> <span class="text-muted"><?= tt('(opcional)') ?></span></label>
        <input class="form-control" id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp">
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" id="consentimiento" name="consentimiento" value="1" required>
        <label class="form-check-label small" for="consentimiento">
            <?= tt('Acepto la') ?> <a href="<?= site_url('privacidad') ?>" target="_blank"><?= tt('política de privacidad') ?></a> (Ley 19.628 / 21.719).
        </label>
    </div>
    <div class="form-check">
        <input class="form-check-input" type="checkbox" id="novedades" name="novedades" value="1" <?= old('novedades') ? 'checked' : '' ?>>
        <label class="form-check-label small" for="novedades"><?= tt('Quiero recibir novedades y ofertas por correo.') ?></label>
    </div>
    <button class="btn btn-biotour btn-lg" type="submit"><?= tt('Crear cuenta') ?></button>
</form>

<?php if (! empty($googleActivo) || ! empty($facebookActivo)): ?>
    <div class="bt-auth__o my-3"><span><?= tt('o regístrate con') ?></span></div>
    <div class="d-flex gap-2">
        <?php if (! empty($googleActivo)): ?>
            <a class="btn btn-outline-biotour btn-lg flex-fill" href="<?= site_url('auth/google') ?>"><i class="fa-brands fa-google"></i> Google</a>
        <?php endif; ?>
        <?php if (! empty($facebookActivo)): ?>
            <a class="btn btn-outline-biotour btn-lg flex-fill" href="<?= site_url('auth/facebook') ?>"><i class="fa-brands fa-facebook-f"></i> Facebook</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<p class="text-center mt-4 small mb-0"><?= tt('¿Ya tienes cuenta?') ?> <a class="fw-semibold" href="<?= site_url('login') ?>"><?= tt('Inicia sesión') ?></a></p>

<?= $this->endSection() ?>
