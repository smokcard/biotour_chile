<?= $this->include('emails/_cabecera') ?>

<h1 style="font-size:20px;margin:0 0 14px;color:#2b3a1f;">¡Tu reserva fue confirmada!</h1>
<p style="margin:0 0 14px;line-height:1.6;">
Hola <?= esc($viajero ?? 'viajero') ?>, el anfitrión confirmó tu reserva en BioTour. Estos son los detalles:
</p>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border:1px solid #e3e6d4;border-radius:10px;margin:0 0 18px;">
<tr><td style="padding:14px 18px;">
<p style="margin:0 0 6px;"><strong>Experiencia:</strong> <?= esc($oferta) ?></p>
<p style="margin:0 0 6px;"><strong>Código:</strong> <?= esc($codigo) ?></p>
<p style="margin:0 0 6px;"><strong>Fechas:</strong> <?= esc($fechaInicio) ?> → <?= esc($fechaFin) ?></p>
<p style="margin:0 0 6px;"><strong>Personas:</strong> <?= esc((string) $personas) ?></p>
<p style="margin:0;"><strong>Palabra clave de confirmación:</strong> <?= esc($palabra) ?></p>
</td></tr>
</table>

<p style="margin:0 0 18px;line-height:1.6;">
Coordina el pago y los últimos detalles con tu anfitrión por los mensajes de la plataforma. BioTour no cobra comisión.
</p>

<?php if (! empty($calendarUrl)): ?>
<p style="margin:0 0 10px;">
<a href="<?= esc($calendarUrl, 'attr') ?>" style="display:inline-block;background:#4a5d23;color:#f6f4e4;text-decoration:none;padding:12px 22px;border-radius:8px;font-weight:bold;">Añadir a Google Calendar</a>
</p>
<?php endif; ?>
<?php if (! empty($url)): ?>
<p style="margin:0;">
<a href="<?= esc($url, 'attr') ?>" style="color:#4a5d23;">Ver la reserva en mi cuenta</a>
</p>
<?php endif; ?>

<?= $this->include('emails/_pie') ?>
