<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>
<?php
$correo = ajuste('contacto_email', 'contacto@biotour.cl');
$wa     = ajuste('contacto_whatsapp', '');
?>
<section class="bt-seccion-sm">
    <div class="bt-contenedor texto-largo" style="max-width:820px">
        <h1 class="h3"><?= tt('Eliminación de datos') ?></h1>
        <p><?= tt('En BioTour puedes solicitar la eliminación de tu cuenta y de los datos personales asociados a ella, incluidos los datos obtenidos al iniciar sesión con Facebook o Google.') ?></p>

        <h2 class="h5 mt-4"><?= tt('Cómo solicitar la eliminación') ?></h2>
        <p><?= tt('Escríbenos desde el') ?> <strong><?= tt('correo con el que creaste tu cuenta') ?></strong>, <?= tt('indicando el asunto') ?>
            <strong>"<?= tt('Eliminar mis datos') ?>"</strong>, <?= tt('por cualquiera de estas vías:') ?></p>
        <ul>
            <li><?= tt('Correo') ?>: <a href="mailto:<?= esc($correo, 'attr') ?>?subject=Eliminar%20mis%20datos"><?= esc($correo) ?></a></li>
            <?php if ($wa !== ''): ?>
                <li>WhatsApp: <a href="<?= esc(wa_link('Hola BioTour, quiero eliminar mis datos y mi cuenta.'), 'attr') ?>" target="_blank" rel="noopener">+<?= esc($wa) ?></a></li>
            <?php endif; ?>
            <li><?= tt('O desde el formulario de') ?> <a href="<?= site_url('contacto') ?>"><?= tt('contacto') ?></a>.</li>
        </ul>

        <h2 class="h5 mt-4"><?= tt('Qué eliminamos') ?></h2>
        <p><?= tt('Al confirmar tu solicitud eliminamos de forma permanente tu cuenta, tus datos de perfil y preferencias, y la vinculación con tu cuenta de Facebook o Google. No conservamos tu información personal, salvo lo que la ley nos obligue a mantener (por ejemplo, registros contables o de seguridad), que se guarda de forma limitada y luego se elimina.') ?></p>

        <h2 class="h5 mt-4"><?= tt('Plazo') ?></h2>
        <p><?= tt('Procesamos la solicitud y confirmamos la eliminación dentro de un plazo máximo de') ?>
            <strong><?= tt('30 días') ?></strong> <?= tt('desde que verificamos tu identidad.') ?></p>

        <h2 class="h5 mt-4"><?= tt('Si iniciaste sesión con Facebook') ?></h2>
        <p><?= tt('También puedes quitar el acceso de BioTour directamente desde Facebook, en') ?>
            <strong>Configuración y privacidad → Configuración → Apps y sitios web</strong>, <?= tt('seleccionando BioTour y eliminándola. Eso revoca el acceso; para borrar tu cuenta y datos en BioTour, de todos modos envíanos la solicitud por las vías de arriba.') ?></p>

        <p class="small text-muted mt-4"><?= tt('Esta página cumple el requisito de "instrucciones de eliminación de datos" del Inicio de sesión con Facebook, y se rige por nuestra') ?>
            <a href="<?= site_url('privacidad') ?>"><?= tt('Política de privacidad') ?></a>.
            <?= tt('Última actualización:') ?> <?= date('m/Y') ?>.</p>
    </div>
</section>
<?= $this->endSection() ?>
