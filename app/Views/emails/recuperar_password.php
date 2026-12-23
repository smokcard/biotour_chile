<?= $this->include('emails/_cabecera') ?>

<h1 style="font-size:20px;margin:0 0 14px;color:#2b3a1f;">Restablecer tu contraseña</h1>
<p style="margin:0 0 14px;line-height:1.6;">
Recibimos una solicitud para restablecer la contraseña de tu cuenta en BioTour. Si fuiste tú, usa el siguiente botón. El enlace vence en 1 hora.
</p>

<p style="margin:0 0 18px;">
<a href="<?= esc($url, 'attr') ?>" style="display:inline-block;background:#4a5d23;color:#f6f4e4;text-decoration:none;padding:12px 22px;border-radius:8px;font-weight:bold;">Crear nueva contraseña</a>
</p>

<p style="margin:0 0 6px;line-height:1.6;color:#6b7a52;font-size:13px;">
Si el botón no funciona, copia y pega este enlace en tu navegador:<br>
<span style="word-break:break-all;"><?= esc($url) ?></span>
</p>
<p style="margin:14px 0 0;line-height:1.6;color:#6b7a52;font-size:13px;">
Si no solicitaste este cambio, puedes ignorar este correo; tu contraseña seguirá igual.
</p>

<?= $this->include('emails/_pie') ?>
