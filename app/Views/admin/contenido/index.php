<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>
<?php $urlTipo = ['blog' => 'blog', 'ruta' => 'rutas', 'evento' => 'eventos']; ?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <p class="text-muted mb-0">Crea y edita el contenido editorial del portal (blog, rutas y eventos) con el editor de BioTour.</p>
    <a class="btn btn-biotour" href="<?= site_url('admin/contenido/nuevo') ?>"><i data-lucide="plus" style="width:16px"></i> Nueva publicación</a>
</div>
<div class="admin__panel">
    <table class="tabla-admin">
        <thead><tr><th>Titulo</th><th>Tipo</th><th>Estado</th><th>Creado</th><th>Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($items as $i): $pub = ($i['estado_cod'] ?? '') === 'publicada'; ?>
            <tr>
                <td data-etq="Titulo"><strong><?= esc($i['titulo']) ?></strong></td>
                <td data-etq="Tipo"><span class="badge bg-light text-dark text-capitalize"><?= esc($i['tipo']) ?></span></td>
                <td data-etq="Estado">
                    <?php if ($pub): ?><span class="estado estado--ok">Publicada</span><?php else: ?><span class="estado estado--pend">Borrador</span><?php endif; ?>
                </td>
                <td data-etq="Creado"><?= esc(date('d/m/Y', strtotime((string) $i['creado_en']))) ?></td>
                <td data-etq="Acciones">
                    <div class="d-flex flex-wrap gap-1">
                        <a class="btn btn-sm btn-outline-secondary" href="<?= site_url('admin/contenido/' . (int) $i['id'] . '/editar') ?>"><i data-lucide="pencil" style="width:14px"></i> Editar</a>
                        <?php if ($pub): ?>
                            <a class="btn btn-sm btn-outline-secondary" target="_blank" rel="noopener" href="<?= site_url(($urlTipo[$i['tipo']] ?? $i['tipo']) . '/' . esc($i['slug'], 'url')) ?>"><i data-lucide="external-link" style="width:14px"></i></a>
                        <?php endif; ?>
                        <form method="post" action="<?= site_url('admin/contenido/' . (int) $i['id'] . '/eliminar') ?>" data-confirmar="¿Eliminar &quot;<?= esc($i['titulo'], 'attr') ?>&quot;? No se puede deshacer." data-confirmar-titulo="Eliminar contenido" data-confirmar-ok="Eliminar" data-confirmar-peligro>
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger"><i data-lucide="trash-2" style="width:14px"></i></button>
                        </form>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?><tr><td colspan="5" class="text-muted">Sin publicaciones. El portal muestra "Próximamente" en blog/rutas/eventos.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
