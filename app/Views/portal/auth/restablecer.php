<?= $this->extend('layouts/auth') ?>
<?= $this->section('contenido') ?>

<h1 class="h3 mb-1"><?= tt('Nueva contraseña') ?></h1>
<p class="text-muted small mb-4"><?= tt('Elige una contraseña de al menos 8 caracteres.') ?></p>

<?php if (session('error')): ?>
    <div class="alert alert-danger"><i data-lucide="alert-triangle" style="width:16px;vertical-align:-3px"></i> <?= esc(session('error')) ?></div>
<?php endif; ?>

<form method="post" action="<?= site_url('restablecer/' . $token) ?>" class="d-grid gap-3">
    <?= csrf_field() ?>
    <div><label class="form-label" for="password"><?= tt('Contraseña') ?></label><input class="form-control form-control-lg" id="password" name="password" type="password" minlength="8" required autocomplete="new-password"></div>
    <div><label class="form-label" for="password2"><?= tt('Repetir') ?></label><input class="form-control form-control-lg" id="password2" name="password2" type="password" minlength="8" required autocomplete="new-password"></div>
    <button class="btn btn-biotour btn-lg" type="submit"><?= tt('Guardar contraseña') ?></button>
</form>

<div class="mt-4 small"><a href="<?= site_url('login') ?>">← <?= tt('Volver a iniciar sesión') ?></a></div>

<?= $this->endSection() ?>
