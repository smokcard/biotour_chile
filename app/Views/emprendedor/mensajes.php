<?= $this->extend('layouts/panel') ?>
<?= $this->section('contenido') ?>
<h1 class="h4 fw-bold mb-3">Mensajes</h1>
<?= view('components/mensajeria', [
    'conversaciones' => $conversaciones,
    'lado'           => $lado,
    'base'           => $base,
    'activaId'       => $activaId,
    'activa'         => $activa,
]) ?>
<?= $this->endSection() ?>
