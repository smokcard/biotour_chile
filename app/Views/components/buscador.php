<?php
/**
 * Buscador reutilizable. En escritorio: barra horizontal de 5 campos + boton.
 * En movil: boton "¿Que buscas?" que abre una hoja inferior con los filtros.
 * @var array $categorias
 * @var array $comunas
 * @var array $valores (opcional: valores actuales del formulario)
 */
$v = $valores ?? [];
?>
<form class="bt-buscador" method="get" action="<?= site_url('buscar') ?>" role="search" aria-label="Buscar experiencias">
    <!-- Movil: disparador de hoja inferior -->
    <div class="bt-buscador__movil">
        <button class="btn btn-biotour w-100 d-flex align-items-center gap-2 justify-content-center" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#hojaBuscar">
            <i data-lucide="search" style="width:18px" aria-hidden="true"></i> <?= tt('¿Que buscas?') ?>
        </button>
    </div>

    <!-- Escritorio/tablet: campos -->
    <div class="bt-buscador__campos row g-2 align-items-end">
        <div class="col-12 col-md-6 col-lg">
            <label class="form-label" for="b_cat"><?= tt('Qué quieres hacer') ?></label>
            <select class="form-select" id="b_cat" name="categoria">
                <option value=""><?= tt('Todas las categorias') ?></option>
                <?php foreach ($categorias as $c): ?>
                    <option value="<?= esc($c['slug'], 'attr') ?>" <?= (($v['categoria'] ?? '') === $c['slug']) ? 'selected' : '' ?>><?= esc(t_contenido('categoria', (int)($c['id'] ?? 0), 'nombre', $c['nombre'])) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-12 col-md-6 col-lg">
            <label class="form-label" for="b_com"><?= tt('Dónde') ?></label>
            <select class="form-select" id="b_com" name="comuna">
                <option value=""><?= tt('Toda la provincia') ?></option>
                <?php foreach ($comunas as $c): if (empty($c['habilitada'])) { continue; } ?>
                    <option value="<?= esc($c['slug'], 'attr') ?>" <?= (($v['comuna'] ?? '') === $c['slug']) ? 'selected' : '' ?>><?= esc(t_contenido('comuna', (int)($c['id'] ?? 0), 'nombre', $c['nombre'])) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-6 col-md-4 col-lg">
            <label class="form-label" for="b_ini"><?= tt('Desde') ?></label>
            <input type="date" class="form-control" id="b_ini" name="fecha_inicio" value="<?= esc($v['fecha_inicio'] ?? '', 'attr') ?>">
        </div>
        <div class="col-6 col-md-4 col-lg">
            <label class="form-label" for="b_fin"><?= tt('Hasta') ?></label>
            <input type="date" class="form-control" id="b_fin" name="fecha_fin" value="<?= esc($v['fecha_fin'] ?? '', 'attr') ?>">
        </div>
        <div class="col-6 col-md-4 col-lg-2">
            <label class="form-label" for="b_per"><?= tt('Personas') ?></label>
            <input type="number" min="1" max="50" class="form-control" id="b_per" name="personas" value="<?= esc($v['personas'] ?? '', 'attr') ?>" placeholder="2">
        </div>
        <div class="col-6 col-lg-auto">
            <label class="form-label d-none d-lg-block">&nbsp;</label>
            <button class="btn btn-biotour w-100 d-flex align-items-center gap-2 justify-content-center" type="submit">
                <i data-lucide="search" style="width:18px" aria-hidden="true"></i> <?= tt('Buscar') ?>
            </button>
        </div>
    </div>
</form>

<!-- Hoja inferior movil -->
<div class="offcanvas offcanvas-bottom" tabindex="-1" id="hojaBuscar" aria-label="Filtros de busqueda" style="height:auto; max-height:85svh; border-radius:1.25rem 1.25rem 0 0;">
    <div class="offcanvas-header">
        <h2 class="h5 mb-0"><?= tt('Buscar') ?></h2>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Cerrar"></button>
    </div>
    <div class="offcanvas-body">
        <form method="get" action="<?= site_url('buscar') ?>" class="d-grid gap-3">
            <div>
                <label class="form-label" for="m_cat"><?= tt('Qué quieres hacer') ?></label>
                <select class="form-select" id="m_cat" name="categoria">
                    <option value=""><?= tt('Todas las categorias') ?></option>
                    <?php foreach ($categorias as $c): ?><option value="<?= esc($c['slug'], 'attr') ?>"><?= esc(t_contenido('categoria', (int)($c['id'] ?? 0), 'nombre', $c['nombre'])) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label" for="m_com"><?= tt('Dónde') ?></label>
                <select class="form-select" id="m_com" name="comuna">
                    <option value=""><?= tt('Toda la provincia') ?></option>
                    <?php foreach ($comunas as $c): if (empty($c['habilitada'])) { continue; } ?><option value="<?= esc($c['slug'], 'attr') ?>"><?= esc(t_contenido('comuna', (int)($c['id'] ?? 0), 'nombre', $c['nombre'])) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="row g-2">
                <div class="col-6"><label class="form-label" for="m_ini"><?= tt('Desde') ?></label><input type="date" class="form-control" id="m_ini" name="fecha_inicio"></div>
                <div class="col-6"><label class="form-label" for="m_fin"><?= tt('Hasta') ?></label><input type="date" class="form-control" id="m_fin" name="fecha_fin"></div>
            </div>
            <div><label class="form-label" for="m_per"><?= tt('Personas') ?></label><input type="number" min="1" max="50" class="form-control" id="m_per" name="personas" placeholder="2"></div>
            <button class="btn btn-biotour btn-lg" type="submit"><?= tt('Buscar') ?></button>
        </form>
    </div>
</div>
