<?= $this->extend('layouts/admin') ?>
<?= $this->section('head') ?>
<link rel="stylesheet" href="<?= base_url('assets/vendor/leaflet/leaflet.css') ?>">
<?= $this->endSection() ?>
<?= $this->section('contenido') ?>
<?php $accion = $oferta ? site_url('admin/ofertas/' . $oferta['id']) : site_url('admin/ofertas'); ?>
<form method="post" action="<?= $accion ?>" class="row g-3">
    <?= csrf_field() ?>
    <div class="col-12 col-lg-8">
        <div class="admin__panel d-grid gap-3">
            <div>
                <label class="form-label" for="nombre">Nombre</label>
                <input class="form-control" id="nombre" name="nombre" value="<?= esc(old('nombre', $oferta['nombre'] ?? ''), 'attr') ?>" required>
            </div>
            <div>
                <label class="form-label" for="descripcion">Descripción</label>
                <textarea class="form-control" id="descripcion" name="descripcion" rows="5" required><?= esc(old('descripcion', $oferta['descripcion'] ?? '')) ?></textarea>
            </div>
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label" for="capacidad">Capacidad</label><input type="number" min="1" class="form-control" id="capacidad" name="capacidad" value="<?= esc(old('capacidad', $oferta['capacidad'] ?? ''), 'attr') ?>" required></div>
                <div class="col-md-4"><label class="form-label" for="precio_base">Precio base (CLP)</label><input type="number" min="0" class="form-control" id="precio_base" name="precio_base" value="<?= esc(old('precio_base', $oferta['precio_base'] ?? ''), 'attr') ?>" required></div>
                <div class="col-md-4"><label class="form-label" for="unidad_precio">Unidad</label>
                    <select class="form-select" id="unidad_precio" name="unidad_precio">
                        <?php foreach (['noche', 'persona', 'cupo'] as $u): ?><option value="<?= $u ?>" <?= ($oferta['unidad_precio'] ?? '') === $u ? 'selected' : '' ?>><?= $u ?></option><?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div>
                <label class="form-label" for="direccion_exacta">Direccion exacta <span class="text-muted">(oculta al publico hasta pagar)</span></label>
                <input class="form-control" id="direccion_exacta" name="direccion_exacta" value="<?= esc(old('direccion_exacta', $oferta['direccion_exacta'] ?? ''), 'attr') ?>">
            </div>
            <div>
                <label class="form-label">Ubicación aproximada (clic en el mapa)</label>
                <div id="mapaSel" style="height:280px" class="rounded-3"></div>
                <input type="hidden" id="latitud" name="latitud" value="<?= esc($oferta['latitud'] ?? '', 'attr') ?>">
                <input type="hidden" id="longitud" name="longitud" value="<?= esc($oferta['longitud'] ?? '', 'attr') ?>">
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-4">
        <div class="admin__panel d-grid gap-3">
            <div>
                <label class="form-label" for="pyme_id">Pyme</label>
                <select class="form-select" id="pyme_id" name="pyme_id" required>
                    <option value="">Selecciona...</option>
                    <?php foreach ($pymes as $p): ?><option value="<?= $p['id'] ?>" <?= (int) ($oferta['pyme_id'] ?? 0) === (int) $p['id'] ? 'selected' : '' ?>><?= esc($p['nombre_fantasia']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label" for="categoria_id">Categoría</label>
                <select class="form-select" id="categoria_id" name="categoria_id" required>
                    <?php foreach ($categorias as $c): ?><option value="<?= $c['id'] ?>" <?= (int) ($oferta['categoria_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['nombre']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label" for="comuna_id">Comuna</label>
                <select class="form-select" id="comuna_id" name="comuna_id" required>
                    <?php foreach ($comunas as $c): ?><option value="<?= $c['id'] ?>" <?= (int) ($oferta['comuna_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['nombre']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label" for="estado">Estado</label>
                <select class="form-select" id="estado" name="estado">
                    <?php foreach ($estados as $e): ?><option value="<?= esc($e['codigo'], 'attr') ?>" <?= ($oferta && (int) $oferta['estado_id'] === (int) $e['id']) ? 'selected' : '' ?>><?= esc($e['nombre']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="disponible" name="disponible" value="1" <?= (! $oferta || (int) ($oferta['disponible'] ?? 1) === 1) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="disponible">Disponible para reservar <span class="text-muted">(si lo desmarcas, en el portal aparece "No disponible")</span></label>
                </div>
            </div>
            <div>
                <label class="form-label">Servicios que ofrece</label>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach (($etiquetas ?? []) as $et): ?>
                        <label class="d-inline-flex align-items-center gap-1 border rounded-pill px-2 py-1" style="cursor:pointer">
                            <input class="form-check-input mt-0" type="checkbox" name="etiquetas[]" value="<?= (int) $et['id'] ?>" <?= in_array((int) $et['id'], $etiquetasOferta ?? [], true) ? 'checked' : '' ?>>
                            <?= esc($et['nombre']) ?>
                        </label>
                    <?php endforeach; ?>
                </div>
                <div class="form-text">Ej.: piscina, centro de eventos, quincho, wifi, estacionamiento…</div>
            </div>
            <button class="btn btn-biotour" type="submit"><?= $oferta ? 'Guardar' : 'Crear oferta' ?></button>
            <a class="btn btn-outline-secondary" href="<?= site_url('admin/ofertas') ?>">Cancelar</a>
            <?php if ($oferta): ?><a class="btn btn-outline-biotour" href="<?= site_url('admin/ofertas/' . $oferta['id'] . '/media') ?>">Gestionar fotos</a><?php endif; ?>
        </div>
    </div>
</form>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script src="<?= base_url('assets/vendor/leaflet/leaflet.js') ?>"></script>
<script nonce="<?= csp_nonce() ?>">
(function () {
    var el = document.getElementById('mapaSel'); if (!el || !window.L) return;
    var lat = parseFloat(document.getElementById('latitud').value) || -37.666;
    var lng = parseFloat(document.getElementById('longitud').value) || -72.016;
    var map = L.map(el).setView([lat, lng], 11);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap', maxZoom: 17 }).addTo(map);
    var marcador = L.marker([lat, lng], { draggable: true }).addTo(map);
    function set(ll) { document.getElementById('latitud').value = ll.lat.toFixed(6); document.getElementById('longitud').value = ll.lng.toFixed(6); }
    map.on('click', function (e) { marcador.setLatLng(e.latlng); set(e.latlng); });
    marcador.on('dragend', function () { set(marcador.getLatLng()); });
    // Evita el "mapa gris": recalcula el tamano cuando el contenedor ya esta listo.
    var fix = function () { map.invalidateSize(); };
    setTimeout(fix, 250);
    window.addEventListener('load', fix);
    window.addEventListener('resize', fix);
})();
</script>
<?= $this->endSection() ?>
