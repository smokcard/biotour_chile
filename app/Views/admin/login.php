<?= $this->extend('layouts/auth') ?>

<?= $this->section('head') ?>
<link rel="manifest" href="<?= site_url('admin/manifest.webmanifest') ?>">
<link rel="apple-touch-icon" href="<?= base_url('assets/pwa/icono-180.png') ?>">
<meta name="apple-mobile-web-app-capable" content="yes">
<meta name="mobile-web-app-capable" content="yes">
<?= $this->endSection() ?>

<?= $this->section('contenido') ?>

<h1 class="h3 mb-1">Panel de administración</h1>
<p class="text-muted small mb-4">Ingresa con tu cuenta de BioTour Gestión.</p>

<?php if (session('error')): ?>
    <div class="alert alert-danger"><i data-lucide="alert-triangle" style="width:16px;vertical-align:-3px"></i> <?= esc(session('error')) ?></div>
<?php endif; ?>
<?php if (session('exito')): ?>
    <div class="alert alert-success"><i data-lucide="check-circle" style="width:16px;vertical-align:-3px"></i> <?= esc(session('exito')) ?></div>
<?php endif; ?>

<form method="post" action="<?= site_url('admin/login') ?>" class="d-grid gap-3">
    <?= csrf_field() ?>
    <input type="hidden" name="redirect" value="<?= esc($redirect, 'attr') ?>">
    <div>
        <label class="form-label" for="email">Correo</label>
        <input class="form-control form-control-lg" id="email" name="email" type="email" value="<?= esc(old('email'), 'attr') ?>" required autocomplete="email" placeholder="tucorreo@ejemplo.cl">
    </div>
    <div>
        <label class="form-label" for="password">Contraseña</label>
        <input class="form-control form-control-lg" id="password" name="password" type="password" required autocomplete="current-password" placeholder="Tu contraseña">
    </div>
    <button class="btn btn-biotour btn-lg" type="submit">Ingresar</button>
</form>

<?= $this->endSection() ?>
