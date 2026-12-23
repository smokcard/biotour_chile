<?php
/** @var array $ofertas */
?>
<?php if (empty($ofertas)): ?>
    <div class="text-center py-5">
        <i data-lucide="compass" style="width:48px" class="text-muted" aria-hidden="true"></i>
        <p class="text-muted mt-2 mb-0"><?= esc(tt($vacio ?? 'No encontramos experiencias con esos filtros.')) ?></p>
    </div>
<?php else: ?>
    <div class="bt-grilla">
        <?php foreach ($ofertas as $oferta): ?>
            <?= view('components/tarjeta_oferta', ['oferta' => $oferta]) ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
