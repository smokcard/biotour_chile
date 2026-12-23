<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1;

use App\Controllers\Api\BaseApi;
use App\Libraries\ApiTransform;
use App\Models\CuentaBancariaModel;
use App\Models\OfertaModel;
use App\Models\ReservaModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Reservas del viajero (API v1). Replica el flujo del portal: la reserva se crea
 * PENDIENTE de aprobacion del anfitrion (no se paga al reservar). Solo el rol
 * viajero puede operar aqui; cada quien ve y gestiona unicamente sus reservas.
 *
 * Estados (tabla estado, entidad reserva): 9 pendiente, 10 por_validar,
 * 11 reservada, 13 completada, 14 cancelada.
 */
class Reservas extends BaseApi
{
    /** Listado de mis reservas. */
    public function index(): ResponseInterface
    {
        $datos = (new ReservaModel())->apiLista((int) $this->usuarioId());

        return $this->exito(ApiTransform::reservas($datos));
    }

    /** Detalle de una reserva propia. */
    public function ver(string $codigo): ResponseInterface
    {
        $reserva = (new ReservaModel())->apiDetalle($codigo, (int) $this->usuarioId());
        if (! $reserva) {
            return $this->noEncontrado('No encontramos esa reserva en tu cuenta.');
        }

        return $this->exito(ApiTransform::reserva($reserva));
    }

    /** Crea una solicitud de reserva (pendiente de aprobacion del anfitrion). */
    public function crear(): ResponseInterface
    {
        $ofertaId    = (int) $this->dato('oferta_id', 0);
        $fechaInicio = (string) $this->dato('fecha_inicio', '');
        $fechaFin    = (string) $this->dato('fecha_fin', '');
        $personas    = max(1, (int) $this->dato('personas', 1));

        $oferta = (new OfertaModel())->porId($ofertaId);
        $activa = $oferta && (int) \Config\Database::connect()->table('oferta')
            ->where('id', $ofertaId)->where('estado_id', 7)->where('disponible', 1)->countAllResults() === 1;
        if (! $activa) {
            return $this->noEncontrado('La oferta no existe o no esta disponible.');
        }

        $capacidad = max(1, (int) ($oferta['capacidad'] ?? 1));
        if ($personas > $capacidad) {
            return $this->validacion(['personas' => "La capacidad maxima es de {$capacidad} persona(s)."]);
        }

        $tsInicio = strtotime($fechaInicio);
        $tsFin    = strtotime($fechaFin);
        if ($tsInicio === false || $tsFin === false) {
            return $this->validacion(['fechas' => 'Indica las fechas de entrada y salida (YYYY-MM-DD).']);
        }
        if ($tsInicio < strtotime(date('Y-m-d'))) {
            return $this->validacion(['fecha_inicio' => 'La fecha de entrada no puede ser anterior a hoy.']);
        }
        if ($tsFin <= $tsInicio) {
            return $this->validacion(['fecha_fin' => 'La fecha de salida debe ser posterior a la de entrada.']);
        }

        if ((new ReservaModel())->rangoOcupado($ofertaId, date('Y-m-d', $tsInicio), date('Y-m-d', $tsFin))) {
            return $this->error('fechas_ocupadas', 'Esas fechas ya estan reservadas. Elige otro rango.', 409);
        }

        $noches     = max(1, (int) round(($tsFin - $tsInicio) / 86400));
        $precioBase = (int) $oferta['precio_base'];
        $unidad     = strtolower((string) ($oferta['unidad_precio'] ?? 'noche'));
        $montoTotal = ($unidad === 'persona')
            ? $precioBase * $personas * $noches
            : $precioBase * $noches;

        $cfg      = config('Biotour');
        $palabras = $cfg->palabrasConfirmacion;
        $palabra  = $palabras[array_rand($palabras)];
        $codigo   = 'RBB' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));

        $db = \Config\Database::connect();
        $db->table('reserva')->insert([
            'codigo'              => $codigo,
            'oferta_id'           => $ofertaId,
            'viajero_id'          => (int) $this->usuarioId(),
            'estado_id'           => 9, // pendiente
            'origen'              => 'plataforma',
            'codigo_confirmacion' => $palabra,
            'fecha_inicio'        => date('Y-m-d', $tsInicio),
            'fecha_fin'           => date('Y-m-d', $tsFin),
            'personas'            => $personas,
            'monto_total'         => $montoTotal,
            'creado_en'           => date('Y-m-d H:i:s'),
        ]);

        // Aviso por correo al anfitrion (si hay SMTP configurado).
        $anfitrion = $db->table('pyme p')
            ->select('u.id, u.email, u.nombre')
            ->join('usuario u', 'u.id = p.usuario_id')
            ->where('p.id', (int) ($oferta['pyme_id'] ?? 0))
            ->get()->getRowArray();

        // Notificacion push al anfitrion (app del emprendedor).
        if ($anfitrion && ! empty($anfitrion['id'])) {
            (new \App\Libraries\ServicioPush())->enviarAUsuario(
                (int) $anfitrion['id'],
                'Nueva solicitud de reserva',
                ($oferta['nombre'] ?? 'Una experiencia') . ' · ' . $personas . ' persona(s)',
                ['tipo' => 'reserva', 'codigo' => $codigo]
            );
        }

        if ($anfitrion && ! empty($anfitrion['email'])) {
            (new \App\Libraries\ServicioCorreo())->enviar(
                $anfitrion['email'],
                'Nueva solicitud de reserva · BioTour',
                'reserva_solicitada_pyme',
                [
                    'anfitrion'   => $anfitrion['nombre'] ?? '',
                    'oferta'      => $oferta['nombre'] ?? '',
                    'codigo'      => $codigo,
                    'fechaInicio' => date('Y-m-d', $tsInicio),
                    'fechaFin'    => date('Y-m-d', $tsFin),
                    'personas'    => $personas,
                    'monto'       => clp($montoTotal),
                    'url'         => site_url('emprendedor/reservas'),
                ]
            );
        }

        $reserva = (new ReservaModel())->apiDetalle($codigo, (int) $this->usuarioId());

        return $this->exito([
            'reserva'  => $reserva ? ApiTransform::reserva($reserva) : null,
            'noches'   => $noches,
            'mensaje'  => 'Solicitud enviada. El anfitrion la revisara y, al aprobarla, tendras el plazo para pagar.',
        ], 201);
    }

    /** Cancela una solicitud propia (solo pendiente o por validar). */
    public function cancelar(string $codigo): ResponseInterface
    {
        $db        = \Config\Database::connect();
        $viajeroId = (int) $this->usuarioId();

        $reserva = $db->table('reserva')
            ->where('codigo', $codigo)
            ->where('viajero_id', $viajeroId)
            ->get()->getRowArray();

        if (! $reserva) {
            return $this->noEncontrado('No encontramos esa reserva en tu cuenta.');
        }
        if (! in_array((int) $reserva['estado_id'], [9, 10], true)) {
            return $this->error('estado_invalido', 'Solo puedes cancelar solicitudes pendientes o por validar.', 409);
        }

        $db->table('reserva')->where('id', $reserva['id'])->update(['estado_id' => 14]); // cancelada

        return $this->exito(['mensaje' => "La solicitud {$codigo} fue cancelada."]);
    }

    /** Califica una reserva completada (crea/actualiza reseña, pendiente de moderacion). */
    public function resenar(string $codigo): ResponseInterface
    {
        $viajeroId  = (int) $this->usuarioId();
        $estrellas  = (int) $this->dato('estrellas', 0);
        $comentario = trim((string) $this->dato('comentario', ''));

        if ($estrellas < 1 || $estrellas > 5) {
            return $this->validacion(['estrellas' => 'La calificacion debe ser de 1 a 5 estrellas.']);
        }
        if (mb_strlen($comentario) > 1000) {
            return $this->validacion(['comentario' => 'El comentario es demasiado largo (maximo 1000).']);
        }

        $db      = \Config\Database::connect();
        $reserva = $db->table('reserva')
            ->where('codigo', $codigo)
            ->where('viajero_id', $viajeroId)
            ->where('estado_id', 13) // completada
            ->get()->getRowArray();

        if (! $reserva) {
            return $this->error('estado_invalido', 'Solo puedes calificar reservas completadas de tu cuenta.', 409);
        }

        $tabla     = $db->table('resena');
        $existente = $tabla->where('reserva_id', $reserva['id'])->where('tipo', 'viajero_a_oferta')->get()->getRowArray();

        if ($existente) {
            $db->table('resena')->where('id', $existente['id'])->update([
                'autor_id'     => $viajeroId,
                'estado_id'    => 20, // pendiente de moderacion
                'estrellas'    => $estrellas,
                'comentario'   => $comentario !== '' ? $comentario : null,
                'revisada_por' => null,
                'revisada_en'  => null,
            ]);
        } else {
            $db->table('resena')->insert([
                'reserva_id' => $reserva['id'],
                'autor_id'   => $viajeroId,
                'tipo'       => 'viajero_a_oferta',
                'estado_id'  => 20,
                'estrellas'  => $estrellas,
                'comentario' => $comentario !== '' ? $comentario : null,
                'creada_en'  => date('Y-m-d H:i:s'),
            ]);
        }

        return $this->exito(['mensaje' => 'Gracias por tu calificacion. Quedo pendiente de moderacion.']);
    }

    /**
     * Info de pago de una reserva aprobada: monto, estado del comprobante (si ya
     * se subio) y los datos bancarios de la pyme para transferir. El pago es por
     * comprobante de transferencia (no hay cobro con tarjeta). Estados pago:
     * 15 por_validar, 16 validado, 17 rechazado.
     */
    public function pago(string $codigo): ResponseInterface
    {
        $db        = \Config\Database::connect();
        $viajeroId = (int) $this->usuarioId();

        $reserva = $db->table('reserva r')
            ->select('r.id, r.codigo, r.estado_id, er.codigo AS estado_reserva, r.monto_total, o.pyme_id, p.nombre_fantasia AS pyme')
            ->join('estado er', 'er.id = r.estado_id', 'left')
            ->join('oferta o', 'o.id = r.oferta_id')
            ->join('pyme p', 'p.id = o.pyme_id', 'left')
            ->where('r.codigo', $codigo)
            ->where('r.viajero_id', $viajeroId)
            ->get()->getRowArray();

        if (! $reserva) {
            return $this->noEncontrado('No encontramos esa reserva en tu cuenta.');
        }

        $pago = $db->table('pago pg')
            ->select('pg.estado_id, e.codigo AS estado, pg.subido_en, pg.validado_en, pg.motivo_rechazo')
            ->join('estado e', 'e.id = pg.estado_id', 'left')
            ->where('pg.reserva_id', (int) $reserva['id'])
            ->orderBy('pg.id', 'DESC')
            ->get()->getRowArray();

        $cuentas = (new CuentaBancariaModel())->dePyme((int) ($reserva['pyme_id'] ?? 0));
        $cuentasPub = array_map(static fn ($c) => [
            'banco'         => $c['banco'] ?? null,
            'tipo_cuenta'   => $c['tipo_cuenta'] ?? null,
            'numero_cuenta' => $c['numero_cuenta'] ?? null,
            'titular'       => $c['titular'] ?? null,
            'rut_titular'   => $c['rut_titular'] ?? null,
            'email'         => $c['email_transferencia'] ?? null,
        ], $cuentas);

        $pagable = (int) $reserva['estado_id'] === 11 && (! $pago || ($pago['estado'] ?? '') === 'rechazado');

        return $this->exito([
            'codigo'         => $reserva['codigo'],
            'estado_reserva' => $reserva['estado_reserva'] ?? null,
            'monto'          => (int) $reserva['monto_total'],
            'pyme'           => $reserva['pyme'] ?? null,
            'pagable'        => $pagable,
            'pago'           => $pago ? [
                'estado'         => $pago['estado'] ?? null,
                'subido_en'      => $pago['subido_en'] ?? null,
                'validado_en'    => $pago['validado_en'] ?? null,
                'motivo_rechazo' => $pago['motivo_rechazo'] ?? null,
            ] : null,
            'cuentas'        => $cuentasPub,
        ]);
    }

    /** Sube el comprobante de transferencia de una reserva aprobada (multipart: comprobante). */
    public function subirPago(string $codigo): ResponseInterface
    {
        $db        = \Config\Database::connect();
        $viajeroId = (int) $this->usuarioId();

        $reserva = $db->table('reserva')
            ->where('codigo', $codigo)
            ->where('viajero_id', $viajeroId)
            ->get()->getRowArray();

        if (! $reserva) {
            return $this->noEncontrado('No encontramos esa reserva en tu cuenta.');
        }
        if ((int) $reserva['estado_id'] !== 11) {
            return $this->error('estado_invalido', 'Solo puedes subir el comprobante de una reserva aprobada.', 409);
        }

        // No permitir duplicados mientras haya un comprobante por validar o ya validado.
        $previo = $db->table('pago')
            ->where('reserva_id', (int) $reserva['id'])
            ->whereIn('estado_id', [15, 16])
            ->get()->getRowArray();
        if ($previo) {
            return $this->error('pago_existente', 'Ya registramos un comprobante para esta reserva.', 409);
        }

        $ruta = subir_imagen($this->request->getFile('comprobante'), 'comprobantes', 3145728, true);
        if (! $ruta) {
            return $this->validacion(['comprobante' => 'Adjunta una imagen valida del comprobante (JPG, PNG o WEBP, max 3 MB).']);
        }

        $hash = @hash_file('sha256', ruta_privada_absoluta($ruta)) ?: str_repeat('0', 64);
        $db->table('pago')->insert([
            'reserva_id'       => (int) $reserva['id'],
            'estado_id'        => 15, // pago por_validar
            'monto'            => (int) $reserva['monto_total'],
            'comprobante_ruta' => $ruta,
            'comprobante_hash' => $hash,
            'subido_en'        => date('Y-m-d H:i:s'),
        ]);

        return $this->exito(['mensaje' => 'Comprobante recibido. El anfitrion lo validara y confirmara tu pago.'], 201);
    }
}
