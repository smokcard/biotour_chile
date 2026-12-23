<?php

declare(strict_types=1);

/**
 * Helpers de sesion y roles. El otro modulo puede reutilizarlos para leer el
 * usuario autenticado y su rol (ver docs/INTEGRACION.md seccion 5).
 */

if (! function_exists('usuario_actual')) {
    /** Devuelve el array del usuario en sesion o null. */
    function usuario_actual(): ?array
    {
        $u = session()->get('usuario');

        return is_array($u) ? $u : null;
    }
}

if (! function_exists('usuario_id')) {
    function usuario_id(): ?int
    {
        $u = usuario_actual();

        return isset($u['id']) ? (int) $u['id'] : null;
    }
}

if (! function_exists('rol_actual')) {
    /** Codigo del rol en sesion: viajero | pyme | administradora | null. */
    function rol_actual(): ?string
    {
        $u = usuario_actual();

        return $u['rol'] ?? null;
    }
}

if (! function_exists('autenticado')) {
    function autenticado(): bool
    {
        return usuario_actual() !== null;
    }
}

if (! function_exists('es_rol')) {
    function es_rol(string ...$roles): bool
    {
        $r = rol_actual();

        return $r !== null && in_array($r, $roles, true);
    }
}

if (! function_exists('avatar_actual')) {
    /**
     * Ruta/URL del avatar del usuario en sesion. Usa el valor guardado en la
     * sesion y, si falta (p. ej. sesiones anteriores), lo busca en el perfil del
     * viajero. Puede ser una URL externa (Google/Facebook) o una ruta local.
     */
    function avatar_actual(): ?string
    {
        $u = usuario_actual();
        if (! $u) {
            return null;
        }
        if (! empty($u['avatar'])) {
            return $u['avatar'];
        }
        if (($u['rol'] ?? '') === 'viajero' && ! empty($u['id'])) {
            $perfil = (new \App\Models\ViajeroModel())->porUsuario((int) $u['id']);

            return $perfil['avatar_ruta'] ?? null;
        }

        return null;
    }
}
