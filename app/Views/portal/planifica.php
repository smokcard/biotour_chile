<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>
<section class="bt-seccion-sm" style="background:linear-gradient(120deg,#243318,#4a5d23); color:#fff">
    <div class="bt-contenedor">
        <p class="acento-script fs-3 mb-0" style="color:var(--bt-verde-lima)"><?= tt('Sin inteligencia artificial') ?></p>
        <h1 class="text-white"><?= tt('Planifica tu viaje') ?></h1>
        <p class="text-white-50 mb-0" style="max-width:52ch"><?= tt('Responde estas 5 preguntas y te recomendamos experiencias según lo que buscas. Al final puedes hablar directo con BioTour.') ?></p>
    </div>
</section>

<section class="bt-seccion-sm">
    <div class="bt-contenedor" style="max-width:820px">
        <form method="post" action="<?= site_url('planifica') ?>" class="admin__panel d-grid gap-4">
            <?= csrf_field() ?>
            <div>
                <label class="form-label fw-semibold" for="q1">1. <?= tt('¿Qué quieres hacer?') ?></label>
                <select class="form-select" id="q1" name="que">
                    <option value=""><?= tt('Cualquier experiencia') ?></option>
                    <?php foreach ($categorias as $c): ?><option value="<?= esc($c['slug'], 'attr') ?>"><?= esc(t_contenido('categoria', (int)($c['id'] ?? 0), 'nombre', $c['nombre'])) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label fw-semibold" for="q2">2. <?= tt('¿Dónde?') ?></label>
                <select class="form-select" id="q2" name="donde">
                    <option value=""><?= tt('Toda la provincia') ?></option>
                    <?php foreach ($comunas as $c): ?><option value="<?= esc($c['slug'], 'attr') ?>"><?= esc(t_contenido('comuna', (int)($c['id'] ?? 0), 'nombre', $c['nombre'])) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="row g-3">
                <div class="col-6"><label class="form-label fw-semibold" for="q3">3. <?= tt('¿Cuando?') ?></label><input type="date" class="form-control" id="q3" name="cuando" min="<?= date('Y-m-d') ?>"></div>
                <div class="col-6"><label class="form-label fw-semibold" for="q4">4. <?= tt('¿Cuantos?') ?></label><input type="number" min="1" max="30" class="form-control" id="q4" name="cuantos" placeholder="2"></div>
            </div>
            <div>
                <label class="form-label fw-semibold" for="q5">5. <?= tt('¿Presupuesto por persona?') ?></label>
                <select class="form-select" id="q5" name="presupuesto">
                    <option value=""><?= tt('Sin preferencia') ?></option>
                    <option value="bajo"><?= tt('Económico (hasta $20.000)') ?></option>
                    <option value="medio"><?= tt('Medio (hasta $40.000)') ?></option>
                    <option value="alto"><?= tt('Sin límite') ?></option>
                </select>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button class="btn btn-biotour" type="submit"><?= tt('Ver recomendaciones') ?></button>
                <a class="btn btn-outline-biotour" href="<?= esc(wa_link('Hola BioTour, quiero ayuda para planificar mi viaje.'), 'attr') ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp"></i> <?= tt('Hablar con BioTour') ?></a>
            </div>
        </form>
    </div>
</section>
<?= $this->endSection() ?>
