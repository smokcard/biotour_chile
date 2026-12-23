<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<?php $accion = $pyme ? site_url('admin/pymes/' . $pyme['id']) : site_url('admin/pymes'); ?>
<?php $prefill = $prefill ?? []; $solicitudId = $solicitudId ?? null; ?>
<div class="admin__panel" style="max-width:760px">
    <?php if ($solicitudId): ?>
        <div class="alert alert-info py-2 mb-3"><i data-lucide="info" style="width:16px"></i> Datos traídos de la solicitud "Suma tu negocio". Revísalos y crea la cuenta.</div>
    <?php endif; ?>
    <form method="post" action="<?= $accion ?>" class="d-grid gap-3" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <?php if ($solicitudId): ?><input type="hidden" name="solicitud_id" value="<?= (int) $solicitudId ?>"><?php endif; ?>

        <h2 class="h6 mb-0">Datos de la empresa</h2>
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label" for="nombre_fantasia">Nombre comercial</label>
                <input class="form-control" id="nombre_fantasia" name="nombre_fantasia" value="<?= esc(old('nombre_fantasia', $pyme['nombre_fantasia'] ?? ($prefill['nombre_fantasia'] ?? '')), 'attr') ?>" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="razon_social">Razon social <span class="text-muted">(opcional)</span></label>
                <input class="form-control" id="razon_social" name="razon_social" value="<?= esc(old('razon_social', $pyme['razon_social'] ?? ($prefill['razon_social'] ?? '')), 'attr') ?>">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="rut">RUT <span class="text-muted">(con digito verificador)</span></label>
                <input class="form-control" id="rut" name="rut" value="<?= esc(old('rut', $pyme['rut'] ?? ($prefill['rut'] ?? '')), 'attr') ?>" placeholder="76.123.456-7">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="tipo_contribuyente">Tipo de contribuyente</label>
                <?php
                // Si la pyme no guardo tipo_contribuyente, se deriva de inicio_actividades
                // (0 = sin inicio de actividades) para no forzar la validacion de RUT.
                $tcPorDefecto = isset($pyme['inicio_actividades']) && (int) $pyme['inicio_actividades'] === 0 ? 'no_formalizado' : 'empresa';
                $tcSel        = old('tipo_contribuyente', ($pyme['tipo_contribuyente'] ?? '') ?: ($prefill['tipo_contribuyente'] ?? $tcPorDefecto));
                ?>
                <select class="form-select" id="tipo_contribuyente" name="tipo_contribuyente">
                    <option value="empresa" <?= $tcSel !== 'no_formalizado' ? 'selected' : '' ?>>Empresa (RUT de empresa)</option>
                    <option value="no_formalizado" <?= $tcSel === 'no_formalizado' ? 'selected' : '' ?>>Sin inicio de actividades</option>
                </select>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="giro">Giro / actividad <span class="text-muted">(opcional)</span></label>
                <input class="form-control" id="giro" name="giro" value="<?= esc(old('giro', $pyme['giro'] ?? ($prefill['giro'] ?? '')), 'attr') ?>">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="persona_tipo">Persona</label>
                <?php $ptSel = old('persona_tipo', $pyme['persona_tipo'] ?? ($prefill['persona_tipo'] ?? 'juridica')); ?>
                <select class="form-select" id="persona_tipo" name="persona_tipo">
                    <option value="juridica" <?= $ptSel !== 'natural' ? 'selected' : '' ?>>Persona jurídica (empresa)</option>
                    <option value="natural" <?= $ptSel === 'natural' ? 'selected' : '' ?>>Persona natural</option>
                </select>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="categoria_id">Categoría / rubro</label>
                <?php $catSel = (int) old('categoria_id', $pyme['categoria_id'] ?? ($prefill['categoria_id'] ?? 0)); ?>
                <select class="form-select" id="categoria_id" name="categoria_id">
                    <option value="">—</option>
                    <?php foreach (($categorias ?? []) as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>" <?= $catSel === (int) $cat['id'] ? 'selected' : '' ?>><?= esc($cat['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="representante_legal">Representante legal <span class="text-muted">(jurídica)</span></label>
                <input class="form-control" id="representante_legal" name="representante_legal" value="<?= esc(old('representante_legal', $pyme['representante_legal'] ?? ($prefill['representante_legal'] ?? '')), 'attr') ?>">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label" for="rut_representante">RUT representante legal</label>
                <input class="form-control" id="rut_representante" name="rut_representante" value="<?= esc(old('rut_representante', $pyme['rut_representante'] ?? ($prefill['rut_representante'] ?? '')), 'attr') ?>" placeholder="12.345.678-9">
            </div>
            <?php $compRuta = $pyme['comprobante_ruta'] ?? ($prefill['comprobante_ruta'] ?? ''); ?>
            <?php if ($compRuta): ?><input type="hidden" name="comprobante_ruta" value="<?= esc($compRuta, 'attr') ?>"><?php endif; ?>
            <div class="col-12 col-md-6">
                <label class="form-label">Comprobante inicio actividades</label>
                <div class="pt-1">
                    <?php if ($compRuta && $pyme): ?>
                        <a class="btn btn-sm btn-outline-biotour" href="<?= site_url('admin/pymes/' . $pyme['id'] . '/comprobante') ?>" target="_blank" rel="noopener"><i data-lucide="file-text" style="width:15px"></i> Ver comprobante</a>
                    <?php elseif ($compRuta): ?>
                        <span class="text-muted small">Adjunto en la solicitud (se guarda al crear)</span>
                    <?php else: ?>
                        <span class="text-muted small">Sin comprobante</span>
                    <?php endif; ?>
                </div>
            </div>
            <?php if ($pyme): ?>
            <div class="col-12 col-md-6">
                <label class="form-label" for="trial_fin">Fin de prueba gratis <span class="text-muted">(opcional)</span></label>
                <input class="form-control" id="trial_fin" name="trial_fin" type="date" value="<?= esc(old('trial_fin', $pyme['trial_fin'] ?? ''), 'attr') ?>">
            </div>
            <?php endif; ?>
            <?php if (! $pyme): ?>
            <div class="col-12 col-md-6">
                <label class="form-label" for="email">Correo electronico (crea su acceso)</label>
                <input class="form-control" id="email" name="email" type="email" value="<?= esc(old('email', $prefill['email'] ?? ''), 'attr') ?>" required>
                <small class="text-muted">Se crea una cuenta con rol pyme y clave temporal (queda en el registro).</small>
            </div>
            <?php endif; ?>
            <div class="col-12 col-md-6">
                <label class="form-label" for="telefono_contacto">Teléfono de contacto <span class="text-muted">(oculto al viajero)</span></label>
                <input class="form-control" id="telefono_contacto" name="telefono_contacto" value="<?= esc(old('telefono_contacto', $pyme['telefono_contacto'] ?? ($prefill['telefono_contacto'] ?? '')), 'attr') ?>" required>
            </div>
        </div>

        <h2 class="h6 mb-0 mt-2">Ubicación</h2>
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <label class="form-label" for="region">Region</label>
                <select class="form-select" id="region" name="region" required>
                    <option value="">Elige...</option>
                    <?php $rSel = old('region', $pyme['region'] ?? ($prefill['region'] ?? 'Biobio')); foreach ($regiones as $r): ?>
                        <option value="<?= esc($r, 'attr') ?>" <?= $rSel === $r ? 'selected' : '' ?>><?= esc($r) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label" for="comuna_id">Comuna</label>
                <select class="form-select" id="comuna_id" name="comuna_id" required>
                    <?php foreach ($comunas as $c): ?>
                        <option value="<?= (int) $c['id'] ?>" <?= (int) ($pyme['comuna_id'] ?? ($prefill['comuna_id'] ?? 0)) === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label" for="plan_id">Plan de membresia</label>
                <?php $selPlan = (int) ($pyme['plan_id'] ?? ($planInicial ?? 0)); ?>
                <select class="form-select" id="plan_id" name="plan_id">
                    <option value="">Sin plan</option>
                    <?php foreach (($planes ?? []) as $pl): ?>
                        <option value="<?= (int) $pl['id'] ?>" <?= $selPlan === (int) $pl['id'] ? 'selected' : '' ?>><?= esc($pl['nombre']) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (! $pyme): ?><div class="form-text">Las pymes nuevas inician con el plan básico (<?= esc($planes[0]['nombre'] ?? 'Emprende') ?>). Puedes cambiarlo aquí o más adelante.</div><?php endif; ?>
            </div>
            <div class="col-12">
                <label class="form-label" for="direccion">Dirección <span class="text-muted">(acceso restringido)</span></label>
                <input class="form-control" id="direccion" name="direccion" value="<?= esc(old('direccion', $pyme['direccion'] ?? ($prefill['direccion'] ?? '')), 'attr') ?>" required>
            </div>
        </div>

        <h2 class="h6 mb-0 mt-2">Presentacion</h2>
        <div>
            <label class="form-label" for="descripcion">Descripción del emprendimiento</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" required><?= esc(old('descripcion', $pyme['descripcion'] ?? ($prefill['descripcion'] ?? ''))) ?></textarea>
        </div>
        <div class="row g-3">
            <div class="col-12 col-md-7">
                <label class="form-label" for="web">Web o redes sociales <span class="text-muted">(opcional)</span></label>
                <input class="form-control" id="web" name="web" value="<?= esc(old('web', $pyme['web'] ?? ''), 'attr') ?>" placeholder="https://instagram.com/tu_negocio">
            </div>
            <div class="col-12 col-md-5">
                <label class="form-label" for="logo">Logotipo <span class="text-muted">(opcional)</span></label>
                <input class="form-control" id="logo" name="logo" type="file" accept="image/jpeg,image/png,image/webp">
                <?php if (! empty($pyme['logo_ruta'])): ?>
                    <img src="<?= esc(avatar_url($pyme['logo_ruta']), 'attr') ?>" alt="" class="mt-2 rounded-3" style="max-height:60px" data-img-fallback="hide">
                <?php endif; ?>
            </div>
        </div>

        <div class="d-flex gap-2 mt-2">
            <button class="btn btn-biotour" type="submit"><?= $pyme ? 'Guardar cambios' : 'Crear pyme' ?></button>
            <a class="btn btn-outline-secondary" href="<?= site_url('admin/pymes') ?>">Cancelar</a>
        </div>
    </form>
</div>

<?php if ($pyme): ?>
    <?php $cal = $calificacion ?? ['prom' => null, 'n' => 0]; ?>
    <div class="admin__panel mt-3" style="max-width:760px">
        <h2 class="h6 d-flex align-items-center gap-2"><i data-lucide="shield-alert" style="width:18px"></i> Calificación y estado de cuenta</h2>
        <p class="mb-3">Calificación de la pyme (reseñas):
            <?php if ($cal['prom'] !== null): ?>
                <strong><?= esc($cal['prom']) ?> <i data-lucide="star" style="width:14px;vertical-align:-2px"></i></strong> <span class="text-muted">(<?= (int) $cal['n'] ?> reseña<?= $cal['n'] === 1 ? '' : 's' ?>)</span>
            <?php else: ?>
                <span class="text-muted">Sin calificaciones aún</span>
            <?php endif; ?>
        </p>
        <form method="post" action="<?= site_url('admin/pymes/' . $pyme['id'] . '/sancion') ?>" class="row g-2 align-items-end">
            <?= csrf_field() ?>
            <div class="col-md-4">
                <label class="form-label" for="sancion">Estado de cuenta</label>
                <select class="form-select" id="sancion" name="sancion">
                    <?php foreach (['ninguna' => 'Sin sanción', 'amonestada' => 'Amonestada', 'suspendida' => 'Suspendida', 'restringida' => 'Restringida'] as $k => $v): ?>
                        <option value="<?= $k ?>" <?= ($pyme['sancion'] ?? 'ninguna') === $k ? 'selected' : '' ?>><?= $v ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label" for="sancion_motivo">Motivo</label>
                <input class="form-control" id="sancion_motivo" name="sancion_motivo" value="<?= esc($pyme['sancion_motivo'] ?? '', 'attr') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label" for="sancion_hasta">Hasta (revisión)</label>
                <input class="form-control" id="sancion_hasta" name="sancion_hasta" type="date" value="<?= esc($pyme['sancion_hasta'] ?? '', 'attr') ?>">
            </div>
            <div class="col-12"><button class="btn btn-biotour btn-sm" type="submit">Guardar estado</button></div>
        </form>
        <p class="form-text mb-0 mt-2"><strong>Suspendida</strong>: no puede iniciar sesión y sus ofertas no se muestran. <strong>Restringida</strong>: sus ofertas no se muestran. <strong>Amonestada</strong>: advertencia (sigue visible). Ver <a href="<?= site_url('terminos') ?>" target="_blank">Términos / SLA</a>.</p>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>
