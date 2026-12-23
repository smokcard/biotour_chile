<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Flujo de reserva publica. Integra la logica del modulo del grupo B
 * (controlador Reservas) a NUESTRO login por roles: la reserva la crea el
 * viajero autenticado (usuario_id(), sin ids hardcodeados) y queda pendiente de
 * aprobacion del anfitrion, que luego la aprueba desde /emprendedor/reservas.
 */
class Reserva extends BaseController
{
    /** Formulario de reserva de una oferta (fechas, huespedes y total). */
    public function form(int $ofertaId)
    {
        if (! autenticado()) {
            return redirect()->to(site_url('login') . '?redirect=' . rawurlencode('reservar/' . $ofertaId));
        }

        $oferta = $this->ofertaPublicada($ofertaId);
        if (! $oferta) {
            throw PageNotFoundException::forPageNotFound('Oferta no encontrada');
        }

        return $this->render('portal/reservar', [
            'titulo' => 'Reservar ' . esc($oferta['nombre']) . ' · BioTour',
            'oferta' => $oferta,
        ]);
    }

    /** Crea la reserva (pendiente de aprobacion del anfitrion). */
    public function confirmar()
    {
        if (! autenticado()) {
            return redirect()->to(site_url('login'));
        }

        $db          = \Config\Database::connect();
        $ofertaId    = (int) $this->request->getPost('oferta_id');
        $fechaInicio = (string) $this->request->getPost('fecha_entrada');
        $fechaFin    = (string) $this->request->getPost('fecha_salida');
        $personas    = (int) $this->request->getPost('huespedes');

        $oferta = $this->ofertaPublicada($ofertaId);
        // Solo se reserva una oferta publicada (7) y marcada como disponible.
        if (! $oferta || (int) $oferta['estado_id'] !== 7 || (int) ($oferta['disponible'] ?? 1) !== 1) {
            return redirect()->to(site_url('/'))->with('error', 'La oferta seleccionada no está disponible.');
        }

        $volver = site_url('reservar/' . $ofertaId);

        // El numero de personas debe ser al menos 1 (no se acepta 0 ni vacio).
        if ($personas < 1) {
            return redirect()->to($volver)->withInput()
                ->with('error', 'Indica cuántas personas asistirán (al menos 1).');
        }

        $capacidad = max(1, (int) ($oferta['capacidad'] ?? 1));
        if ($personas > $capacidad) {
            return redirect()->to($volver)->withInput()
                ->with('error', "La capacidad máxima de este alojamiento es de {$capacidad} persona(s).");
        }

        $tsInicio = strtotime($fechaInicio);
        $tsFin    = strtotime($fechaFin);
        if ($tsInicio === false || $tsFin === false) {
            return redirect()->to($volver)->withInput()->with('error', 'Indica las fechas de entrada y salida.');
        }
        if ($tsInicio < strtotime(date('Y-m-d'))) {
            return redirect()->to($volver)->withInput()->with('error', 'La fecha de entrada no puede ser anterior a hoy.');
        }
        // Tope de reserva anticipada: hasta 18 meses (evita fechas como 2099).
        if ($tsInicio > strtotime('+18 months')) {
            return redirect()->to($volver)->withInput()->with('error', 'Solo puedes reservar con hasta 18 meses de anticipación.');
        }
        if ($tsFin <= $tsInicio) {
            return redirect()->to($volver)->withInput()->with('error', 'La fecha de salida debe ser posterior a la de entrada.');
        }

        // Disponibilidad: no permitir solape con otra reserva activa de la oferta.
        if ((new \App\Models\ReservaModel())->rangoOcupado($ofertaId, date('Y-m-d', $tsInicio), date('Y-m-d', $tsFin))) {
            return redirect()->to($volver)->withInput()
                ->with('error', 'Esas fechas ya están reservadas. Elige otro rango disponible.');
        }

        $noches     = max(1, (int) round(($tsFin - $tsInicio) / 86400));
        $precioBase = (int) $oferta['precio_base'];
        $unidad     = strtolower((string) ($oferta['unidad_precio'] ?? 'noche'));
        $montoTotal = ($unidad === 'persona')
            ? $precioBase * $personas * $noches
            : $precioBase * $noches;

        $codigo   = 'RBB' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        $palabras = ['arbol', 'rio', 'bosque', 'sendero', 'montana', 'cordillera'];
        $palabra  = $palabras[array_rand($palabras)];
        // El vencimiento del pago se fija al crear la solicitud y no se reinicia al aprobar.
        $horasPago = max(1, (int) ajuste('plazo_pago_horas', '24'));
        $creadoEn  = date('Y-m-d H:i:s');

        $db->table('reserva')->insert([
            'codigo'              => $codigo,
            'oferta_id'           => $ofertaId,
            'viajero_id'          => (int) usuario_id(),
            'estado_id'           => 9, // pendiente (a la espera de que el anfitrion la apruebe)
            'origen'              => 'plataforma',
            'codigo_confirmacion' => $palabra,
            'fecha_inicio'        => date('Y-m-d', $tsInicio),
            'fecha_fin'           => date('Y-m-d', $tsFin),
            'personas'            => $personas,
            'monto_total'         => $montoTotal,
            'creado_en'           => $creadoEn,
            'expira_en'           => date('Y-m-d H:i:s', strtotime("+{$horasPago} hours", strtotime($creadoEn))),
        ]);

        // Aviso por correo al anfitrion (si hay SMTP configurado; si no, se registra).
        $this->avisarAnfitrion($oferta, [
            'codigo'      => $codigo,
            'fechaInicio' => date('Y-m-d', $tsInicio),
            'fechaFin'    => date('Y-m-d', $tsFin),
            'personas'    => $personas,
            'monto'       => $montoTotal,
        ]);

        return redirect()->to(site_url('cuenta/reservas'))->with(
            'exito',
            "¡Solicitud {$codigo} enviada! Tienes {$horasPago} horas para coordinar el pago y subir el comprobante antes de que expire. "
            . 'Palabra clave de confirmación: ' . $palabra . ' · Total estimado: $'
            . number_format($montoTotal, 0, ',', '.') . ' CLP (' . $noches . ' noche(s)).'
        );
    }

    /** JSON con los rangos de fechas ya ocupados de una oferta (para el formulario). */
    public function ocupadas(int $ofertaId)
    {
        return $this->response->setJSON([
            'ok'       => true,
            'ocupadas' => (new \App\Models\ReservaModel())->ocupadasFuturas($ofertaId),
        ]);
    }

    /** Envia el aviso de nueva solicitud al anfitrion (dueño de la pyme). */
    private function avisarAnfitrion(array $oferta, array $datos): void
    {
        $db   = \Config\Database::connect();
        $info = $db->table('pyme p')
            ->select('u.id AS usuario_id, u.email, u.nombre')
            ->join('usuario u', 'u.id = p.usuario_id')
            ->where('p.id', (int) ($oferta['pyme_id'] ?? 0))
            ->get()->getRowArray();

        if (! $info) {
            return;
        }

        // Aviso push a la app del emprendedor (si tiene dispositivos registrados).
        if (! empty($info['usuario_id'])) {
            (new \App\Libraries\ServicioPush())->enviarAUsuario(
                (int) $info['usuario_id'],
                'Nueva solicitud de reserva',
                ($oferta['nombre'] ?? 'Una experiencia') . ' · ' . $datos['personas'] . ' persona(s)',
                ['tipo' => 'reserva', 'codigo' => $datos['codigo']]
            );
        }

        if (empty($info['email'])) {
            return;
        }

        (new \App\Libraries\ServicioCorreo())->enviar(
            $info['email'],
            'Nueva solicitud de reserva · BioTour',
            'reserva_solicitada_pyme',
            [
                'anfitrion'   => $info['nombre'] ?? '',
                'oferta'      => $oferta['nombre'] ?? '',
                'codigo'      => $datos['codigo'],
                'fechaInicio' => $datos['fechaInicio'],
                'fechaFin'    => $datos['fechaFin'],
                'personas'    => $datos['personas'],
                'monto'       => clp($datos['monto']),
                'url'         => site_url('emprendedor/reservas'),
            ]
        );
    }

    /** Oferta publicada con su comuna, pyme y foto principal, o null. */
    private function ofertaPublicada(int $ofertaId): ?array
    {
        $db = \Config\Database::connect();

        return $db->table('oferta o')
            ->select('o.*, c.nombre AS comuna_nombre, p.nombre_fantasia AS pyme_nombre, m.ruta AS imagen_ruta')
            ->join('comuna c', 'c.id = o.comuna_id', 'left')
            ->join('pyme p', 'p.id = o.pyme_id', 'left')
            ->join('media m', 'm.oferta_id = o.id AND m.orden = 0', 'left')
            ->where('o.id', $ofertaId)
            ->whereIn('o.estado_id', [7, 8]) // publicada / inactiva-visible
            ->get()->getRowArray() ?: null;
    }
}
