<?= $this->extend('layouts/panel') ?>
<?= $this->section('contenido') ?>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <div>
        <h1 class="h4 mb-0">Reseñas recibidas</h1>
        <p class="text-muted mb-0 small">Lo que opinan los viajeros de tus experiencias.</p>
    </div>
    <?php if (($calif['n'] ?? 0) > 0): ?>
        <div class="bt-glass px-3 py-2">
            <span class="fw-bold fs-5" style="color:var(--bt-naranjo)"><?= esc($calif['prom']) ?></span>
            <span class="text-warning">★</span>
            <span class="text-muted small">· <?= (int) $calif['n'] ?> reseña(s)</span>
        </div>
    <?php endif; ?>
</div>

<?php if (empty($resenas)): ?>
    <div class="bt-glass p-4 text-center text-muted">Todavía no tienes reseñas publicadas. Aparecerán aquí cuando los viajeros califiquen sus estadías.</div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($resenas as $r): ?>
            <div class="col-12 col-lg-6">
                <div class="bt-glass p-3 h-100">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <span class="text-warning fs-6"><?= str_repeat('★', (int) $r['estrellas']) . str_repeat('☆', 5 - (int) $r['estrellas']) ?></span>
                        <span class="text-muted small"><?= date('d/m/Y', strtotime((string) $r['creada_en'])) ?></span>
                    </div>
                    <?php if (! empty($r['comentario'])): ?>
                        <p class="mb-2">“<?= esc($r['comentario']) ?>”</p>
                    <?php else: ?>
                        <p class="mb-2 text-muted fst-italic">Sin comentario.</p>
                    <?php endif; ?>
                    <div class="text-muted small mb-2"><strong><?= esc($r['autor']) ?></strong> · <?= esc($r['oferta']) ?></div>

                    <?php if (! empty($r['respuesta'])): ?>
                        <div class="rounded-3 p-2 mb-2" style="background: rgba(77,109,72,0.08); border-left: 3px solid var(--bt-verde);">
                            <div class="small fw-bold" style="color:var(--bt-verde)">Tu respuesta</div>
                            <div class="small">“<?= esc($r['respuesta']) ?>”</div>
                        </div>
                    <?php endif; ?>

                    <details>
                        <summary class="small text-muted" style="cursor:pointer"><?= empty($r['respuesta']) ? 'Responder' : 'Editar respuesta' ?></summary>
                        <form method="post" action="<?= site_url('emprendedor/resenas/responder') ?>" class="mt-2">
                            <?= csrf_field() ?>
                            <input type="hidden" name="resena_id" value="<?= (int) $r['id'] ?>">
                            <textarea name="respuesta" class="form-control form-control-sm" rows="2" maxlength="1000" placeholder="Agradece o aclara lo que haga falta. Se verá en la ficha pública."><?= esc($r['respuesta'] ?? '') ?></textarea>
                            <div class="text-end mt-2">
                                <button type="submit" class="btn btn-sm btn-bt-primary">Publicar respuesta</button>
                            </div>
                        </form>
                        <?php if (! empty($r['respuesta'])): ?>
                            <form method="post" action="<?= site_url('emprendedor/resenas/responder') ?>" class="text-end mt-1"
                                  data-confirmar="¿Quitar tu respuesta a esta reseña?" data-confirmar-peligro>
                                <?= csrf_field() ?>
                                <input type="hidden" name="resena_id" value="<?= (int) $r['id'] ?>">
                                <input type="hidden" name="respuesta" value="">
                                <input type="hidden" name="accion" value="quitar">
                                <button type="submit" class="btn btn-sm btn-link text-danger p-0">Quitar respuesta</button>
                            </form>
                        <?php endif; ?>
                    </details>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?= $this->endSection() ?>
