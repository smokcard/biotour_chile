<?= $this->extend('layouts/auth') ?>
<?= $this->section('contenido') ?>

<h1 class="h3 mb-1"><?= tt('Recuperar contraseña') ?></h1>
<p class="text-muted small mb-4"><?= tt('Te enviaremos instrucciones a tu correo para crear una nueva.') ?></p>

<?php if (session('exito')): ?>
    <div class="alert alert-success"><i data-lucide="check-circle" style="width:16px;vertical-align:-3px"></i> <?= esc(session('exito')) ?></div>
<?php endif; ?>

<form method="post" action="<?= site_url('recuperar') ?>" class="d-grid gap-3">
    <?= csrf_field() ?>
    <div>
        <label class="form-label" for="email"><?= tt('Correo') ?></label>
        <input class="form-control form-control-lg" id="email" name="email" type="email" required autocomplete="email" placeholder="tucorreo@ejemplo.cl">
    </div>
    <button class="btn btn-biotour btn-lg" type="submit"><?= tt('Enviar instrucciones') ?></button>
</form>

<p class="small text-muted mt-3 mb-0"><i data-lucide="info" style="width:14px;vertical-align:-2px"></i> <?= tt('Revisa tu bandeja de entrada y la carpeta de correo no deseado.') ?></p>

<div class="mt-4 small"><a href="<?= site_url('login') ?>">← <?= tt('Volver a iniciar sesión') ?></a></div>

<?= $this->endSection() ?>
