<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1\Emprendedor;

use App\Libraries\ApiTransform;
use App\Libraries\ServicioCorreo;
use App\Libraries\ServicioPush;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Reservas recibidas por la pyme (API v1, rol pyme). Replica el panel web del
 * emprendedor: listar/filtrar, aprobar (fija plazo de pago y avisa al viajero) y
 * rechazar. Solo opera sobre reservas de ofertas de ESTA pyme.
 *
 * Estados reserva: 9 pendiente, 10 por_validar, 11 reservada/aprobada,
 * 13 completada, 14 cancelada/rechazada.
 */
class Reservas extends BaseEmprendedor
{
    private const PENDIENTES = [9, 10];
    private const APROBADAS  = [11, 13];

    /** Listado de reservas de la pyme. ?estado=pendiente|aprobada|rechazada|todas */
    public function index(): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }

        $filtro = (string) ($this->request->getGet('estado') ?? 'todas');
        $filas  = $this->consulta((int) $pyme['id']);

        $filas = array_values(array_filter($filas, static function ($r) use ($filtro) {
            $est = (int) $r['estado_id'];
            return match ($filtro) {
                'pendiente' => in_array($est, self::PENDIENTES, true),
                'aprobada'  => in_array($est, self::APROBADAS, true),
                'rechazada' => $est === 14,
                default     => true,
            };
        }));

        $pendientes = count(array_filter($filas, static fn ($r) => in_array((int) $r['estado_id'], self::PENDIENTES, true)));

        return $this->exito(ApiTransform::reservasPyme($filas), 200, [
            'meta' => ['total' => count($filas), 'pendientes' => $pendientes, 'filtro' => $filtro],
        ]);
    }

    /** Detalle de una reserva de la pyme. */
    public function ver(string $codigo): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }

        $reserva = $this->consulta((int) $pyme['id'], $codigo);
        if (! $reserva) {
            return $this->noEncontrado('Esa reserva no pertenece a tu emprendimiento.');
        }

        return $this->exito(ApiTransform::reservaPyme($reserva));
    }

    /** Aprueba una reserva pendiente: fija plazo de pago y avisa al viajero. */
    public function aprobar(string $codigo): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }

        $reserva = $this->consulta((int) $pyme['id'], $codigo);
        if (! $reserva) {
            return $this->noEncontrado('Esa reserva no pertenece a tu emprendimiento.');
        }
        if (! in_array((int) $reserva['estado_id'], self::PENDIENTES, true)) {
            return $this->error('estado_invalido', 'Solo puedes aprobar reservas pendientes.', 409);
        }

        $db       = \Config\Database::connect();
        $horas    = $this->horasPlazoPago($db);
        $expiraEn = date('Y-m-d H:i:s', strtotime("+{$horas} hours"));

        $db->table('reserva')->where('id', (int) $reserva['id'])->update([
            'estado_id' => 11,
            'expira_en' => $expiraEn,
        ]);

        $this->avisarViajero($reserva, $codigo);

        // Aviso push al viajero (app): su reserva fue aprobada y ya puede pagar.
        if (! empty($reserva['viajero_id'])) {
            (new ServicioPush())->enviarAUsuario(
                (int) $reserva['viajero_id'],
                '¡Reserva aprobada!',
                ($reserva['alojamiento'] ?? 'Tu experiencia') . " · tienes {$horas} h para pagar",
                ['tipo' => 'reserva', 'codigo' => $codigo, 'estado' => 'reservada']
            );
        }

        return $this->exito([
            'codigo'       => $codigo,
            'estado'       => 'reservada',
            'expira_en'    => $expiraEn,
            'horas_plazo'  => $horas,
            'mensaje'      => "Reserva aprobada. El viajero tiene {$horas} h para pagar.",
        ]);
    }

    /** Rechaza una reserva pendiente. */
    public function rechazar(string $codigo): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }

        $reserva = $this->consulta((int) $pyme['id'], $codigo);
        if (! $reserva) {
            return $this->noEncontrado('Esa reserva no pertenece a tu emprendimiento.');
        }
        if (! in_array((int) $reserva['estado_id'], self::PENDIENTES, true)) {
            return $this->error('estado_invalido', 'Solo puedes rechazar reservas pendientes.', 409);
        }

        \Config\Database::connect()->table('reserva')
            ->where('id', (int) $reserva['id'])->update(['estado_id' => 14]);

        // Aviso push al viajero (app): su solicitud no fue aprobada.
        if (! empty($reserva['viajero_id'])) {
            (new ServicioPush())->enviarAUsuario(
                (int) $reserva['viajero_id'],
                'Reserva no aprobada',
                ($reserva['alojamiento'] ?? 'Tu experiencia') . ' · el anfitrion no pudo confirmar estas fechas',
                ['tipo' => 'reserva', 'codigo' => $codigo, 'estado' => 'cancelada']
            );
        }

        return $this->exito(['codigo' => $codigo, 'estado' => 'cancelada', 'mensaje' => "Reserva {$codigo} rechazada."]);
    }

    /**
     * Abre (o crea) la conversacion con el viajero de una reserva propia y
     * devuelve su id, para que el emprendedor pueda escribirle desde la reserva.
     */
    public function conversacion(string $codigo): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }

        $reserva = $this->consulta((int) $pyme['id'], $codigo);
        if (! $reserva) {
            return $this->noEncontrado('Esa reserva no pertenece a tu emprendimiento.');
        }

        $men = new \App\Models\MensajeriaModel();
        $id  = $men->buscarOcrear(
            (int) $reserva['viajero_id'],
            (int) $pyme['id'],
            (int) $reserva['oferta_id'],
            (string) ($reserva['alojamiento'] ?? ('Reserva ' . $codigo)),
        );

        return $this->exito(['conversacion_id' => $id], 201);
    }

    /** Agenda: dia -> ocupacion (para el calendario de la app). */
    public function agenda(): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }

        $eventos = [];
        foreach ($this->consulta((int) $pyme['id']) as $r) {
            $est = (int) $r['estado_id'];
            if ($est === 14) {
                continue;
            }
            $ini = strtotime(substr((string) $r['fecha_inicio'], 0, 10));
            $fin = strtotime(substr((string) $r['fecha_fin'], 0, 10));
            if ($ini === false || $fin === false || $fin < $ini) {
                continue;
            }
            for ($ts = $ini; $ts <= $fin; $ts += 86400) {
                $eventos[] = [
                    'fecha'       => date('Y-m-d', $ts),
                    'codigo'      => $r['codigo'],
                    'oferta'      => $r['alojamiento'] ?? null,
                    'tramo'       => $ts === $ini ? 'entrada' : ($ts === $fin ? 'salida' : 'estadia'),
                    'estado'      => in_array($est, self::APROBADAS, true) ? 'aprobada' : 'pendiente',
                    'viajero'     => trim((string) (($r['cli_nombre'] ?? '') . ' ' . ($r['cli_apellidos'] ?? ''))) ?: null,
                ];
            }
        }

        return $this->exito($eventos);
    }

    // ------------------------------------------------------------------

    /** Reservas de las ofertas de la pyme (una o todas). */
    private function consulta(int $pymeId, ?string $codigo = null): array
    {
        $b = \Config\Database::connect()->table('reserva r')
            ->select('r.*, o.nombre AS alojamiento,
                      u.nombre AS cli_nombre, u.apellidos AS cli_apellidos,
                      u.telefono AS cli_telefono, u.email AS cli_email,
                      e.codigo AS estado_cod, e.nombre AS estado_nombre, c.nombre AS comuna')
            ->join('oferta o', 'o.id = r.oferta_id')
            ->join('comuna c', 'c.id = o.comuna_id', 'left')
            ->join('usuario u', 'u.id = r.viajero_id', 'left')
            ->join('estado e', 'e.id = r.estado_id')
            ->where('o.pyme_id', $pymeId);

        if ($codigo !== null) {
            return $b->where('r.codigo', $codigo)->get()->getRowArray() ?? [];
        }

        return $b->orderBy('r.creado_en', 'DESC')->get()->getResultArray();
    }

    private function horasPlazoPago($db): int
    {
        $row = $db->table('parametro')->select('valor')->where('clave', 'plazo_pago_horas')->get()->getRowArray();

        return (isset($row['valor']) && (int) $row['valor'] > 0) ? (int) $row['valor'] : 24;
    }

    /** Correo de confirmacion al viajero (con enlace a Google Calendar). */
    private function avisarViajero(array $reserva, string $codigo): void
    {
        if (empty($reserva['cli_email'])) {
            return;
        }

        $calendarUrl = google_calendar_link(
            'Reserva BioTour · ' . ($reserva['alojamiento'] ?? ''),
            (string) $reserva['fecha_inicio'],
            (string) $reserva['fecha_fin'],
            'Codigo ' . $codigo . ' · Palabra clave: ' . ($reserva['codigo_confirmacion'] ?? ''),
            (string) ($reserva['comuna'] ?? '')
        );

        (new ServicioCorreo())->enviar(
            $reserva['cli_email'],
            '¡Tu reserva fue confirmada! · BioTour',
            'reserva_confirmada_viajero',
            [
                'viajero'     => $reserva['cli_nombre'] ?? '',
                'oferta'      => $reserva['alojamiento'] ?? '',
                'codigo'      => $codigo,
                'fechaInicio' => $reserva['fecha_inicio'],
                'fechaFin'    => $reserva['fecha_fin'],
                'personas'    => (int) $reserva['personas'],
                'palabra'     => $reserva['codigo_confirmacion'] ?? '',
                'calendarUrl' => $calendarUrl,
                'url'         => site_url('cuenta/reservas'),
            ]
        );
    }
}
