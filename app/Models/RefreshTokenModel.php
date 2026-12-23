<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Refresh tokens de la API (tabla refresh_token). Solo se guarda el hash del
 * token; el token en claro vive unicamente en el cliente. Implementa rotacion
 * con deteccion de reuso: si llega un refresh ya rotado, se revoca su familia.
 */
class RefreshTokenModel extends Model
{
    protected $table         = 'refresh_token';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'usuario_id', 'token_hash', 'familia', 'expira_en', 'revocado',
        'reemplazado_por', 'user_agent', 'ip', 'creado_en', 'usado_en',
    ];

    public static function hash(string $token): string
    {
        return hash('sha256', $token);
    }

    /** Registra un refresh token recien emitido. */
    public function registrar(int $usuarioId, string $token, string $familia, int $ttl, ?string $userAgent, ?string $ip): void
    {
        $this->insert([
            'usuario_id' => $usuarioId,
            'token_hash' => self::hash($token),
            'familia'    => $familia,
            'expira_en'  => date('Y-m-d H:i:s', time() + $ttl),
            'revocado'   => 0,
            'user_agent' => $userAgent ? mb_substr($userAgent, 0, 255) : null,
            'ip'         => $ip,
            'creado_en'  => date('Y-m-d H:i:s'),
        ]);
    }

    public function porToken(string $token): ?array
    {
        return $this->where('token_hash', self::hash($token))->first();
    }

    /** ¿El registro esta vigente (no revocado y no expirado)? */
    public function vigente(array $registro): bool
    {
        return (int) $registro['revocado'] === 0
            && strtotime($registro['expira_en']) > time();
    }

    /** Marca un token como usado y reemplazado por otro (rotacion). */
    public function rotar(int $id, string $nuevoToken): void
    {
        $this->update($id, [
            'revocado'        => 1,
            'reemplazado_por' => self::hash($nuevoToken),
            'usado_en'        => date('Y-m-d H:i:s'),
        ]);
    }

    /** Revoca toda una familia (deteccion de reuso / logout global). */
    public function revocarFamilia(string $familia): void
    {
        $this->where('familia', $familia)->set('revocado', 1)->update();
    }

    /** Revoca un token puntual (logout). */
    public function revocar(string $token): void
    {
        $this->where('token_hash', self::hash($token))->set('revocado', 1)->update();
    }

    /** Limpieza: borra tokens expirados hace mas de 7 dias. */
    public function purgar(): void
    {
        $this->where('expira_en <', date('Y-m-d H:i:s', time() - 604800))->delete();
    }
}
