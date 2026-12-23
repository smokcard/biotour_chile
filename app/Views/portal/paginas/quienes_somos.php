<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>
<section class="bt-seccion-sm" style="background:linear-gradient(120deg,#243318,#4a5d23);color:#fff">
    <div class="bt-contenedor"><h1 class="text-white mb-0"><?= tt('Quienes somos') ?></h1></div>
</section>
<section class="bt-seccion-sm">
    <div class="bt-contenedor texto-largo">
        <p class="fs-5"><?= tt('BioTour es un emprendimiento de turismo regional de la Región del Biobío, fundado por Catalina Carrasco.') ?></p>
        <p><?= tt('Conectamos a viajeros con experiencias, alojamientos y gastronomía de pymes locales, con oferta estandarizada, disponibilidad confiable y reservas trazables. Hoy operamos en la comuna de') ?> <strong>Santa Bárbara</strong>, <?= tt('Provincia del Biobío, y seguimos sumando destinos.') ?></p>
        <p class="acento-script fs-3 text-verde"><?= tt('El turismo se vive en la Región del Biobío') ?></p>
    </div>
</section>
<?= $this->endSection() ?>
