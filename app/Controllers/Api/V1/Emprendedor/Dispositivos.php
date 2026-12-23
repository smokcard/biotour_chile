<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1\Emprendedor;

use App\Models\DispositivoPushModel;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

/**
 * Registro de dispositivos para notificaciones push (Expo) del emprendedor.
 * La app manda su token al iniciar sesion y lo borra al cerrarla.
 */
class Dispositivos extends BaseEmprendedor
{
    /** Registra el token push del dispositivo actual para el usuario autenticado. */
    public function registrar(): ResponseInterface
    {
        $token = trim((string) $this->dato('token', ''));
        if ($token === '') {
            return $this->validacion(['token' => 'Falta el token del dispositivo.']);
        }

        $plataforma = (string) $this->dato('plataforma', '');
        $plataforma = $plataforma !== '' ? mb_substr($plataforma, 0, 20) : null;

        // Resiliente: si la tabla aun no se ha migrado, no rompemos el login de la app.
        try {
            (new DispositivoPushModel())->registrar((int) $this->usuarioId(), $token, $plataforma);
        } catch (Throwable $e) {
            log_message('error', '[push] no se pudo registrar el dispositivo: ' . $e->getMessage());
        }

        return $this->exito(['mensaje' => 'Dispositivo registrado.']);
    }

    /** Elimina el token push (al cerrar sesion en este dispositivo). */
    public function eliminar(): ResponseInterface
    {
        $token = trim((string) $this->dato('token', ''));
        if ($token !== '') {
            try {
                (new DispositivoPushModel())->eliminarPorToken($token);
            } catch (Throwable $e) {
                log_message('error', '[push] no se pudo eliminar el dispositivo: ' . $e->getMessage());
            }
        }

        return $this->exito(['mensaje' => 'Dispositivo eliminado.']);
    }
}
