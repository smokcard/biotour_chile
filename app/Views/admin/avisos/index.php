<?= $this->extend('layouts/admin') ?>
<?= $this->section('contenido') ?>

<p class="text-muted">Manda una notificación push a las apps móviles de las pymes y/o los viajeros. Solo llega a quienes tienen la app instalada y con sesión iniciada.</p>

<div class="admin__panel" style="margin-bottom:16px">
    <div class="d-flex flex-wrap gap-4">
        <div>
            <div class="text-muted" style="font-size:.85em">Dispositivos de pymes</div>
            <strong style="font-size:1.4em"><?= (int) $conteos['pyme'] ?></strong>
        </div>
        <div>
            <div class="text-muted" style="font-size:.85em">Dispositivos de viajeros</div>
            <strong style="font-size:1.4em"><?= (int) $conteos['viajero'] ?></strong>
        </div>
    </div>
    <?php if (($conteos['pyme'] + $conteos['viajero']) === 0): ?>
        <div class="text-muted" style="font-size:.9em;margin-top:8px">Aún no hay dispositivos registrados. Aparecerán cuando los usuarios instalen la app y abran sesión.</div>
    <?php endif; ?>
</div>

<div class="admin__panel">
    <form method="post" action="<?= site_url('admin/avisos/enviar') ?>" data-confirmar="¿Enviar este aviso push ahora? Se envia al instante a los dispositivos." data-confirmar-titulo="Enviar aviso push" data-confirmar-ok="Enviar ahora">
        <?= csrf_field() ?>

        <div style="margin-bottom:14px">
            <label class="form-label fw-semibold">Enviar a</label>
            <select name="audiencia" class="form-select" required>
                <option value="">Elige una audiencia…</option>
                <option value="pyme">Pymes (<?= (int) $conteos['pyme'] ?> disp.)</option>
                <option value="viajero">Viajeros (<?= (int) $conteos['viajero'] ?> disp.)</option>
                <option value="todos">Todos (<?= (int) ($conteos['pyme'] + $conteos['viajero']) ?> disp.)</option>
            </select>
        </div>

        <div style="margin-bottom:14px">
            <label class="form-label fw-semibold">Titulo</label>
            <input type="text" name="titulo" class="form-control" maxlength="80" placeholder="Ej: Nuevas experiencias en el Biobío" required value="<?= esc(old('titulo')) ?>">
        </div>

        <div style="margin-bottom:14px">
            <label class="form-label fw-semibold">Mensaje</label>
            <textarea name="cuerpo" class="form-control" rows="3" maxlength="180" placeholder="Texto corto que vera el usuario en la notificacion." required><?= esc(old('cuerpo')) ?></textarea>
            <div class="text-muted" style="font-size:.85em;margin-top:4px">Maximo 180 caracteres. Se envia al instante.</div>
        </div>

        <button class="btn btn-biotour" type="submit">
            <i data-lucide="send" style="width:16px;vertical-align:-3px"></i> Enviar aviso
        </button>
    </form>
</div>

<?= $this->endSection() ?>
