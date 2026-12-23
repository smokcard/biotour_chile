<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApi;
use App\Models\MensajeriaModel;
use App\Models\PymeModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Mensajeria interna viajero <-> emprendedor (API v1). El contacto SIEMPRE ocurre
 * dentro de la plataforma: el viajero NUNCA obtiene el telefono del emprendedor.
 * Cada usuario solo accede a sus propias conversaciones.
 */
class Mensajeria extends BaseApi
{
    /** Listado de conversaciones del usuario (segun su rol). */
    public function index(): ResponseInterface
    {
        $men = new MensajeriaModel();
        $rol = $this->rol();

        if ($rol === 'viajero') {
            $convs = $men->conversacionesDeViajero((int) $this->usuarioId());
        } elseif ($rol === 'pyme') {
            $pymeId = $this->pymeId();
            if ($pymeId === null) {
                return $this->exito([]);
            }
            $convs = $men->conversacionesDePyme($pymeId, (int) $this->usuarioId());
        } else {
            return $this->error('rol_no_permitido', 'Rol sin mensajeria.', 403);
        }

        return $this->exito(array_map(fn ($c) => $this->formatearConversacion($c, $rol), $convs));
    }

    /** Inicia (o retoma) la conversacion con el emprendedor de una oferta. Solo viajero. */
    public function iniciar(): ResponseInterface
    {
        if ($this->rol() !== 'viajero') {
            return $this->error('solo_viajero', 'Solo el viajero inicia la conversacion con el anfitrion.', 403);
        }

        $ofertaId = (int) $this->dato('oferta_id', 0);
        $oferta = \Config\Database::connect()->table('oferta')
            ->select('id, pyme_id, nombre')->where('id', $ofertaId)->get()->getRowArray();
        if (! $oferta) {
            return $this->noEncontrado('No encontramos esa oferta.');
        }

        $men = new MensajeriaModel();
        $id  = $men->buscarOcrear((int) $this->usuarioId(), (int) $oferta['pyme_id'], (int) $oferta['id'], (string) $oferta['nombre']);

        // Mensaje inicial opcional.
        $cuerpo = trim((string) $this->dato('mensaje', ''));
        if ($cuerpo !== '') {
            $men->enviar($id, (int) $this->usuarioId(), mb_substr($cuerpo, 0, 2000));
        }

        return $this->exito(['conversacion_id' => $id], 201);
    }

    /** Hilo de una conversacion propia (marca como leidos los ajenos). */
    public function ver(int $id): ResponseInterface
    {
        $men  = new MensajeriaModel();
        $conv = $men->conversacion($id);
        if (! $conv || ! $this->puedeAcceder($conv)) {
            return $this->noEncontrado('Esa conversacion no esta disponible.');
        }

        $men->marcarLeidos($id, (int) $this->usuarioId());
        $yo = (int) $this->usuarioId();

        $mensajes = array_map(fn ($m) => [
            'id'         => (int) $m['id'],
            'cuerpo'     => $m['cuerpo'],
            // La foto NO se sirve desde una URL publica: requiere el mismo Bearer
            // token de la API (el cliente debe pedirla con Authorization).
            'adjunto'    => ! empty($m['adjunto_ruta']) ? site_url('api/v1/mensajes/' . $m['id'] . '/adjunto') : null,
            'mio'        => (int) $m['autor_id'] === $yo,
            'autor'      => $m['autor_nombre'] ?? null,
            'leido'      => (bool) $m['leido'],
            'creado_en'  => $m['creado_en'],
        ], $men->hilo($id));

        return $this->exito([
            'conversacion_id' => $id,
            'asunto'          => $conv['asunto'] ?? null,
            'mensajes'        => $mensajes,
        ]);
    }

    /** Envia un mensaje (texto y/o foto adjunta) en una conversacion propia. */
    public function enviar(int $id): ResponseInterface
    {
        $men  = new MensajeriaModel();
        $conv = $men->conversacion($id);
        if (! $conv || ! $this->puedeAcceder($conv)) {
            return $this->noEncontrado('Esa conversacion no esta disponible.');
        }

        $cuerpo  = trim((string) $this->dato('cuerpo', ''));
        $adjunto = subir_imagen($this->request->getFile('adjunto'), 'mensajes', 3145728, true);

        if ($cuerpo === '' && $adjunto === null) {
            return $this->validacion(['cuerpo' => 'Escribe un mensaje o adjunta una foto.']);
        }

        $men->enviar($id, (int) $this->usuarioId(), mb_substr($cuerpo, 0, 2000), $adjunto);

        return $this->exito(['mensaje' => 'Enviado.'], 201);
    }

    /**
     * Sirve el adjunto de un mensaje SOLO a los dos participantes de su
     * conversacion (el viajero o el dueño de la pyme). El archivo vive fuera
     * de public/ (writable/privado/), asi que no hay URL publica posible.
     */
    public function adjunto(int $mensajeId): ResponseInterface
    {
        $men = new MensajeriaModel();
        $msg = $men->mensaje($mensajeId);
        if (! $msg || empty($msg['adjunto_ruta'])) {
            return $this->noEncontrado('Adjunto no encontrado.');
        }

        $conv = $men->conversacion((int) $msg['conversacion_id']);
        if (! $conv || ! $this->puedeAcceder($conv)) {
            return $this->noEncontrado('Adjunto no encontrado.');
        }

        $ruta = ruta_privada_absoluta($msg['adjunto_ruta']);
        if (! is_file($ruta)) {
            return $this->noEncontrado('Adjunto no encontrado.');
        }

        return $this->response
            ->setHeader('Content-Type', mime_content_type($ruta) ?: 'application/octet-stream')
            ->setHeader('Cache-Control', 'private, max-age=600')
            ->setBody((string) file_get_contents($ruta));
    }

    // ================= Helpers =================

    /** ¿El usuario en sesion pertenece a esta conversacion? */
    private function puedeAcceder(array $conv): bool
    {
        if ($this->rol() === 'viajero') {
            return (int) $conv['viajero_id'] === (int) $this->usuarioId();
        }
        if ($this->rol() === 'pyme') {
            return $this->pymeId() !== null && (int) $conv['pyme_id'] === $this->pymeId();
        }

        return false;
    }

    private function pymeId(): ?int
    {
        static $id = false;
        if ($id === false) {
            $pyme = (new PymeModel())->porUsuario((int) $this->usuarioId());
            $id = $pyme ? (int) $pyme['id'] : null;
        }

        return $id;
    }

    private function formatearConversacion(array $c, string $rol): array
    {
        return [
            'id'             => (int) $c['id'],
            'titular'        => $rol === 'viajero'
                ? ($c['pyme_nombre'] ?? 'Anfitrion')
                : ($c['viajero_nombre'] ?? 'Viajero'),
            'oferta'         => $c['oferta_nombre'] ?? null,
            'asunto'         => $c['asunto'] ?? null,
            'ultimo'         => $c['ultimo'] ?? '',
            'ultimo_en'      => $c['ultimo_en'] ?? ($c['actualizada_en'] ?? null),
            'no_leidos'      => (int) ($c['no_leidos'] ?? 0),
            'actualizada_en' => $c['actualizada_en'] ?? null,
        ];
    }
}
