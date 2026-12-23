<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ComisionModel;
use App\Models\EstadoModel;
use App\Models\PymeModel;

class Comisiones extends BaseController
{
    public function index()
    {
        $filtros = ['pyme' => $this->request->getGet('pyme'), 'desde' => $this->request->getGet('desde'), 'hasta' => $this->request->getGet('hasta')];
        $items = (new ComisionModel())->listado(array_filter($filtros));

        return view('admin/comisiones/index', [
            'titulo' => 'Comisiones · BioTour Gestión', 'encabezado' => 'Comisiones', 'seccion' => 'comisiones',
            'items'  => $items, 'filtros' => $filtros,
            'pymes'  => (new PymeModel())->listado(),
            'totalPorCobrar' => array_sum(array_map(static fn ($i) => $i['estado'] === 'por_cobrar' ? (int) $i['monto_comision'] : 0, $items)),
        ]);
    }

    public function marcarCobrada(int $id)
    {
        (new ComisionModel())->update($id, ['estado_id' => (new EstadoModel())->id('comision', 'cobrada')]);

        return redirect()->to(site_url('admin/comisiones'))->with('exito', 'Comision marcada como cobrada.');
    }

    public function exportarCsv()
    {
        $items = (new ComisionModel())->listado();
        $nombre = 'comisiones-' . date('Ymd-His') . '.csv';
        $salida = fopen('php://temp', 'r+');
        fputcsv($salida, ['ID', 'Reserva', 'Oferta', 'Pyme', 'Estado', 'Registrado']);
        foreach ($items as $i) {
            fputcsv($salida, csv_fila_segura([$i['id'], $i['reserva_codigo'], $i['oferta'], $i['pyme'], $i['estado'], $i['registrado_en']]));
        }
        rewind($salida);
        $csv = stream_get_contents($salida);
        fclose($salida);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=utf-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $nombre . '"')
            ->setBody("\xEF\xBB\xBF" . $csv); // BOM para Excel
    }
}
