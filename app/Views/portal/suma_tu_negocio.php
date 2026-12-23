<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>

<section class="bt-seccion">
    <div class="bt-contenedor" style="max-width:820px">
        <div class="text-center mb-4">
            <p class="acento-script fs-3 mb-1" style="color:var(--bt-verde)"><?= tt('Emprende con nosotros') ?></p>
            <h1 class="h2 mb-2"><?= tt('Suma tu negocio a BioTour') ?></h1>
            <p class="text-muted mb-0">
                <?= tt('Muestra tu emprendimiento turístico del Biobío a quienes visitan la región. Déjanos tus datos y te contactamos para activar tu cuenta.') ?>
                <a href="<?= site_url('planes') ?>"><?= tt('Ver planes') ?></a>.
            </p>
        </div>

        <form method="post" action="<?= site_url('suma-tu-negocio') ?>" class="bt-panel d-grid gap-3" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label" for="nombre_fantasia"><?= tt('Nombre comercial') ?> *</label>
                    <input class="form-control" id="nombre_fantasia" name="nombre_fantasia" value="<?= esc(old('nombre_fantasia'), 'attr') ?>" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="razon_social"><?= tt('Nombre de la empresa / razón social') ?> <span class="text-muted"><?= tt('(opcional)') ?></span></label>
                    <input class="form-control" id="razon_social" name="razon_social" value="<?= esc(old('razon_social'), 'attr') ?>">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="categoria_id"><?= tt('Categoría / rubro') ?> *</label>
                    <select class="form-select" id="categoria_id" name="categoria_id" required>
                        <option value=""><?= tt('Elige una categoría...') ?></option>
                        <?php foreach (($categorias ?? []) as $cat): ?>
                            <option value="<?= (int) $cat['id'] ?>" <?= (int) old('categoria_id') === (int) $cat['id'] ? 'selected' : '' ?>><?= esc(t_contenido('categoria', (int) $cat['id'], 'nombre', $cat['nombre'])) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="email"><?= tt('Correo electrónico') ?> *</label>
                    <input class="form-control" id="email" name="email" type="email" value="<?= esc(old('email'), 'attr') ?>" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="telefono"><?= tt('Teléfono / WhatsApp') ?> *</label>
                    <input class="form-control" id="telefono" name="telefono" value="<?= esc(old('telefono'), 'attr') ?>" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label" for="comuna_id"><?= tt('Comuna') ?> *</label>
                    <select class="form-select" id="comuna_id" name="comuna_id" required>
                        <option value=""><?= tt('Elige tu comuna...') ?></option>
                        <?php foreach ($comunas as $c): ?>
                            <option value="<?= (int) $c['id'] ?>" <?= (int) old('comuna_id') === (int) $c['id'] ? 'selected' : '' ?>><?= esc(t_contenido('comuna', (int)($c['id'] ?? 0), 'nombre', $c['nombre'])) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label" for="direccion"><?= tt('Dirección') ?> *</label>
                    <input class="form-control" id="direccion" name="direccion" value="<?= esc(old('direccion'), 'attr') ?>" required placeholder="<?= esc(tt('Calle, número, sector, comuna'), 'attr') ?>">
                </div>
                <div class="col-12">
                    <label class="form-label" for="descripcion"><?= tt('Cuéntanos de tu negocio') ?> *</label>
                    <textarea class="form-control" id="descripcion" name="descripcion" rows="4" required placeholder="<?= esc(tt('Qué ofreces, dónde queda, para quién...'), 'attr') ?>"><?= esc(old('descripcion')) ?></textarea>
                </div>
            </div>

            <fieldset class="bt-aviso-calidad" id="bt-tributario">
                <legend class="fw-bold mb-1 fs-6" style="color:var(--bt-verde-nativo)">
                    <i data-lucide="file-check" style="width:18px;vertical-align:-3px" aria-hidden="true"></i> <?= tt('Situación tributaria') ?>
                </legend>
                <p class="small text-muted mb-3"><?= tt('Por ley (Circular SII N° 38/2025), las plataformas como BioTour deben registrar tu situación tributaria. Elige la que corresponda:') ?></p>

                <?php $tc = old('tipo_contribuyente') ?: 'empresa'; ?>
                <div class="d-grid gap-2 mb-3">
                    <label class="form-check">
                        <input class="form-check-input bt-tc" type="radio" name="tipo_contribuyente" value="empresa" <?= $tc !== 'no_formalizado' ? 'checked' : '' ?> required>
                        <span class="form-check-label"><?= tt('Empresa (tengo RUT de empresa)') ?></span>
                    </label>
                    <label class="form-check">
                        <input class="form-check-input bt-tc" type="radio" name="tipo_contribuyente" value="no_formalizado" <?= $tc === 'no_formalizado' ? 'checked' : '' ?>>
                        <span class="form-check-label"><?= tt('Aún no tengo inicio de actividades') ?></span>
                    </label>
                </div>

                <div class="row g-3" id="bt-tc-formalizado">
                    <?php $pt = old('persona_tipo') ?: 'juridica'; ?>
                    <div class="col-12">
                        <label class="form-label d-block mb-1"><?= tt('¿Persona natural o jurídica?') ?></label>
                        <div class="d-flex flex-wrap gap-3">
                            <label class="form-check mb-0">
                                <input class="form-check-input bt-pt" type="radio" name="persona_tipo" value="juridica" <?= $pt !== 'natural' ? 'checked' : '' ?>>
                                <span class="form-check-label"><?= tt('Persona jurídica (empresa)') ?></span>
                            </label>
                            <label class="form-check mb-0">
                                <input class="form-check-input bt-pt" type="radio" name="persona_tipo" value="natural" <?= $pt === 'natural' ? 'checked' : '' ?>>
                                <span class="form-check-label"><?= tt('Persona natural') ?></span>
                            </label>
                        </div>
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="rut"><?= tt('RUT') ?> *</label>
                        <input class="form-control" id="rut" name="rut" value="<?= esc(old('rut'), 'attr') ?>" placeholder="76.123.456-7">
                    </div>
                    <div class="col-12 col-md-6 bt-juridica">
                        <label class="form-label" for="representante_legal"><?= tt('Representante legal') ?></label>
                        <input class="form-control" id="representante_legal" name="representante_legal" value="<?= esc(old('representante_legal'), 'attr') ?>">
                    </div>
                    <div class="col-12 col-md-6 bt-juridica">
                        <label class="form-label" for="rut_representante"><?= tt('RUT del representante legal') ?></label>
                        <input class="form-control" id="rut_representante" name="rut_representante" value="<?= esc(old('rut_representante'), 'attr') ?>" placeholder="12.345.678-9">
                    </div>
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="giro"><?= tt('Giro / actividad') ?> <span class="text-muted"><?= tt('(opcional)') ?></span></label>
                        <input class="form-control" id="giro" name="giro" value="<?= esc(old('giro'), 'attr') ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label" for="comprobante"><?= tt('Comprobante de inicio de actividades (PDF, opcional)') ?></label>
                        <input class="form-control" id="comprobante" name="comprobante" type="file" accept="application/pdf,image/*">
                        <div class="form-text"><?= tt('Lo puedes descargar desde Mi SII. Nos ayuda a validar tu cuenta más rápido.') ?></div>
                    </div>
                </div>

                <div class="alert alert-warning small mb-0 mt-2 d-none" id="bt-tc-ayuda">
                    <?= tt('Para publicar en BioTour necesitas iniciar actividades en el SII (es gratis y puede ser solo para boletas de ventas y servicios). Te ayudamos a hacerlo durante tu prueba gratis.') ?>
                    <div class="mt-1 d-flex flex-wrap gap-2">
                        <a href="https://www.sii.cl/servicios_online/1039-.html" target="_blank" rel="noopener"><?= tt('Iniciar actividades en el SII') ?></a>
                        <a href="https://www.registrodeempresasysociedades.cl/" target="_blank" rel="noopener"><?= tt('Tu Empresa en un Día') ?></a>
                    </div>
                </div>

                <p class="small text-muted mb-0 mt-2"><?= tt('BioTour informa al SII, cuando corresponde, a los prestadores que declaran no tener inicio de actividades (Ley 21.713).') ?></p>
            </fieldset>

            <div class="bt-aviso-calidad">
                <p class="fw-bold mb-1" style="color:var(--bt-verde-nativo)">
                    <i data-lucide="award" style="width:18px;vertical-align:-3px" aria-hidden="true"></i> <?= tt('Compromiso con la calidad') ?>
                </p>
                <p class="small text-muted mb-3"><?= tt('BioTour es una comunidad de turismo de calidad. Los emprendimientos se ordenan según la calificación promedio de sus viajeros (estándares de permanencia):') ?></p>
                <div class="mb-3">
                    <div class="bt-estandar"><b>4,5 – 5,0 ★</b> <span><?= tt('Activo destacado') ?></span></div>
                    <div class="bt-estandar"><b>4,0 – 4,4 ★</b> <span><?= tt('Activo') ?></span></div>
                    <div class="bt-estandar"><b>3,0 – 3,9 ★</b> <span><?= tt('Activo en observación') ?></span></div>
                    <div class="bt-estandar"><b><?= tt('Bajo') ?> 3,0 ★</b> <span><?= tt('Suspensión*') ?></span></div>
                </div>
                <p class="small text-muted mb-0"><strong><?= tt('Condición de permanencia:') ?></strong> <?= tt('los emprendimientos con calificación promedio inferior a 3,0 ★ y al menos 5 evaluaciones verificadas son suspendidos; la reincorporación queda sujeta a evaluación tras un mínimo de 30 días desde la suspensión. Puedes revisar el detalle en los') ?> <a href="<?= site_url('terminos/emprendedores') ?>" target="_blank" rel="noopener"><?= tt('términos para emprendedores') ?></a>.</p>
            </div>

            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="acepta_calidad" name="acepta_calidad" value="1" <?= old('acepta_calidad') ? 'checked' : '' ?> required>
                <label class="form-check-label small" for="acepta_calidad">
                    <?= tt('Declaro haber leído y comprendido los estándares de calidad y las condiciones de permanencia de BioTour.') ?>
                </label>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-3">
                <button class="btn btn-biotour btn-lg" type="submit"><i data-lucide="send" style="width:18px" aria-hidden="true"></i> <?= tt('Enviar solicitud') ?></button>
                <p class="text-muted small mb-0"><?= tt('Al enviar, BioTour usará estos datos solo para contactarte.') ?> <a href="<?= site_url('privacidad') ?>"><?= tt('Política de privacidad') ?></a>.</p>
            </div>
        </form>
    </div>
</section>

<script nonce="<?= csp_nonce() ?>">
(function () {
    var radios = document.querySelectorAll('.bt-tc');
    var form   = document.getElementById('bt-tc-formalizado');
    var ayuda  = document.getElementById('bt-tc-ayuda');
    var rut    = document.getElementById('rut');
    function sync() {
        var sel = document.querySelector('.bt-tc:checked');
        var noForm = sel && sel.value === 'no_formalizado';
        form.classList.toggle('d-none', noForm);
        ayuda.classList.toggle('d-none', !noForm);
        if (rut) { rut.required = !noForm; }
    }
    radios.forEach(function (r) { r.addEventListener('change', sync); });
    sync();

    // Representante legal solo para persona juridica.
    var pts = document.querySelectorAll('.bt-pt');
    var juridicas = document.querySelectorAll('.bt-juridica');
    function syncPt() {
        var sel = document.querySelector('.bt-pt:checked');
        var esJur = sel && sel.value === 'juridica';
        juridicas.forEach(function (c) { c.classList.toggle('d-none', !esJur); });
    }
    pts.forEach(function (r) { r.addEventListener('change', syncPt); });
    syncPt();
})();
</script>

<?= $this->endSection() ?>
