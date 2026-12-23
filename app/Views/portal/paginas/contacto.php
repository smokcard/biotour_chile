<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>
<section class="bt-seccion-sm">
    <div class="bt-contenedor" style="max-width:640px">
        <h1 class="h3 mb-3"><?= tt('Contacto') ?></h1>
        <?php if (session('exito')): ?><div class="alert alert-success"><?= esc(session('exito')) ?></div><?php endif; ?>
        <?php if (session('error')): ?><div class="alert alert-danger"><?= esc(session('error')) ?></div><?php endif; ?>
        <div class="admin__panel">
            <form method="post" action="<?= site_url('contacto') ?>" class="d-grid gap-3">
                <?= csrf_field() ?>
                <div><label class="form-label" for="nombre"><?= tt('Nombre') ?></label><input class="form-control" id="nombre" name="nombre" value="<?= esc(old('nombre'), 'attr') ?>" required></div>
                <div><label class="form-label" for="email"><?= tt('Correo') ?></label><input class="form-control" id="email" name="email" type="email" value="<?= esc(old('email'), 'attr') ?>" required></div>
                <div><label class="form-label" for="mensaje"><?= tt('Mensaje') ?></label><textarea class="form-control" id="mensaje" name="mensaje" rows="4" required><?= esc(old('mensaje')) ?></textarea></div>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-biotour" type="submit"><?= tt('Enviar') ?></button>
                    <a class="btn btn-outline-biotour" href="<?= esc(wa_link('Hola BioTour'), 'attr') ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
                </div>
            </form>
        </div>

        <?php $waNum = ajuste('contacto_whatsapp', ''); $emailC = ajuste('contacto_email', ''); $redes = redes_sociales(); ?>
        <?php if ($waNum !== '' || $emailC !== '' || $redes !== []): ?>
            <div class="admin__panel mt-3">
                <h2 class="h6 mb-2"><?= tt('Otros canales') ?></h2>
                <div class="d-grid gap-2 small">
                    <?php if ($waNum !== ''): ?>
                        <a href="<?= esc(wa_link('Hola BioTour'), 'attr') ?>" target="_blank" rel="noopener" class="d-inline-flex align-items-center gap-2"><i class="fa-brands fa-whatsapp"></i> +<?= esc($waNum) ?></a>
                    <?php endif; ?>
                    <?php if ($emailC !== ''): ?>
                        <a href="mailto:<?= esc($emailC, 'attr') ?>" class="d-inline-flex align-items-center gap-2"><i data-lucide="mail" style="width:16px"></i> <?= esc($emailC) ?></a>
                    <?php endif; ?>
                    <?php if ($redes !== []): ?>
                        <div class="d-flex gap-3 fs-5 mt-1">
                            <?php foreach ($redes as $r): ?>
                                <a href="<?= esc($r['url'], 'attr') ?>" target="_blank" rel="noopener" aria-label="<?= esc($r['nombre'], 'attr') ?>"><i class="fa-brands <?= esc($r['icono'], 'attr') ?>"></i></a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?= $this->endSection() ?>
