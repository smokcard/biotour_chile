<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>
<section class="bt-seccion-sm">
    <div class="bt-contenedor" style="max-width:880px">
        <div class="text-center mx-auto mb-4" style="max-width:60ch">
            <p class="acento-script fs-3 mb-1" style="color:var(--bt-verde-nativo)"><?= tt('Reglas claras, confianza para todos') ?></p>
            <h1 class="h3 mb-3"><?= tt('Términos y condiciones') ?></h1>
            <p class="text-muted mb-0"><?= tt('BioTour conecta viajeros con prestadores turísticos de la Región del Biobío. Para cada parte preparamos un documento específico con sus derechos, obligaciones y condiciones.') ?></p>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-12 col-md-6">
                <a class="bt-panel h-100 d-flex flex-column text-decoration-none" href="<?= site_url('terminos/viajeros') ?>">
                    <span class="bt-chip mb-3" style="align-self:flex-start"><i data-lucide="compass" style="width:15px;vertical-align:-3px"></i> <?= tt('Viajeros') ?></span>
                    <h2 class="h5"><?= tt('Términos para viajeros') ?></h2>
                    <p class="text-muted small mb-3"><?= tt('Cómo reservar, pagos por transferencia directa, políticas de cancelación, calificaciones y tus derechos como consumidor.') ?></p>
                    <span class="mt-auto fw-semibold" style="color:var(--bt-verde-nativo)"><?= tt('Leer documento') ?>
                        <i data-lucide="arrow-right" style="width:15px;vertical-align:-3px"></i></span>
                </a>
            </div>
            <div class="col-12 col-md-6">
                <a class="bt-panel h-100 d-flex flex-column text-decoration-none" href="<?= site_url('terminos/emprendedores') ?>">
                    <span class="bt-chip mb-3" style="align-self:flex-start"><i data-lucide="store" style="width:15px;vertical-align:-3px"></i> <?= tt('Emprendedores') ?></span>
                    <h2 class="h5"><?= tt('Términos para emprendedores') ?></h2>
                    <p class="text-muted small mb-3"><?= tt('Planes de suscripción sin comisión, publicación de servicios, gestión de reservas, estándares de calidad y permanencia en la plataforma.') ?></p>
                    <span class="mt-auto fw-semibold" style="color:var(--bt-verde-nativo)"><?= tt('Leer documento') ?>
                        <i data-lucide="arrow-right" style="width:15px;vertical-align:-3px"></i></span>
                </a>
            </div>
        </div>

        <p class="small text-muted mt-4 text-center mx-auto" style="max-width:58ch"><?= tt('Estos documentos se rigen por la legislación chilena (Ley 19.496 del consumidor y Ley 21.719 de datos personales) y no limitan los derechos irrenunciables del consumidor. ¿Tienes dudas?') ?>
            <a href="<?= site_url('contacto') ?>"><?= tt('Contáctanos') ?></a>. <?= tt('Versión 1.0 · Última actualización:') ?> <?= date('m/Y') ?>.</p>
    </div>
</section>
<?= $this->endSection() ?>
