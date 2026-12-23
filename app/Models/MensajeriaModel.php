<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Mensajeria interna viajero <-> pyme (emprendedor). El contacto SIEMPRE ocurre
 * dentro de la plataforma: el viajero nunca obtiene el telefono del emprendedor.
 *
 * conversacion.viajero_id = usuario.id del viajero · conversacion.pyme_id = pyme.id
 * mensaje.autor_id = usuario.id del autor (viajero o usuario dueño de la pyme).
 */
class MensajeriaModel extends Model
{
    protected $table      = 'conversacion';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    /** Conversaciones del viajero (usuario.id), con pyme, oferta, ultimo mensaje y no leidos. */
    public function conversacionesDeViajero(int $usuarioViajeroId): array
    {
        return $this->bandeja('c.viajero_id', $usuarioViajeroId, $usuarioViajeroId);
    }

    /** Conversaciones de una pyme (pyme.id), con viajero, oferta, ultimo mensaje y no leidos. */
    public function conversacionesDePyme(int $pymeId, int $usuarioPymeId): array
    {
        return $this->bandeja('c.pyme_id', $pymeId, $usuarioPymeId);
    }

    private function bandeja(string $campo, int $valor, int $usuarioActual): array
    {
        $db = $this->db;
        $rows = $db->table('conversacion c')
            ->select('c.*, p.nombre_fantasia AS pyme_nombre, u.nombre AS viajero_nombre, o.nombre AS oferta_nombre')
            ->join('pyme p', 'p.id = c.pyme_id', 'left')
            ->join('usuario u', 'u.id = c.viajero_id', 'left')
            ->join('oferta o', 'o.id = c.oferta_id', 'left')
            ->where($campo, $valor)
            ->orderBy('c.actualizada_en', 'DESC')
            ->get()->getResultArray();

        foreach ($rows as &$r) {
            $ult = $db->table('mensaje')->where('conversacion_id', (int) $r['id'])->orderBy('creado_en', 'DESC')->limit(1)->get()->getRowArray();
            $cuerpoUlt      = trim((string) ($ult['cuerpo'] ?? ''));
            $r['ultimo']    = $cuerpoUlt !== '' ? $cuerpoUlt : (! empty($ult['adjunto_ruta']) ? '📷 Foto' : '');
            $r['ultimo_en'] = $ult['creado_en'] ?? $r['actualizada_en'];
            $r['no_leidos'] = (int) $db->table('mensaje')
                ->where('conversacion_id', (int) $r['id'])
                ->where('autor_id !=', $usuarioActual)
                ->where('leido', 0)
                ->countAllResults();
        }

        return $rows;
    }

    public function conversacion(int $id): ?array
    {
        return $this->find($id);
    }

    /* -------- Panel de administracion (solo lectura) -------- */

    /** Todas las conversaciones, con viajero, pyme, oferta, ultimo mensaje y total. */
    public function adminBandeja(): array
    {
        $db   = $this->db;
        $rows = $db->table('conversacion c')
            ->select('c.id, c.asunto, c.actualizada_en, p.nombre_fantasia AS pyme_nombre, u.nombre AS viajero_nombre, o.nombre AS oferta_nombre')
            ->join('pyme p', 'p.id = c.pyme_id', 'left')
            ->join('usuario u', 'u.id = c.viajero_id', 'left')
            ->join('oferta o', 'o.id = c.oferta_id', 'left')
            ->orderBy('c.actualizada_en', 'DESC')
            ->get()->getResultArray();

        foreach ($rows as &$r) {
            $ult            = $db->table('mensaje')->where('conversacion_id', (int) $r['id'])->orderBy('creado_en', 'DESC')->limit(1)->get()->getRowArray();
            $cuerpoUlt      = trim((string) ($ult['cuerpo'] ?? ''));
            $r['ultimo']    = $cuerpoUlt !== '' ? $cuerpoUlt : (! empty($ult['adjunto_ruta']) ? '📷 Foto' : '');
            $r['ultimo_en'] = $ult['creado_en'] ?? $r['actualizada_en'];
            $r['total']     = (int) $db->table('mensaje')->where('conversacion_id', (int) $r['id'])->countAllResults();
        }

        return $rows;
    }

    /** Cabecera de una conversacion para el admin (con nombres). */
    public function adminConversacion(int $id): ?array
    {
        $c = $this->db->table('conversacion c')
            ->select('c.*, p.nombre_fantasia AS pyme_nombre, u.nombre AS viajero_nombre, o.nombre AS oferta_nombre')
            ->join('pyme p', 'p.id = c.pyme_id', 'left')
            ->join('usuario u', 'u.id = c.viajero_id', 'left')
            ->join('oferta o', 'o.id = c.oferta_id', 'left')
            ->where('c.id', $id)
            ->get()->getRowArray();

        return $c ?: null;
    }

    /** Un mensaje puntual (para resolver su conversacion antes de servir su adjunto). */
    public function mensaje(int $id): ?array
    {
        return $this->db->table('mensaje')->where('id', $id)->get()->getRowArray() ?: null;
    }

    /** Mensajes de una conversacion, con nombre del autor. */
    public function hilo(int $conversacionId): array
    {
        return $this->db->table('mensaje m')
            ->select('m.*, u.nombre AS autor_nombre')
            ->join('usuario u', 'u.id = m.autor_id', 'left')
            ->where('m.conversacion_id', $conversacionId)
            ->orderBy('m.creado_en', 'ASC')
            ->get()->getResultArray();
    }

    /** Busca la conversacion viajero+pyme+oferta o la crea. Devuelve su id. */
    public function buscarOcrear(int $usuarioViajeroId, int $pymeId, ?int $ofertaId, string $asunto): int
    {
        $b = $this->db->table('conversacion')
            ->where('viajero_id', $usuarioViajeroId)
            ->where('pyme_id', $pymeId);
        $ofertaId ? $b->where('oferta_id', $ofertaId) : $b->where('oferta_id', null);
        $existe = $b->get()->getRowArray();
        if ($existe) {
            return (int) $existe['id'];
        }

        $this->db->table('conversacion')->insert([
            'viajero_id'     => $usuarioViajeroId,
            'pyme_id'        => $pymeId,
            'oferta_id'      => $ofertaId,
            'asunto'         => mb_substr($asunto, 0, 150),
            'creada_en'      => date('Y-m-d H:i:s'),
            'actualizada_en' => date('Y-m-d H:i:s'),
        ]);

        return (int) $this->db->insertID();
    }

    public function enviar(int $conversacionId, int $autorId, string $cuerpo, ?string $adjuntoRuta = null): void
    {
        $this->db->table('mensaje')->insert([
            'conversacion_id' => $conversacionId,
            'autor_id'        => $autorId,
            'cuerpo'          => $cuerpo,
            'adjunto_ruta'    => $adjuntoRuta,
            'leido'           => 0,
            'creado_en'       => date('Y-m-d H:i:s'),
        ]);
        $this->db->table('conversacion')->where('id', $conversacionId)->update(['actualizada_en' => date('Y-m-d H:i:s')]);

        $this->notificarPush($conversacionId, $autorId, $cuerpo, $adjuntoRuta);
    }

    /**
     * Push al OTRO participante de la conversacion (al viajero si escribio la pyme,
     * o al dueño de la pyme si escribio el viajero). Totalmente resiliente: ningun
     * fallo aqui interrumpe el envio del mensaje.
     */
    private function notificarPush(int $conversacionId, int $autorId, string $cuerpo, ?string $adjuntoRuta): void
    {
        try {
            $conv = $this->db->table('conversacion')->where('id', $conversacionId)->get()->getRowArray();
            if (! $conv) {
                return;
            }

            $viajeroId = (int) $conv['viajero_id'];
            if ($autorId === $viajeroId) {
                $pyme         = $this->db->table('pyme')->select('usuario_id')->where('id', (int) $conv['pyme_id'])->get()->getRowArray();
                $destinatario = $pyme ? (int) $pyme['usuario_id'] : 0;
            } else {
                $destinatario = $viajeroId;
            }
            if ($destinatario <= 0 || $destinatario === $autorId) {
                return;
            }

            $autor  = $this->db->table('usuario')->select('nombre')->where('id', $autorId)->get()->getRowArray();
            $titulo = ! empty($autor['nombre']) ? (string) $autor['nombre'] : 'Nuevo mensaje';

            $cuerpo = trim($cuerpo);
            $texto  = $cuerpo !== '' ? mb_substr($cuerpo, 0, 140) : ($adjuntoRuta ? '📷 Foto' : 'Te escribio un mensaje.');

            (new \App\Libraries\ServicioPush())->enviarAUsuario(
                $destinatario,
                $titulo,
                $texto,
                ['tipo' => 'mensaje', 'conversacion_id' => $conversacionId]
            );
        } catch (\Throwable $e) {
            log_message('error', '[push] fallo al notificar mensaje: ' . $e->getMessage());
        }
    }

    /** Marca como leidos los mensajes de la conversacion que NO escribio el usuario actual. */
    public function marcarLeidos(int $conversacionId, int $usuarioActual): void
    {
        $this->db->table('mensaje')
            ->where('conversacion_id', $conversacionId)
            ->where('autor_id !=', $usuarioActual)
            ->where('leido', 0)
            ->update(['leido' => 1]);
    }
}
