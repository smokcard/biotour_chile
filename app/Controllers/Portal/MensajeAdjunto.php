<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Models\MensajeriaModel;
use App\Models\PymeModel;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Sirve el adjunto (foto) de un mensaje de la mensajeria interna viajero<->pyme.
 * El archivo vive FUERA de public/ (writable/privado/img/mensajes/), asi que no
 * existe una URL publica que lo muestre: solo este controlador puede leerlo, y
 * solo responde si quien esta en sesion es uno de los 2 participantes de esa
 * conversacion (o devuelve 404, igual que si el adjunto no existiera).
 */
class MensajeAdjunto extends BaseController
{
    public function ver(int $mensajeId)
    {
        $men = new MensajeriaModel();
        $msg = $men->mensaje($mensajeId);
        if (! $msg || empty($msg['adjunto_ruta'])) {
            throw PageNotFoundException::forPageNotFound();
        }

        $conv = $men->conversacion((int) $msg['conversacion_id']);
        if (! $conv || ! $this->puedeVer($conv)) {
            throw PageNotFoundException::forPageNotFound();
        }

        $ruta = ruta_privada_absoluta($msg['adjunto_ruta']);
        if (! is_file($ruta)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $this->response
            ->setHeader('Content-Type', mime_content_type($ruta) ?: 'application/octet-stream')
            ->setHeader('Cache-Control', 'private, max-age=600')
            ->setBody((string) file_get_contents($ruta));
    }

    /** ¿El usuario en sesion es el viajero o el dueño de la pyme de esta conversacion? */
    private function puedeVer(array $conv): bool
    {
        $uid = (int) usuario_id();
        if ((int) $conv['viajero_id'] === $uid) {
            return true;
        }

        $pyme = (new PymeModel())->porUsuario($uid);

        return $pyme && (int) $pyme['id'] === (int) $conv['pyme_id'];
    }
}
