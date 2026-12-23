<?= $this->include('emails/_cabecera') ?>

<h1 style="font-size:20px;margin:0 0 14px;color:#2b3a1f;">Nueva solicitud de reserva</h1>
<p style="margin:0 0 14px;line-height:1.6;">
Hola <?= esc($anfitrion ?? 'anfitrión') ?>, recibiste una nueva solicitud de reserva en BioTour.
</p>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e3e6d4;border-radius:10px;margin:0 0 18px;">
<tr><td style="padding:14px 18px;">
<p style="margin:0 0 6px;"><strong>Experiencia:</strong> <?= esc($oferta) ?></p>
<p style="margin:0 0 6px;"><strong>Código:</strong> <?= esc($codigo) ?></p>
<p style="margin:0 0 6px;"><strong>Fechas:</strong> <?= esc($fechaInicio) ?> → <?= esc($fechaFin) ?></p>
<p style="margin:0 0 6px;"><strong>Personas:</strong> <?= esc((string) $personas) ?></p>
<p style="margin:0;"><strong>Monto estimado:</strong> <?= esc($monto) ?></p>
</td></tr>
</table>

<p style="margin:0 0 20px;line-height:1.6;">
Revisa la solicitud y, si la apruebas, el viajero tendrá el plazo para coordinar el pago contigo por la plataforma.
</p>

<p style="margin:0 0 8px;">
<a href="<?= esc($url, 'attr') ?>" style="display:inline-block;background:#4a5d23;color:#f6f4e4;text-decoration:none;padding:12px 22px;border-radius:8px;font-weight:bold;">Ver mis reservas</a>
</p>

<?= $this->include('emails/_pie') ?>
