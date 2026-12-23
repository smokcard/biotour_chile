<?= $this->extend('layouts/auth') ?>
<?= $this->section('contenido') ?>

<h1 class="h3 mb-1"><?= tt('Iniciar sesión') ?></h1>
<p class="text-muted small mb-4"><?= tt('Accede para ver las fotos de las experiencias y reservar.') ?></p>

<?php if (session('error')): ?>
    <div class="alert alert-danger"><i data-lucide="alert-triangle" style="width:16px;vertical-align:-3px"></i> <?= esc(session('error')) ?></div>
<?php endif; ?>
<?php if (session('exito')): ?>
    <div class="alert alert-success"><i data-lucide="check-circle" style="width:16px;vertical-align:-3px"></i> <?= esc(session('exito')) ?></div>
<?php endif; ?>

<form method="post" action="<?= site_url('login') ?>" class="d-grid gap-3">
    <?= csrf_field() ?>
    <?php if (! empty($redirect)): ?><input type="hidden" name="redirect" value="<?= esc($redirect, 'attr') ?>"><?php endif; ?>
    <div>
        <label class="form-label" for="email"><?= tt('Correo') ?></label>
        <input class="form-control form-control-lg" id="email" name="email" type="email" value="<?= esc(old('email'), 'attr') ?>" required autocomplete="email" placeholder="tucorreo@ejemplo.cl">
    </div>
    <div>
        <label class="form-label" for="password"><?= tt('Contraseña') ?></label>
        <input class="form-control form-control-lg" id="password" name="password" type="password" required autocomplete="current-password" placeholder="<?= esc(tt('Tu contraseña'), 'attr') ?>">
    </div>
    <button class="btn btn-biotour btn-lg" type="submit"><?= tt('Entrar') ?></button>
</form>

<?php if (! empty($googleActivo) || ! empty($facebookActivo)): ?>
    <div class="bt-auth__o my-3"><span><?= tt('o continúa con') ?></span></div>
    <div class="d-flex gap-2">
        <?php $redir = ! empty($redirect) ? '?redirect=' . rawurlencode($redirect) : ''; ?>
        <?php if (! empty($googleActivo)): ?>
            <a class="btn btn-outline-biotour btn-lg flex-fill" href="<?= site_url('auth/google') . $redir ?>"><i class="fa-brands fa-google"></i> Google</a>
        <?php endif; ?>
        <?php if (! empty($facebookActivo)): ?>
            <a class="btn btn-outline-biotour btn-lg flex-fill" href="<?= site_url('auth/facebook') . $redir ?>"><i class="fa-brands fa-facebook-f"></i> Facebook</a>
        <?php endif; ?>
    </div>
<?php endif; ?>

<div class="d-flex justify-content-between align-items-center mt-4 small">
    <a href="<?= site_url('recuperar') ?>"><?= tt('¿Olvidaste tu contraseña?') ?></a>
    <a class="fw-semibold" href="<?= site_url('registro') ?>"><?= tt('Crear cuenta') ?></a>
</div>

<?= $this->endSection() ?>
