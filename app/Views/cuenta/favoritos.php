<?= $this->extend('layouts/panel') ?>

<?= $this->section('contenido') ?>

<div class="bt-glass p-4 p-md-5 mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
  <div>
    <span class="badge rounded-pill px-3 py-2 mb-2" style="background: rgba(77,109,72,0.15); color: var(--bt-verde);">
      <?= tt('Panel del Viajero BioTour') ?>
    </span>
    <h1 class="display-6 fw-bold mb-1"><?= tt('Mis Favoritos') ?></h1>
    <p class="text-muted mb-0"><?= tt('Las experiencias que guardaste para decidir más tarde.') ?></p>
  </div>
  <a href="<?= site_url('buscar') ?>" class="btn btn-bt-primary btn-lg d-inline-flex align-items-center gap-2">
    <i data-lucide="compass"></i><span><?= tt('Explorar más') ?></span>
  </a>
</div>

<?= view('components/grilla_ofertas', [
    'ofertas' => $ofertas,
    'vacio'   => 'Aún no tienes favoritos. Toca el corazón en cualquier experiencia para guardarla aquí.',
]) ?>

<?= $this->endSection() ?>
