<?= $this->extend('layouts/portal') ?>
<?= $this->section('contenido') ?>
<section class="bt-seccion-sm">
    <div class="bt-contenedor texto-largo">
        <?php if (! empty($pagina['imagen_ruta'])): ?>
            <img src="<?= base_url('assets/' . esc($pagina['imagen_ruta'], 'url')) ?>" alt="<?= esc($pagina['titulo'], 'attr') ?>" class="rounded-4 mb-3 d-block" style="width:100%;max-height:420px;object-fit:cover" data-img-fallback="hide">
        <?php endif; ?>
        <?php $pid = (int) ($pagina['id'] ?? 0); ?>
        <h1 class="h3"><?= esc(t_contenido('pagina_contenido', $pid, 'titulo', $pagina['titulo'])) ?></h1>
        <?php if (! empty($pagina['resumen'])): ?><p class="fs-5 text-muted"><?= esc(t_contenido('pagina_contenido', $pid, 'resumen', $pagina['resumen'])) ?></p><?php endif; ?>
        <?php
        // El cuerpo se guarda como HTML ya saneado por SanitizadorHtml (lista blanca
        // de etiquetas/atributos). Si viniera vacio o en texto plano antiguo, lo
        // mostramos con saltos de linea escapados.
        $cuerpo = t_contenido('pagina_contenido', $pid, 'cuerpo', (string) ($pagina['cuerpo'] ?? ''));
        $esHtml = $cuerpo !== '' && $cuerpo !== strip_tags($cuerpo);
        ?>
        <div class="bt-contenido-cuerpo"><?= $esHtml ? $cuerpo : nl2br(esc($cuerpo)) ?></div>
    </div>
</section>
<style>
    .bt-contenido-cuerpo img { max-width:100%; height:auto; border-radius:.6rem; margin:1rem 0; }
    .bt-contenido-cuerpo iframe { max-width:100%; width:100%; aspect-ratio:16/9; border:0; border-radius:.6rem; margin:1rem 0; }
    .bt-contenido-cuerpo blockquote { border-left:4px solid var(--bt-verde, #4a5d23); margin:1rem 0; padding:.4rem 1rem; color:#555; background:#f6f4e4; border-radius:.3rem; }
    .bt-contenido-cuerpo h2 { margin-top:1.4rem; } .bt-contenido-cuerpo h3 { margin-top:1.1rem; }
</style>
<?= $this->endSection() ?>
