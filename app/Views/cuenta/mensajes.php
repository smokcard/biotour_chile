<?= $this->extend('layouts/panel') ?>
<?= $this->section('contenido') ?>
<?= view('components/mensajeria', [
    'conversaciones' => $conversaciones,
    'lado'           => $lado,
    'base'           => $base,
    'activaId'       => $activaId,
    'activa'         => $activa,
]) ?>
<?= $this->endSection() ?>
