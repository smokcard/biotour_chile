<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EstadoModel;
use App\Models\PagoModel;

/**
 * Panel de administracion: consulta de pagos (solo lectura).
 * La validacion de pagos la opera el otro grupo; aqui el admin solo observa.
 * El comprobante es privado: no se expone, solo se indica si existe.
 */
class Pagos extends BaseController
{
    private const POR_PAGINA = 20;

    public function index()
    {
        $estado = $this->request->getGet('estado') ?: null;
        $pagina = max(1, (int) $this->request->getGet('pagina'));

        $modelo  = new PagoModel();
        $total   = $modelo->adminContar($estado);
        $paginas = max(1, (int) ceil($total / self::POR_PAGINA));
        if ($pagina > $paginas) {
            $pagina = $paginas;
        }

        return view('admin/pagos/index', [
            'titulo'     => 'Pagos · BioTour Gestión',
            'encabezado' => 'Pagos',
            'seccion'    => 'pagos',
            'items'      => $modelo->adminLista($estado, self::POR_PAGINA, $pagina),
            'estados'    => (new EstadoModel())->deEntidad('pago'),
            'filtro'     => $estado ?? '',
            'pagina'     => $pagina,
            'paginas'    => $paginas,
            'total'      => $total,
        ]);
    }
}
