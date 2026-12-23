<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

class PymeModel extends Model
{
    protected $table         = 'pyme';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'usuario_id', 'estado_id', 'comuna_id', 'plan_id', 'nombre_fantasia', 'razon_social', 'rut',
        'region', 'telefono_contacto', 'direccion', 'latitud', 'longitud', 'descripcion', 'logo_ruta', 'web',
        'aprobada_por', 'aprobada_en',
        'sancion', 'sancion_motivo', 'sancion_hasta',
        'tipo_contribuyente', 'inicio_actividades', 'giro', 'comprobante_ruta', 'trial_fin',
        'persona_tipo', 'representante_legal', 'rut_representante', 'categoria_id',
    ];

    public function listado(): array
    {
        return $this->db->table('pyme p')
            ->select('p.*, c.nombre AS comuna, u.email, u.nombre AS responsable, e.nombre AS estado, e.codigo AS estado_codigo, pl.nombre AS plan')
            ->join('comuna c', 'c.id = p.comuna_id')
            ->join('usuario u', 'u.id = p.usuario_id')
            ->join('estado e', 'e.id = p.estado_id')
            ->join('plan pl', 'pl.id = p.plan_id', 'left')
            ->orderBy('p.nombre_fantasia')
            ->get()->getResultArray();
    }

    /** Pyme (con comuna y plan) a partir del usuario dueño. */
    public function porUsuario(int $usuarioId): ?array
    {
        return $this->db->table('pyme p')
            ->select('p.*, c.nombre AS comuna, pl.nombre AS plan, pl.slug AS plan_slug')
            ->join('comuna c', 'c.id = p.comuna_id')
            ->join('plan pl', 'pl.id = p.plan_id', 'left')
            ->where('p.usuario_id', $usuarioId)->get()->getRowArray();
    }

    public function conDetalle(int $id): ?array
    {
        return $this->db->table('pyme p')
            ->select('p.*, c.nombre AS comuna, u.email, u.nombre AS responsable')
            ->join('comuna c', 'c.id = p.comuna_id')
            ->join('usuario u', 'u.id = p.usuario_id')
            ->where('p.id', $id)->get()->getRowArray();
    }

    /** Calificacion promedio de la pyme (reseñas publicadas de sus ofertas). */
    public function calificacion(int $pymeId): array
    {
        $row = $this->db->table('resena r')
            ->select('AVG(r.estrellas) AS prom, COUNT(*) AS n')
            ->join('estado e', 'e.id = r.estado_id')
            ->join('reserva rv', 'rv.id = r.reserva_id')
            ->join('oferta o', 'o.id = rv.oferta_id')
            ->where('o.pyme_id', $pymeId)
            ->where('e.codigo', 'publicada')
            ->where('rv.estado_id !=', 14) // excluir resenas de reservas canceladas
            ->get()->getRowArray();

        return [
            'prom' => ! empty($row['prom']) ? round((float) $row['prom'], 1) : null,
            'n'    => (int) ($row['n'] ?? 0),
        ];
    }

    /** Promedio REAL (sin redondear) y cantidad de reseñas publicadas de la pyme. */
    public function calificacionReal(int $pymeId): array
    {
        $row = $this->db->table('resena r')
            ->select('AVG(r.estrellas) AS prom, COUNT(*) AS n')
            ->join('estado e', 'e.id = r.estado_id')
            ->join('reserva rv', 'rv.id = r.reserva_id')
            ->join('oferta o', 'o.id = rv.oferta_id')
            ->where('o.pyme_id', $pymeId)
            ->where('e.codigo', 'publicada')
            ->where('rv.estado_id !=', 14) // excluir resenas de reservas canceladas
            ->get()->getRowArray();

        return [
            'prom' => ($row['prom'] !== null && $row['prom'] !== '') ? (float) $row['prom'] : null,
            'n'    => (int) ($row['n'] ?? 0),
        ];
    }

    /**
     * Aplica la condicion de permanencia de BioTour (T&C 16): si el promedio real
     * (sin redondear) es inferior a 3,0 con al menos 5 evaluaciones verificadas,
     * suspende la pyme de inmediato (30 dias). No reactiva automaticamente.
     * Devuelve true si aplico la suspension en esta llamada.
     */
    public function evaluarPermanencia(int $pymeId): bool
    {
        $cal = $this->calificacionReal($pymeId);
        if ($cal['prom'] === null || $cal['prom'] >= 3.0 || $cal['n'] < 5) {
            return false;
        }

        $pyme = $this->find($pymeId);
        if (! $pyme || ($pyme['sancion'] ?? 'ninguna') === 'suspendida') {
            return false; // ya esta suspendida
        }

        $this->update($pymeId, [
            'sancion'        => 'suspendida',
            'sancion_motivo' => sprintf(
                'Suspensión automática por calificación bajo 3,0 (promedio %.2f con %d evaluaciones). Reincorporación sujeta a evaluación tras 30 días.',
                $cal['prom'],
                $cal['n']
            ),
            'sancion_hasta'  => date('Y-m-d', strtotime('+30 days')),
        ]);

        return true;
    }

    /**
     * Si la pyme esta suspendida AUTOMATICAMENTE (regla de permanencia) y la
     * condicion ya no se cumple (p. ej. tras ocultar o rechazar la resena baja),
     * levanta la suspension. No toca las sanciones que puso el admin a mano.
     * Devuelve true si levanto la suspension.
     */
    public function levantarSuspensionSiCorresponde(int $pymeId): bool
    {
        $pyme = $this->find($pymeId);
        if (! $pyme || ($pyme['sancion'] ?? 'ninguna') !== 'suspendida') {
            return false;
        }
        // Solo las suspensiones automaticas (su motivo empieza con este texto).
        if (strpos((string) ($pyme['sancion_motivo'] ?? ''), 'Suspensión automática') !== 0) {
            return false;
        }
        $cal = $this->calificacionReal($pymeId);
        $sigueBajo = $cal['prom'] !== null && $cal['prom'] < 3.0 && $cal['n'] >= 5;
        if ($sigueBajo) {
            return false;
        }
        $this->update($pymeId, [
            'sancion'        => 'ninguna',
            'sancion_motivo' => null,
            'sancion_hasta'  => null,
        ]);

        return true;
    }

    /** pyme_id dueña de una reseña (reseña -> reserva -> oferta -> pyme). */
    public function idPorResena(int $resenaId): ?int
    {
        $row = $this->db->table('resena r')
            ->select('o.pyme_id')
            ->join('reserva rv', 'rv.id = r.reserva_id')
            ->join('oferta o', 'o.id = rv.oferta_id')
            ->where('r.id', $resenaId)
            ->get()->getRowArray();

        return $row ? (int) $row['pyme_id'] : null;
    }
}
