<?php

declare(strict_types=1);

namespace App\Libraries;

use stdClass;

/**
 * Portador del usuario autenticado por JWT durante una peticion de la API.
 * Lo setea el filtro ApiAuth tras validar el token y lo leen los controladores.
 * Es por-peticion (el proceso PHP muere al terminar la respuesta).
 */
class ContextoApi
{
    private static ?stdClass $usuario = null;

    public static function set(stdClass $payload): void
    {
        self::$usuario = $payload;
    }

    public static function limpiar(): void
    {
        self::$usuario = null;
    }

    public static function usuario(): ?stdClass
    {
        return self::$usuario;
    }

    public static function id(): ?int
    {
        return isset(self::$usuario->sub) ? (int) self::$usuario->sub : null;
    }

    public static function rol(): ?string
    {
        return self::$usuario->rol ?? null;
    }
}
