<footer class="bt-footer mt-5">
    <div class="bt-contenedor">
        <div class="row g-4">
            <div class="col-12 col-md-4">
                <img src="<?= base_url('assets/img/logo-biotour-full-blanco.png') ?>" alt="BioTour · Discover Travel Experience" width="190" height="50" class="mb-3">
                <p class="acento-script fs-4 mb-1" style="color:var(--bt-verde-lima)"><?= esc(lang('App.foot_tagline')) ?></p>
                <p class="small mb-1"><?= esc(lang('App.foot_desc')) ?></p>
                <?php $waNum = ajuste('contacto_whatsapp', ''); $emailC = ajuste('contacto_email', ''); ?>
                <?php if ($waNum !== ''): ?>
                    <p class="small mb-1"><i class="fa-brands fa-whatsapp"></i> +<?= esc($waNum) ?></p>
                <?php endif; ?>
                <?php if ($emailC !== ''): ?>
                    <p class="small mb-0"><i data-lucide="mail" style="width:14px;vertical-align:-2px"></i> <a href="mailto:<?= esc($emailC, 'attr') ?>" style="color:inherit"><?= esc($emailC) ?></a></p>
                <?php endif; ?>
            </div>
            <div class="col-6 col-md-2">
                <h2 class="h6 fs-6 mb-3"><?= esc(lang('App.foot_explora')) ?></h2>
                <ul class="list-unstyled d-grid gap-2 small">
                    <li><a href="<?= site_url('buscar') ?>"><?= esc(lang('App.foot_buscar')) ?></a></li>
                    <li><a href="<?= site_url('categorias/aventura') ?>"><?= esc(lang('App.nav_experiencias')) ?></a></li>
                    <li><a href="<?= site_url('comunas/santa-barbara') ?>">Santa Bárbara</a></li>
                    <li><a href="<?= site_url('planifica') ?>"><?= esc(lang('App.foot_planifica')) ?></a></li>
                </ul>
            </div>
            <div class="col-6 col-md-2">
                <h2 class="h6 fs-6 mb-3"><?= esc(lang('App.foot_biotour')) ?></h2>
                <ul class="list-unstyled d-grid gap-2 small">
                    <li><a href="<?= site_url('quienes-somos') ?>"><?= esc(lang('App.foot_quienes')) ?></a></li>
                    <li><a href="<?= site_url('suma-tu-negocio') ?>"><?= tt('Suma tu negocio') ?></a></li>
                    <li><a href="<?= site_url('planes') ?>"><?= esc(lang('App.foot_suma_pyme')) ?></a></li>
                    <li><a href="<?= site_url('contacto') ?>"><?= esc(lang('App.foot_contacto')) ?></a></li>
                    <li><a href="<?= site_url('privacidad') ?>"><?= esc(lang('App.foot_privacidad')) ?></a></li>
                    <li><a href="<?= site_url('terminos') ?>"><?= esc(lang('App.foot_terminos')) ?></a></li>
                </ul>
            </div>
            <div class="col-12 col-md-4">
                <h2 class="h6 fs-6 mb-3"><?= esc(lang('App.foot_siguenos')) ?></h2>
                <div class="d-flex gap-2 fs-5 flex-wrap">
                    <?php if ($waNum !== ''): ?>
                        <a href="<?= esc(wa_link('Hola BioTour'), 'attr') ?>" target="_blank" rel="noopener" aria-label="WhatsApp de BioTour"><i class="fa-brands fa-whatsapp" aria-hidden="true"></i></a>
                    <?php endif; ?>
                    <?php foreach (redes_sociales() as $r): ?>
                        <a href="<?= esc($r['url'], 'attr') ?>" target="_blank" rel="noopener" aria-label="<?= esc($r['nombre'], 'attr') ?> de BioTour">
                            <i class="fa-brands <?= esc($r['icono'], 'attr') ?>" aria-hidden="true"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
                <?php if ($waNum === '' && redes_sociales() === []): ?>
                    <p class="small mb-0" style="opacity:.7"><?= tt('Pronto en redes sociales.') ?></p>
                <?php endif; ?>
            </div>
        </div>
        <hr class="my-4" style="border-color: rgba(255,255,255,.15)">
        <div class="d-flex flex-wrap justify-content-center align-items-center gap-2 small text-center">
            <span>© <?= date('Y') ?> BioTour. <?= esc(lang('App.foot_derechos')) ?></span>
            <span class="d-none d-sm-inline">·</span>
            <a href="<?= site_url('privacidad') ?>"><?= esc(lang('App.foot_privacidad')) ?></a>
            <span>·</span>
            <a href="<?= site_url('terminos') ?>"><?= esc(lang('App.foot_terminos')) ?></a>
            <span>·</span>
            <a href="<?= site_url('eliminar-mis-datos') ?>"><?= tt('Eliminar mis datos') ?></a>
        </div>
    </div>
</footer>
