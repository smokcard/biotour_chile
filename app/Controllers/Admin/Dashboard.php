<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Config\Database;

class Dashboard extends BaseController
{
    public function index()
    {
        $db = Database::connect();
        $gateway = service('reservaGateway');

        $estadoPub = $db->table('estado')->where('entidad', 'oferta')->where('codigo', 'publicada')->get()->getRow();
        $ofertasPublicadas = $estadoPub ? $db->table('oferta')->where('estado_id', $estadoPub->id)->countAllResults() : 0;

        $estadoPymeActiva = $db->table('estado')->where('entidad', 'pyme')->where('codigo', 'activa')->get()->getRow();
        $pymesActivas = $estadoPymeActiva ? $db->table('pyme')->where('estado_id', $estadoPymeActiva->id)->countAllResults() : 0;

        $resumen = $gateway->resumenReservas();
        $porEstado = $gateway->reservasPorEstado();

        // Total recaudado con planes (ventas de plan pagadas).
        $planesTotal = (int) ($db->table('venta_plan')->selectSum('monto')->where('estado', 'pagado')->get()->getRow()->monto ?? 0);

        return view('admin/dashboard', [
            'titulo'     => 'Dashboard · BioTour Gestión',
            'encabezado' => 'Dashboard',
            'seccion'    => 'dashboard',
            'graficos'   => true,
            'kpis'       => [
                'ofertas'   => $ofertasPublicadas,
                'pymes'     => $pymesActivas,
                'reservas'  => $resumen['total'] ?? 0,
                'planes'    => $planesTotal,
            ],
            'porEstado'  => $porEstado,
            'simulado'   => $resumen['simulado'] ?? false,
            'cambiosPendientes' => $db->table('solicitud_cambio sc')->join('estado e', 'e.id = sc.estado_id')->where('e.codigo', 'pendiente')->countAllResults(),
            'pymesPendientes'   => (new \App\Models\SolicitudPymeModel())->contarPendientes(),
            'resenasPendientes' => $db->table('resena r')->join('estado e', 'e.id = r.estado_id')->where('e.codigo', 'pendiente')->countAllResults(),
        ]);
    }
}
