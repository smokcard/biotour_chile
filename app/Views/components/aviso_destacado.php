<?php
/**
 * Notificacion llamativa del portal. GESTIONABLE desde el panel admin
 * (Parametros): aviso_activo, aviso_texto, aviso_enlace_texto, aviso_enlace_url.
 * Si aviso_activo != 1, no se muestra nada. Apagado por defecto.
 */
$pm = new \App\Models\ParametroModel();
if ($pm->obtener('aviso_activo', '0') !== '1') {
    return;
}
$texto       = trim((string) $pm->obtener('aviso_texto', ''));
if ($texto === '') {
    return;
}
$enlaceTexto = trim((string) $pm->obtener('aviso_enlace_texto', ''));
$enlaceUrl   = trim((string) $pm->obtener('aviso_enlace_url', ''));
// La version cambia con el contenido: si el admin edita el aviso, se vuelve a mostrar.
$version = substr(md5($texto . '|' . $enlaceTexto . '|' . $enlaceUrl), 0, 10);
?>
<div class="bt-aviso" id="bt-aviso" data-aviso-version="<?= esc($version, 'attr') ?>" role="region" aria-label="Novedad" hidden>
    <div class="bt-contenedor bt-aviso__fila">
        <span class="bt-aviso__icono" aria-hidden="true"><i data-lucide="sparkles"></i></span>
        <p class="bt-aviso__texto mb-0">
            <?= esc($texto) ?>
            <?php if ($enlaceTexto !== '' && $enlaceUrl !== ''): ?>
                <a class="bt-aviso__enlace" href="<?= site_url(ltrim($enlaceUrl, '/')) ?>"><?= esc($enlaceTexto) ?></a>
            <?php endif; ?>
        </p>
        <button class="bt-aviso__cerrar" type="button" id="bt-aviso-cerrar" aria-label="Cerrar aviso">
            <i data-lucide="x" aria-hidden="true"></i>
        </button>
    </div>
</div>
<script nonce="<?= csp_nonce() ?>">
(function () {
    var el = document.getElementById('bt-aviso');
    if (!el) return;
    var ver = el.getAttribute('data-aviso-version');
    var clave = 'bt_aviso_cerrado';
    try { if (localStorage.getItem(clave) === ver) return; } catch (e) {}
    el.hidden = false;
    var cerrar = document.getElementById('bt-aviso-cerrar');
    if (cerrar) {
        cerrar.addEventListener('click', function () {
            el.hidden = true;
            try { localStorage.setItem(clave, ver); } catch (e) {}
        });
    }
})();
</script>
