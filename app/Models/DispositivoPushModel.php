<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Tokens de notificaciones push (Expo) por dispositivo. El envio se resuelve por
 * usuario_id (un usuario puede tener varios dispositivos). Vale para las dos apps.
 */
class DispositivoPushModel extends Model
{
    protected $table      = 'dispositivo_push';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['usuario_id', 'token', 'plataforma', 'creado_en', 'actualizado_en'];

    /**
     * Registra (o reasigna) un token. Si el token ya existe se actualiza su dueño
     * y la fecha; asi un dispositivo que cambia de cuenta no duplica filas.
     */
    public function registrar(int $usuarioId, string $token, ?string $plataforma = null): void
    {
        $token = trim($token);
        if ($token === '') {
            return;
        }

        $ahora     = date('Y-m-d H:i:s');
        $existente = $this->where('token', $token)->first();

        if ($existente) {
            $this->where('token', $token)->set([
                'usuario_id'     => $usuarioId,
                'plataforma'     => $plataforma,
                'actualizado_en' => $ahora,
            ])->update();

            return;
        }

        $this->insert([
            'usuario_id'     => $usuarioId,
            'token'          => $token,
            'plataforma'     => $plataforma,
            'creado_en'      => $ahora,
            'actualizado_en' => $ahora,
        ]);
    }

    /** Elimina un token (p. ej. al cerrar sesion en ese dispositivo). */
    public function eliminarPorToken(string $token): void
    {
        $token = trim($token);
        if ($token !== '') {
            $this->where('token', $token)->delete();
        }
    }

    /** @return list<string> tokens activos de un usuario. */
    public function tokensDeUsuario(int $usuarioId): array
    {
        $filas = $this->select('token')->where('usuario_id', $usuarioId)->findAll();

        return array_values(array_filter(array_map(static fn ($f) => (string) $f['token'], $filas)));
    }
}
