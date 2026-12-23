<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApi;
use App\Models\DispositivoPushModel;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

/**
 * Registro de dispositivos para notificaciones push (Expo) de cualquier usuario
 * autenticado (viajero o pyme). La app manda su token al iniciar sesion y lo
 * borra al cerrarla. El envio real lo hace App\Libraries\ServicioPush contra el
 * Expo Push Service; aqui solo se guarda/borra el token por usuario.
 *
 * El emprendedor tiene su propio endpoint en Emprendedor\Dispositivos; este sirve
 * al viajero (y vale para cualquier rol), montado en /api/v1/dispositivo.
 */
class Dispositivos extends BaseApi
{
    /** Registra el token push del dispositivo actual para el usuario en sesion. */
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
