<!DOCTYPE html>
<html lang="es-CL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Página no encontrada · BioTour</title>
    <?php $raiz = function_exists('base_url') ? rtrim(base_url('/'), '/') . '/' : '/'; ?>
    <link rel="stylesheet" href="<?= $raiz ?>assets/css/app.css">
    <link rel="icon" href="<?= $raiz ?>assets/img/favicon.svg" type="image/svg+xml">
</head>
<body style="min-height:100svh; display:grid; place-items:center; text-align:center; padding:2rem; background:var(--bt-crema)">
    <div style="max-width:32rem">
        <p class="acento-script" style="font-size:2.6rem; color:var(--bt-dorado); margin-bottom:.25rem">Ups…</p>
        <h1 class="h2">404 · No encontramos esta página</h1>
        <p class="text-muted">Puede que el enlace esté roto o que la experiencia ya no exista.</p>
        <div class="d-flex flex-wrap gap-2 justify-content-center mt-3">
            <a class="btn btn-biotour" href="<?= $raiz ?>">Volver al inicio</a>
            <a class="btn btn-outline-biotour" href="<?= $raiz ?>buscar">Explorar experiencias</a>
        </div>
    </div>
</body>
</html>
