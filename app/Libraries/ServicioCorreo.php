<?php

declare(strict_types=1);

namespace App\Libraries;

/**
 * Envio de correos transaccionales de BioTour (confirmaciones de reserva, aviso
 * al anfitrion, recuperacion de contraseña). Usa la clase Email de CodeIgniter
 * con plantillas HTML en app/Views/emails.
 *
 * Si no hay SMTP configurado en .env (email.SMTPHost / email.fromEmail), NO
 * intenta enviar: registra el correo en el log (comportamiento de desarrollo).
 * Asi el flujo nunca se rompe por falta de credenciales.
 */
class ServicioCorreo
{
    /** ¿Hay un remitente y transporte configurados para enviar de verdad? */
    public function habilitado(): bool
    {
        $cfg = config('Email');

        return trim($cfg->fromEmail) !== ''
            && (trim($cfg->SMTPHost) !== '' || $cfg->protocol === 'sendmail');
    }

    /**
     * Envia (o registra) un correo HTML a partir de una plantilla de emails.
     *
     * @param string $plantilla nombre de la vista en app/Views/emails (sin ext.)
     * @param array  $datos     variables para la plantilla
     */
    public function enviar(string $para, string $asunto, string $plantilla, array $datos = []): bool
    {
        $cuerpo = view('emails/' . $plantilla, $datos + ['asunto' => $asunto]);

        if (! $this->habilitado()) {
            log_message('info', "[correo no enviado · SMTP sin configurar] Para: {$para} · Asunto: {$asunto}");

            return false;
        }

        try {
            $email = service('email');
            $cfg   = config('Email');
            $email->setFrom($cfg->fromEmail, $cfg->fromName ?: 'BioTour');
            $email->setTo($para);
            $email->setSubject($asunto);
            $email->setMailType('html');
            $email->setMessage($cuerpo);

            if (! $email->send(false)) {
                log_message('error', 'Fallo envio de correo a ' . $para . ': ' . $email->printDebugger(['headers']));

                return false;
            }

            return true;
        } catch (\Throwable $e) {
            log_message('error', 'Excepcion al enviar correo: ' . $e->getMessage());

            return false;
        }
    }
}
