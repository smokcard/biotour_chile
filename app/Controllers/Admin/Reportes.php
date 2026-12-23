<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\ReporteExcel;
use App\Models\ReporteModel;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Reportes extends BaseController
{
    public function index()
    {
        $rep = new ReporteModel();
        $pymeId = (int) ($this->request->getGet('pyme') ?: 0) ?: null;

        return view('admin/reportes/index', [
            'titulo'        => 'Estadísticas · BioTour Gestión',
            'encabezado'    => 'Estadísticas',
            'seccion'       => 'reportes',
            'graficos'      => true,
            'pymeId'        => $pymeId,
            'pymes'         => $rep->pymesParaFiltro(),
            'kpis'          => $rep->kpis($pymeId),
            'ventasMes'     => $rep->ventasPorMes($pymeId),
            'ventasPlanMes' => $rep->ventasPlanPorMes(),
            'ventasPlanPlan' => $rep->ventasPlanPorPlan(),
            'topPymes'      => $rep->topPymes(8),
            'resumenPymes'  => $rep->resumenPorPyme(),
            'heatmap'       => $rep->heatmapPymeMes(),
        ]);
    }

    /** Exporta las estadisticas a un Excel .xlsx con estilos (identidad BioTour). */
    public function exportarXlsx()
    {
        $rep = new ReporteModel();
        $ss  = (new ReporteExcel())->construir([
            'kpis'         => $rep->kpis(),
            'ventasMes'    => $rep->ventasPorMes(),
            'resumenPymes' => $rep->resumenPorPyme(),
        ]);

        $writer = new Xlsx($ss);
        $writer->setIncludeCharts(true);

        $tmp = tempnam(sys_get_temp_dir(), 'bt_xlsx_');
        $writer->save($tmp);
        $contenido = (string) file_get_contents($tmp);
        @unlink($tmp);
        $ss->disconnectWorksheets();

        $nombre = 'biotour-estadisticas-' . date('Y-m-d') . '.xlsx';

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $nombre . '"')
            ->setBody($contenido);
    }

    /** Reporte visual imprimible (HTML con la paleta BioTour, listo para "Guardar como PDF"). */
    public function reporteVisual()
    {
        $rep = new ReporteModel();

        return view('admin/reportes/visual', [
            'kpis'          => $rep->kpis(),
            'ventasMes'     => $rep->ventasPorMes(),
            'ventasPlanMes' => $rep->ventasPlanPorMes(),
            'ventasPlanPlan' => $rep->ventasPlanPorPlan(),
            'resumenPymes'  => $rep->resumenPorPyme(),
            'topPymes'      => $rep->topPymes(8),
        ]);
    }

    /** Exporta el resumen a un CSV compatible con Excel (separador ; y BOM UTF-8). */
    public function exportarExcel()
    {
        $rep = new ReporteModel();
        $resumen = $rep->resumenPorPyme();
        $ventasMes = $rep->ventasPorMes();
        $planMes = $rep->ventasPlanPorMes();

        $fh = fopen('php://temp', 'r+');
        fwrite($fh, "\xEF\xBB\xBF"); // BOM para que Excel detecte UTF-8
        $sep = ';';
        $linea = static function ($campos) use ($fh, $sep) {
            fputcsv($fh, csv_fila_segura($campos), $sep);
        };

        $linea(['BioTour · Reporte de ventas']);
        $linea(['Generado', date('Y-m-d H:i')]);
        $linea([]);

        $linea(['Resumen por emprendimiento']);
        $linea(['Emprendimiento', 'Plan', 'Reservas concretadas']);
        foreach ($resumen as $r) {
            $linea([$r['nombre'], $r['plan'], $r['n']]);
        }
        $linea([]);

        $linea(['Reservas por mes']);
        $linea(['Mes', 'Reservas concretadas']);
        foreach ($ventasMes as $ym => $v) {
            $linea([$ym, $v['n']]);
        }
        $linea([]);

        $linea(['Venta de planes por mes']);
        $linea(['Mes', 'Suscripciones', 'Monto (CLP)']);
        foreach ($planMes as $ym => $v) {
            $linea([$ym, $v['n'], $v['monto']]);
        }

        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);

        $nombre = 'biotour-reporte-' . date('Y-m-d') . '.csv';

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $nombre . '"')
            ->setBody($csv);
    }

    /** Exporta el DETALLE de reservas a CSV (una fila por reserva). */
    public function exportarReservas()
    {
        $db = db_connect();
        $filas = [];
        if ($db->tableExists('reserva')) {
            // Minimizacion de datos (Ley 21.719): NO se exporta el correo del
            // viajero; el nombre basta para identificar la reserva operativamente.
            $filas = $db->table('reserva r')
                ->select('r.codigo, r.fecha_inicio, r.fecha_fin, r.personas, r.creado_en,
                          o.nombre AS oferta, c.nombre AS comuna, p.nombre_fantasia AS emprendimiento,
                          u.nombre AS viajero, e.nombre AS estado')
                ->join('oferta o', 'o.id = r.oferta_id')
                ->join('comuna c', 'c.id = o.comuna_id', 'left')
                ->join('pyme p', 'p.id = o.pyme_id', 'left')
                ->join('usuario u', 'u.id = r.viajero_id', 'left')
                ->join('estado e', 'e.id = r.estado_id')
                ->orderBy('r.creado_en', 'DESC')
                ->get()->getResultArray();
        }

        $fh = fopen('php://temp', 'r+');
        fwrite($fh, "\xEF\xBB\xBF");
        $sep = ';';
        $linea = static fn ($campos) => fputcsv($fh, csv_fila_segura($campos), $sep);

        $linea(['BioTour · Detalle de reservas']);
        $linea(['Generado', date('Y-m-d H:i')]);
        $linea([]);
        $linea(['Código', 'Estado', 'Experiencia', 'Comuna', 'Emprendimiento', 'Viajero', 'Entrada', 'Salida', 'Personas', 'Creada']);
        foreach ($filas as $r) {
            $linea([
                $r['codigo'], $r['estado'], $r['oferta'], $r['comuna'], $r['emprendimiento'],
                $r['viajero'], $r['fecha_inicio'], $r['fecha_fin'],
                $r['personas'], $r['creado_en'],
            ]);
        }

        rewind($fh);
        $csv = stream_get_contents($fh);
        fclose($fh);

        return $this->response
            ->setHeader('Content-Type', 'text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition', 'attachment; filename="biotour-reservas-' . date('Y-m-d') . '.csv"')
            ->setBody($csv);
    }
}
