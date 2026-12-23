<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>
<section class="bt-seccion-sm">
    <div class="bt-contenedor texto-largo">
        <h1 class="h3"><?= tt('Política de privacidad') ?></h1>
        <p class="text-muted small"><?= tt('Version') ?> <?= esc(\App\Models\ConsentimientoModel::VERSION_VIGENTE) ?>. <?= tt('Alineada con la Ley 19.628 y la Ley 21.719 (Chile).') ?></p>
        <h2 class="h5 mt-4"><?= tt('Datos que tratamos') ?></h2>
        <p><?= tt('Recopilamos los datos minimos necesarios: nombre, correo y telefono (opcional) para gestionar tu cuenta y reservas.') ?></p>
        <h2 class="h5 mt-4"><?= tt('Consentimiento') ?></h2>
        <p><?= tt('Al registrarte guardamos la versión y fecha de tu aceptación de esta política. Puedes revocarlo contactándonos.') ?></p>
        <h2 class="h5 mt-4"><?= tt('Ubicación') ?></h2>
        <p><?= tt('Si usas "Cerca de mi", tu ubicación se utiliza solo para ordenar resultados en esa consulta y') ?> <strong><?= tt('no se almacena') ?></strong>.</p>
        <h2 class="h5 mt-4"><?= tt('Cookies') ?></h2>
        <p><?= tt('Usamos solo cookies esenciales para el funcionamiento del sitio (sesión y seguridad).') ?></p>
        <p class="small text-muted mt-4"><?= tt('Para consultas sobre tus datos personales, escribenos a traves de la') ?> <a href="<?= site_url('contacto') ?>"><?= tt('pagina de contacto') ?></a>.</p>
    </div>
</section>
<?= $this->endSection() ?>
