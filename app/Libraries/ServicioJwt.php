<?php

declare(strict_types=1);

namespace App\Libraries;

use Config\Jwt as JwtConfig;
use Firebase\JWT\ExpiredException;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Firebase\JWT\SignatureInvalidException;
use RuntimeException;
use stdClass;

/**
 * Firma y validacion de los access token (JWT) de la API v1.
 *
 * - Access token: JWT HS256 de vida corta (15 min). Lleva el id, rol, nombre y
 *   correo del usuario. Se valida emisor, audiencia y expiracion.
 * - Refresh token: cadena opaca aleatoria (no JWT), de vida larga, revocable;
 *   su hash se guarda en la tabla refresh_token (ver RefreshTokenModel). Aqui
 *   solo se generan; la rotacion la orquesta el controlador de Auth.
 */
class ServicioJwt
{
    private JwtConfig $cfg;

    public function __construct()
    {
        $this->cfg = config('Jwt');

        if ($this->cfg->secret === '' || $this->cfg->secret === 'cambia-este-secreto-en-el-.env') {
            // No firmar con un secreto por defecto: es un error de configuracion.
            log_message('critical', 'JWT sin secreto configurado (jwt.secret en .env).');
            throw new RuntimeException('API mal configurada: falta el secreto JWT.');
        }
    }

    /** Emite un access token firmado para el usuario dado. */
    public function emitirAcceso(array $usuario): string
    {
        $ahora  = time();
        $nombre = trim(($usuario['nombre'] ?? '') . ' ' . ($usuario['apellidos'] ?? ''));

        $payload = [
            'iss' => $this->cfg->issuer,
            'aud' => $this->cfg->audience,
            'iat' => $ahora,
            'nbf' => $ahora,
            'exp' => $ahora + $this->cfg->accessTtl,
            'jti' => bin2hex(random_bytes(8)),
            'sub' => (int) $usuario['id'],
            'rol' => $usuario['rol'] ?? null,
            'nombre' => $nombre !== '' ? $nombre : ($usuario['nombre'] ?? ''),
            'email'  => $usuario['email'] ?? null,
        ];

        return JWT::encode($payload, $this->cfg->secret, $this->cfg->alg);
    }

    /**
     * Valida y decodifica un access token. Lanza una excepcion si es invalido,
     * expirado o con emisor/audiencia incorrectos.
     */
    public function validarAcceso(string $token): stdClass
    {
        JWT::$leeway = $this->cfg->leeway;

        try {
            $payload = JWT::decode($token, new Key($this->cfg->secret, $this->cfg->alg));
        } catch (ExpiredException $e) {
            throw new RuntimeException('token_expirado', 401, $e);
        } catch (SignatureInvalidException $e) {
            throw new RuntimeException('token_invalido', 401, $e);
        } catch (\Throwable $e) {
            throw new RuntimeException('token_invalido', 401, $e);
        }

        if (($payload->iss ?? null) !== $this->cfg->issuer
            || ($payload->aud ?? null) !== $this->cfg->audience) {
            throw new RuntimeException('token_invalido', 401);
        }

        return $payload;
    }

    /** Genera un refresh token opaco (cadena aleatoria). */
    public function nuevoRefresh(): string
    {
        return bin2hex(random_bytes(32));
    }

    /** Genera un identificador de familia para la rotacion de refresh tokens. */
    public function nuevaFamilia(): string
    {
        return bin2hex(random_bytes(16));
    }

    public function ttlAcceso(): int
    {
        return $this->cfg->accessTtl;
    }

    public function ttlRefresh(): int
    {
        return $this->cfg->refreshTtl;
    }
}
