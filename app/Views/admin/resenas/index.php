<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>

<div class="admin__panel" style="margin-bottom:16px">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <strong>Modo de moderacion:</strong>
            <?php if ($automatico): ?>
                <span class="estado estado--ok">Automatico</span>
                <div class="text-muted" style="font-size:.9em;margin-top:4px">Las resenas se publican solas al llegar. Puedes ocultar cualquiera que no corresponda.</div>
            <?php else: ?>
                <span class="estado estado--pend">Manual</span>
                <div class="text-muted" style="font-size:.9em;margin-top:4px">Cada resena queda pendiente hasta que BioTour la apruebe.</div>
            <?php endif; ?>
        </div>
        <form method="post" action="<?= site_url('admin/resenas/modo') ?>">
            <?= csrf_field() ?>
            <?php if ($automatico): ?>
                <button class="btn btn-sm btn-outline-secondary">Cambiar a manual</button>
            <?php else: ?>
                <input type="hidden" name="automatico" value="1">
                <button class="btn btn-sm btn-biotour">Activar aprobacion automatica</button>
            <?php endif; ?>
        </form>
    </div>
</div>

<p class="text-muted">Modera resenas. Las de <?= (int) $umbral ?> estrellas o menos deberian incluir evidencia (umbral supuesto).</p>

<div class="admin__panel">
    <table class="tabla-admin">
        <thead><tr><th>Oferta</th><th>Autor</th><th>Estrellas</th><th>Comentario</th><th>Evidencia</th><th>Estado</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($items as $r): ?>
            <?php
                $exigeEvidencia = (int) $r['estrellas'] <= (int) $umbral;
                $badge = $r['estado'] === 'publicada' ? 'ok' : ($r['estado'] === 'pendiente' ? 'pend' : 'no');
            ?>
            <tr>
                <td data-etq="Oferta"><?= esc($r['oferta']) ?></td>
                <td data-etq="Autor"><?= esc($r['autor']) ?></td>
                <td data-etq="Estrellas"><span class="bt-estrellas"><?= str_repeat('★', (int) $r['estrellas']) ?></span></td>
                <td data-etq="Comentario"><?= esc(recorta($r['comentario'] ?? '', 80)) ?></td>
                <td data-etq="Evidencia">
                    <?php if ((int) $r['evidencias'] > 0): ?>
                        <span class="estado estado--ok"><i data-lucide="paperclip" style="width:13px"></i> <?= (int) $r['evidencias'] ?></span>
                    <?php elseif ($exigeEvidencia): ?>
                        <span class="estado estado--no" title="Las resenas de <?= (int) $umbral ?> estrellas o menos requieren evidencia">Falta</span>
                    <?php else: ?>
                        <span class="text-muted">—</span>
                    <?php endif; ?>
                </td>
                <td data-etq="Estado"><span class="estado estado--<?= $badge ?>"><?= esc($r['estado']) ?></span></td>
                <td data-etq="Acciones">
                    <div class="d-flex gap-1 justify-content-end align-items-center flex-wrap">
                        <a href="<?= site_url('admin/resenas/' . $r['id']) ?>" class="btn btn-sm btn-outline-secondary">Ver</a>
                        <?php if ($r['estado'] === 'pendiente'): ?>
                            <form method="post" action="<?= site_url('admin/resenas/' . $r['id'] . '/moderar') ?>"><?= csrf_field() ?><input type="hidden" name="accion" value="publicar"><button class="btn btn-sm btn-biotour">Publicar</button></form>
                            <form method="post" action="<?= site_url('admin/resenas/' . $r['id'] . '/moderar') ?>"><?= csrf_field() ?><input type="hidden" name="accion" value="rechazar"><button class="btn btn-sm btn-outline-secondary">Rechazar</button></form>
                        <?php elseif ($r['estado'] === 'publicada'): ?>
                            <form method="post" action="<?= site_url('admin/resenas/' . $r['id'] . '/ocultar') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-outline-secondary">Ocultar</button></form>
                        <?php elseif ($r['estado'] === 'oculta'): ?>
                            <form method="post" action="<?= site_url('admin/resenas/' . $r['id'] . '/mostrar') ?>"><?= csrf_field() ?><button class="btn btn-sm btn-biotour">Mostrar</button></form>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (empty($items)): ?><tr><td colspan="7" class="text-muted">No hay resenas por el momento. Apareceran aqui cuando los viajeros califiquen sus experiencias.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->endSection() ?>
