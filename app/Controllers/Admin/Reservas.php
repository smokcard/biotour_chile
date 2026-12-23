<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EstadoModel;
use App\Models\ReservaModel;

/**
 * Panel de administracion: consulta de reservas (solo lectura).
 * El modulo de reservas lo opera el otro grupo; aqui el admin solo observa.
 */
class Reservas extends BaseController
{
    private const POR_PAGINA = 20;

    public function index()
    {
        $estado = $this->request->getGet('estado') ?: null;
        $pagina = max(1, (int) $this->request->getGet('pagina'));

        $modelo  = new ReservaModel();
        $total   = $modelo->adminContar($estado);
        $paginas = max(1, (int) ceil($total / self::POR_PAGINA));
        if ($pagina > $paginas) {
            $pagina = $paginas;
        }

        return view('admin/reservas/index', [
            'titulo'     => 'Reservas · BioTour Gestión',
            'encabezado' => 'Reservas',
            'seccion'    => 'reservas',
            'items'      => $modelo->adminLista($estado, self::POR_PAGINA, $pagina),
            'estados'    => (new EstadoModel())->deEntidad('reserva'),
            'filtro'     => $estado ?? '',
            'pagina'     => $pagina,
            'paginas'    => $paginas,
            'total'      => $total,
        ]);
    }

    public function ver(int $id)
    {
        $r = (new ReservaModel())->adminDetalle($id);
        if (! $r) {
            return redirect()->to(site_url('admin/reservas'))->with('error', 'Reserva no encontrada.');
        }

        return view('admin/reservas/ver', [
            'titulo'     => 'Detalle de reserva · BioTour Gestión',
            'encabezado' => 'Detalle de reserva',
            'seccion'    => 'reservas',
            'r'          => $r,
        ]);
    }
}
