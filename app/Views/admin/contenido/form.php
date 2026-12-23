<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>

<?php
$esEdicion = ! empty($pieza);
$accion    = $esEdicion ? site_url('admin/contenido/' . (int) $pieza['id'] . '/editar') : site_url('admin/contenido');
$tipoSel   = old('tipo', $pieza['tipo'] ?? 'blog');
$publicado = $esEdicion ? (! empty($pieza['publicado_en'])) : true;
$tipos     = ['blog' => 'Blog', 'ruta' => 'Ruta', 'evento' => 'Evento'];
?>

<form method="post" action="<?= $accion ?>" enctype="multipart/form-data" id="bt-form-contenido">
    <?= csrf_field() ?>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="admin__panel">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Titulo</label>
                    <input type="text" name="titulo" class="form-control form-control-lg" value="<?= esc(old('titulo', $pieza['titulo'] ?? ''), 'attr') ?>" maxlength="180" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Resumen <span class="text-muted fw-normal">(se ve en el listado)</span></label>
                    <textarea name="resumen" class="form-control" rows="2" maxlength="300"><?= esc(old('resumen', $pieza['resumen'] ?? '')) ?></textarea>
                </div>

                <label class="form-label fw-semibold">Contenido</label>
                <!-- Editor propio de BioTour -->
                <div class="bt-editor">
                    <div class="bt-editor__barra" role="toolbar" aria-label="Formato">
                        <button type="button" data-cmd="bold" title="Negrita"><b>B</b></button>
                        <button type="button" data-cmd="italic" title="Cursiva"><i>I</i></button>
                        <button type="button" data-cmd="underline" title="Subrayado"><u>U</u></button>
                        <span class="bt-editor__sep"></span>
                        <button type="button" data-block="h2" title="Titulo">H2</button>
                        <button type="button" data-block="h3" title="Subtitulo">H3</button>
                        <button type="button" data-block="p" title="Parrafo">¶</button>
                        <button type="button" data-block="blockquote" title="Cita">&rdquo;</button>
                        <span class="bt-editor__sep"></span>
                        <button type="button" data-cmd="insertUnorderedList" title="Lista">&bull;</button>
                        <button type="button" data-cmd="insertOrderedList" title="Lista numerada">1.</button>
                        <span class="bt-editor__sep"></span>
                        <button type="button" data-accion="enlace" title="Enlace"><i data-lucide="link" style="width:15px"></i></button>
                        <button type="button" data-accion="imagen" title="Insertar imagen"><i data-lucide="image" style="width:15px"></i></button>
                        <button type="button" data-accion="video" title="Insertar video (YouTube/Vimeo)"><i data-lucide="video" style="width:15px"></i></button>
                        <span class="bt-editor__sep"></span>
                        <button type="button" data-cmd="removeFormat" title="Quitar formato"><i data-lucide="eraser" style="width:15px"></i></button>
                    </div>
                    <div class="bt-editor__area" id="bt-editor" contenteditable="true"><?= $pieza['cuerpo'] ?? '' ?></div>
                </div>
                <textarea name="cuerpo" id="bt-cuerpo" hidden></textarea>
                <input type="file" id="bt-img-input" accept="image/jpeg,image/png,image/webp" hidden>
                <p class="text-muted mt-2" style="font-size:.85em">Las imagenes que insertes se suben a BioTour. Para video pega el link de YouTube o Vimeo.</p>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="admin__panel mb-3">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tipo</label>
                    <select name="tipo" class="form-select" required>
                        <?php foreach ($tipos as $k => $v): ?>
                            <option value="<?= $k ?>" <?= $tipoSel === $k ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" role="switch" id="publicar" name="publicar" value="1" <?= $publicado ? 'checked' : '' ?>>
                    <label class="form-check-label" for="publicar">Publicar (visible en el portal)</label>
                </div>
            </div>

            <div class="admin__panel mb-3">
                <label class="form-label fw-semibold">Foto de portada</label>
                <?php if ($esEdicion && ! empty($pieza['imagen_ruta'])): ?>
                    <img src="<?= base_url('assets/' . $pieza['imagen_ruta']) ?>" alt="" class="rounded-3 mb-2 d-block" style="max-width:100%;max-height:150px;object-fit:cover" data-img-fallback="hide">
                <?php endif; ?>
                <input type="file" name="portada" class="form-control" accept="image/jpeg,image/png,image/webp">
                <div class="text-muted" style="font-size:.85em;margin-top:4px">JPG, PNG o WEBP, max 3 MB.</div>
            </div>

            <div class="d-grid gap-2">
                <button class="btn btn-biotour btn-lg"><i data-lucide="save" style="width:16px;vertical-align:-3px"></i> <?= $esEdicion ? 'Guardar cambios' : 'Crear publicación' ?></button>
                <a href="<?= site_url('admin/contenido') ?>" class="btn btn-outline-secondary">Cancelar</a>
            </div>
        </div>
    </div>
</form>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<style>
    .bt-editor { border:1px solid #d7d7c9; border-radius:.6rem; overflow:hidden; background:#fff; }
    .bt-editor__barra { display:flex; flex-wrap:wrap; gap:2px; padding:6px; background:#f6f4e4; border-bottom:1px solid #e3e1d2; }
    .bt-editor__barra button { min-width:32px; height:32px; border:0; background:transparent; border-radius:.4rem; cursor:pointer; color:#3d4a1e; font-size:14px; display:inline-flex; align-items:center; justify-content:center; }
    .bt-editor__barra button:hover { background:#e4e2cf; }
    .bt-editor__sep { width:1px; background:#d7d7c9; margin:2px 4px; }
    .bt-editor__area { min-height:320px; padding:14px 16px; outline:none; line-height:1.6; font-size:1rem; }
    .bt-editor__area:focus { box-shadow:inset 0 0 0 2px rgba(74,93,35,.25); }
    .bt-editor__area h2 { font-size:1.4rem; margin:.8rem 0 .4rem; }
    .bt-editor__area h3 { font-size:1.15rem; margin:.7rem 0 .3rem; }
    .bt-editor__area blockquote { border-left:3px solid #4a5d23; margin:.6rem 0; padding:.2rem .9rem; color:#555; background:#f6f4e4; border-radius:.3rem; }
    .bt-editor__area img { max-width:100%; height:auto; border-radius:.5rem; margin:.5rem 0; }
    .bt-editor__area iframe { max-width:100%; aspect-ratio:16/9; width:100%; border:0; border-radius:.5rem; margin:.5rem 0; }
</style>
<script nonce="<?= csp_nonce() ?>">
(function () {
    var ed    = document.getElementById('bt-editor');
    var campo = document.getElementById('bt-cuerpo');
    var form  = document.getElementById('bt-form-contenido');
    var fileInput = document.getElementById('bt-img-input');
    var meta  = document.querySelector('meta[name="csrf-token"]');

    function foco() { ed.focus(); }

    document.querySelectorAll('.bt-editor__barra button').forEach(function (b) {
        b.addEventListener('click', function () {
            foco();
            if (b.dataset.cmd) {
                document.execCommand(b.dataset.cmd, false, null);
            } else if (b.dataset.block) {
                document.execCommand('formatBlock', false, b.dataset.block);
            } else if (b.dataset.accion === 'enlace') {
                var url = prompt('Direccion del enlace (https://...)');
                if (url) { document.execCommand('createLink', false, url); }
            } else if (b.dataset.accion === 'imagen') {
                fileInput.click();
            } else if (b.dataset.accion === 'video') {
                insertarVideo();
            }
        });
    });

    // Subida de imagen (AJAX) -> inserta <img>
    fileInput.addEventListener('change', function () {
        var f = fileInput.files[0];
        if (!f) return;
        var fd = new FormData();
        fd.append('imagen', f);
        if (meta) { fd.append(meta.dataset.name, meta.getAttribute('content')); }
        fetch('<?= site_url('admin/contenido/subir-imagen') ?>', { method: 'POST', body: fd, headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.json(); })
            .then(function (d) {
                if (d.csrf && meta) { refrescarToken(d.csrf); }
                if (d.ok) {
                    foco();
                    document.execCommand('insertHTML', false, '<img src="' + d.url + '" alt="">');
                } else {
                    alert(d.error || 'No se pudo subir la imagen.');
                }
            })
            .catch(function () { alert('Error de red al subir la imagen.'); });
        fileInput.value = '';
    });

    function insertarVideo() {
        var url = prompt('Pega el link del video (YouTube o Vimeo)');
        if (!url) return;
        var embed = null;
        var yt = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([\w-]{11})/);
        var vi = url.match(/vimeo\.com\/(?:video\/)?(\d+)/);
        if (yt) { embed = 'https://www.youtube.com/embed/' + yt[1]; }
        else if (vi) { embed = 'https://player.vimeo.com/video/' + vi[1]; }
        if (!embed) { alert('Link no reconocido. Usa un enlace de YouTube o Vimeo.'); return; }
        foco();
        document.execCommand('insertHTML', false, '<p><iframe src="' + embed + '" allowfullscreen title="Video"></iframe></p><p><br></p>');
    }

    // Refresca el token CSRF en el meta y en el campo oculto del formulario tras cada POST AJAX.
    function refrescarToken(nuevo) {
        meta.setAttribute('content', nuevo);
        var input = form.querySelector('input[name="' + meta.dataset.name + '"]');
        if (input) { input.value = nuevo; }
    }

    // Vuelca el HTML del editor al textarea antes de enviar.
    form.addEventListener('submit', function () {
        campo.value = ed.innerHTML.trim();
    });

    window.lucide && window.lucide.createIcons();
})();
</script>
<?= $this->endSection() ?>
