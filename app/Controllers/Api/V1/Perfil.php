<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApi;
use App\Models\FavoritoModel;
use App\Models\PymeModel;
use App\Models\UsuarioModel;
use App\Models\ViajeroModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Perfil del usuario autenticado (API v1) y sus estadisticas para la pantalla
 * "Perfil" de la app. Opera solo sobre la cuenta en sesion.
 */
class Perfil extends BaseApi
{
    public function ver(): ResponseInterface
    {
        $usuarioId = (int) $this->usuarioId();
        $usuario   = (new UsuarioModel())->conRol($usuarioId);
        if (! $usuario) {
            return $this->noEncontrado('Usuario no encontrado.');
        }

        $rol  = $usuario['rol'] ?? null;
        $base = [
            'id'        => (int) $usuario['id'],
            'nombre'    => $usuario['nombre'],
            'apellidos' => $usuario['apellidos'] ?? '',
            'email'     => $usuario['email'],
            'telefono'  => $usuario['telefono'] ?? null,
            'rol'       => $rol,
        ];

        if ($rol === 'viajero') {
            $perfil = (new ViajeroModel())->porUsuario($usuarioId) ?? [];
            $base['avatar']   = avatar_url($perfil['avatar_ruta'] ?? null);
            $base['pais']     = $perfil['pais'] ?? null;
            $base['ciudad']   = $perfil['ciudad'] ?? null;
            $base['intereses'] = isset($perfil['intereses']) && $perfil['intereses'] !== ''
                ? array_map('trim', explode(',', (string) $perfil['intereses']))
                : [];
            $base['recibir_novedades'] = (bool) ($perfil['recibir_novedades'] ?? false);
            $stats = $this->statsViajero($usuarioId);
        } elseif ($rol === 'pyme') {
            $pyme = (new PymeModel())->porUsuario($usuarioId) ?? [];
            $base['avatar']        = avatar_url($pyme['logo_ruta'] ?? null);
            $base['pyme_id']       = isset($pyme['id']) ? (int) $pyme['id'] : null;
            $base['nombre_fantasia'] = $pyme['nombre_fantasia'] ?? null;
            $base['comuna']        = $pyme['comuna'] ?? null;
            $stats = isset($pyme['id']) ? $this->statsPyme((int) $pyme['id']) : [];
        } else {
            $stats = [];
        }

        return $this->exito(['usuario' => $base, 'stats' => $stats]);
    }

    /** Actualiza datos propios. Para pyme solo toca nombre/apellidos/telefono. */
    public function actualizar(): ResponseInterface
    {
        $usuarioId   = (int) $this->usuarioId();
        $usuarioModel = new UsuarioModel();
        $usuario = $usuarioModel->conRol($usuarioId);
        if (! $usuario) {
            return $this->noEncontrado('Usuario no encontrado.');
        }

        // Campos de la cuenta (comunes a todos los roles).
        $cuenta = [];
        if (($v = $this->dato('nombre')) !== null && trim((string) $v) !== '') {
            $cuenta['nombre'] = mb_substr(trim((string) $v), 0, 100);
        }
        if (($v = $this->dato('apellidos')) !== null) {
            $cuenta['apellidos'] = mb_substr(trim((string) $v), 0, 100);
        }
        if (($v = $this->dato('telefono')) !== null) {
            $cuenta['telefono'] = mb_substr(trim((string) $v), 0, 20) ?: null;
        }
        if ($cuenta !== []) {
            $usuarioModel->update($usuarioId, $cuenta);
        }

        // Datos propios del viajero.
        if (($usuario['rol'] ?? '') === 'viajero') {
            $viajeroModel = new ViajeroModel();
            $viajeroModel->asegurar($usuarioId);
            $perfil = $viajeroModel->porUsuario($usuarioId);

            $campos = [];
            if (($v = $this->dato('pais')) !== null) {
                $campos['pais'] = mb_substr(trim((string) $v), 0, 60) ?: null;
            }
            if (($v = $this->dato('ciudad')) !== null) {
                $campos['ciudad'] = mb_substr(trim((string) $v), 0, 100) ?: null;
            }
            if (($v = $this->dato('fecha_nacimiento')) !== null) {
                $campos['fecha_nacimiento'] = $v ?: null;
            }
            if (($v = $this->dato('intereses')) !== null) {
                $lista = is_array($v) ? $v : explode(',', (string) $v);
                $lista = array_slice(array_values(array_filter(array_map('trim', $lista))), 0, 20);
                $campos['intereses'] = implode(',', $lista);
            }
            if (($v = $this->dato('recibir_novedades')) !== null) {
                $campos['recibir_novedades'] = $v ? 1 : 0;
            }
            if ($campos !== []) {
                $viajeroModel->update($perfil['id'], $campos);
            }
        }

        return $this->ver();
    }

    // ================= Estadisticas =================

    private function statsViajero(int $usuarioId): array
    {
        $db = \Config\Database::connect();
        $reservas = ['total' => 0, 'pendientes' => 0, 'confirmadas' => 0, 'completadas' => 0];

        if ($db->tableExists('reserva')) {
            $filas = $db->table('reserva')
                ->select('estado_id, COUNT(*) AS n')
                ->where('viajero_id', $usuarioId)
                ->groupBy('estado_id')
                ->get()->getResultArray();
            foreach ($filas as $f) {
                $n = (int) $f['n'];
                $reservas['total'] += $n;
                $estado = (int) $f['estado_id'];
                if (in_array($estado, [9, 10], true)) {
                    $reservas['pendientes'] += $n;
                } elseif ($estado === 11) {
                    $reservas['confirmadas'] += $n;
                } elseif ($estado === 13) {
                    $reservas['completadas'] += $n;
                }
            }
        }

        $favoritos = count((new FavoritoModel())->idsDe($usuarioId));

        $noLeidos = 0;
        if ($db->tableExists('conversacion')) {
            $noLeidos = (int) $db->table('mensaje m')
                ->join('conversacion c', 'c.id = m.conversacion_id')
                ->where('c.viajero_id', $usuarioId)
                ->where('m.autor_id !=', $usuarioId)
                ->where('m.leido', 0)
                ->countAllResults();
        }

        return [
            'reservas'           => $reservas,
            'favoritos'          => $favoritos,
            'mensajes_no_leidos' => $noLeidos,
        ];
    }

    private function statsPyme(int $pymeId): array
    {
        $db = \Config\Database::connect();

        $ofertas = (int) $db->table('oferta o')
            ->join('estado e', 'e.id = o.estado_id')
            ->where('o.pyme_id', $pymeId)
            ->where('e.codigo', 'publicada')
            ->countAllResults();

        $reservasPendientes = 0;
        if ($db->tableExists('reserva')) {
            $reservasPendientes = (int) $db->table('reserva r')
                ->join('oferta o', 'o.id = r.oferta_id')
                ->where('o.pyme_id', $pymeId)
                ->whereIn('r.estado_id', [9, 10])
                ->countAllResults();
        }

        $cal = (new PymeModel())->calificacion($pymeId);

        return [
            'ofertas_publicadas'  => $ofertas,
            'reservas_pendientes' => $reservasPendientes,
            'rating'              => $cal['prom'] !== null ? ['promedio' => $cal['prom'], 'total' => $cal['n']] : null,
        ];
    }
}
