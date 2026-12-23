<!DOCTYPE html>
<html lang="es-CL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Sin conexion · BioTour Gestión</title>
    <meta name="theme-color" content="#243318">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css') ?>">
</head>
<body style="min-height:100svh; display:grid; place-items:center; background:var(--bt-verde-oscuro); color:#fff; text-align:center; padding:2rem">
    <div style="max-width:28rem">
        <div style="font-size:3rem">📡</div>
        <h1 style="color:#fff; font-family:var(--bt-font-serif)">Sin conexion</h1>
        <p style="color:#d8e0cb">No pudimos conectar con BioTour Gestión. Reintenta cuando vuelvas a tener internet.</p>
        <p style="color:#9bb08a; font-size:.85rem">Por seguridad, la app no guarda datos del panel sin conexion.</p>
        <button data-reload class="btn btn-biotour mt-2">Reintentar</button>
    </div>
</body>
</html>
