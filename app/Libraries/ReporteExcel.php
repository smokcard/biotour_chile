<?php

declare(strict_types=1);

namespace App\Libraries;

use PhpOffice\PhpSpreadsheet\Chart\Chart;
use PhpOffice\PhpSpreadsheet\Chart\DataSeries;
use PhpOffice\PhpSpreadsheet\Chart\DataSeriesValues;
use PhpOffice\PhpSpreadsheet\Chart\Legend;
use PhpOffice\PhpSpreadsheet\Chart\PlotArea;
use PhpOffice\PhpSpreadsheet\Chart\Title;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * Genera el reporte de estadisticas de BioTour como un Excel (.xlsx) con estilos:
 * barra de titulo verde, tarjetas de KPIs, tablas con formato de moneda CLP y un
 * grafico de barras de la venta por mes. No expone datos personales de viajeros.
 */
class ReporteExcel
{
    private const VERDE = '4A5D23';
    private const VERDE_CLARO = 'D4E2A3';
    private const CREMA = 'F6F4E4';
    private const TINTA = '2B3A1F';

    public function construir(array $d): Spreadsheet
    {
        $ss = new Spreadsheet();
        $ss->getProperties()
            ->setCreator('BioTour')
            ->setTitle('Estadísticas BioTour')
            ->setDescription('Reporte de ventas y reservas');

        $this->hojaResumen($ss->getActiveSheet(), $d);
        $this->hojaPymes($ss->createSheet(), $d['resumenPymes'] ?? []);

        $ss->setActiveSheetIndex(0);

        return $ss;
    }

    private function hojaResumen(Worksheet $h, array $d): void
    {
        $h->setTitle('Resumen');
        $h->setShowGridlines(false);
        foreach (['A' => 26, 'B' => 16, 'C' => 16, 'D' => 16, 'E' => 16, 'F' => 16] as $col => $w) {
            $h->getColumnDimension($col)->setWidth($w);
        }

        // --- Barra de titulo ---
        $h->mergeCells('A1:F2');
        $h->setCellValue('A1', 'BioTour · Estadísticas');
        $h->getStyle('A1')->getFont()->setBold(true)->setSize(20)->getColor()->setRGB('FFFFFF');
        $h->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::VERDE);
        $h->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setIndent(1);
        $h->getRowDimension(1)->setRowHeight(26);
        $h->getRowDimension(2)->setRowHeight(18);

        $h->setCellValue('A3', 'Generado el ' . date('d/m/Y H:i'));
        $h->getStyle('A3')->getFont()->setItalic(true)->setSize(9)->getColor()->setRGB('6B7A52');

        // --- Tarjetas de KPIs ---
        $k = $d['kpis'] ?? [];
        $kpis = [
            ['Reservas concretadas', (string) ($k['ventas_n'] ?? 0), '0'],
            ['Conversión', ($k['conversion'] ?? 0) . '%', '@'],
            ['Venta de planes', (string) ($k['planes_monto'] ?? 0), '$#,##0'],
            ['Pymes activas', (string) ($k['pymes_activas'] ?? 0), '0'],
        ];
        $fila = 5;
        $cols = ['A', 'C', 'E'];
        $i = 0;
        foreach ($kpis as [$titulo, $valor, $fmt]) {
            $col = $cols[$i % 3];
            $colFin = chr(ord($col) + 1);
            if ($i % 3 === 0 && $i > 0) {
                $fila += 3;
            }
            $this->tarjetaKpi($h, $col, $colFin, $fila, $titulo, $valor, $fmt);
            $i++;
        }
        $filaTabla = $fila + 4;

        // --- Tabla: reservas por mes (cantidades, sin montos de las pymes) ---
        $h->setCellValue("A{$filaTabla}", 'Reservas por mes');
        $h->getStyle("A{$filaTabla}")->getFont()->setBold(true)->setSize(13)->getColor()->setRGB(self::TINTA);
        $filaTabla++;

        $encabezados = ['Mes', 'Reservas'];
        $this->encabezadoTabla($h, $filaTabla, $encabezados);
        $inicioDatos = $filaTabla + 1;
        $r = $inicioDatos;
        foreach (($d['ventasMes'] ?? []) as $ym => $v) {
            $h->setCellValue("A{$r}", $ym);
            $h->setCellValue("B{$r}", (int) $v['n']);
            $r++;
        }
        $finDatos = $r - 1;
        if ($finDatos >= $inicioDatos) {
            $this->bordesTabla($h, "A{$filaTabla}:B{$finDatos}");
            $this->rayado($h, $inicioDatos, $finDatos, 'A', 'B');
            $this->grafico($h, $inicioDatos, $finDatos, $filaTabla);
        }
    }

    private function hojaPymes(Worksheet $h, array $resumen): void
    {
        $h->setTitle('Emprendimientos');
        $h->setShowGridlines(false);
        foreach (['A' => 32, 'B' => 18, 'C' => 14, 'D' => 18, 'E' => 18] as $col => $w) {
            $h->getColumnDimension($col)->setWidth($w);
        }

        $h->mergeCells('A1:E1');
        $h->setCellValue('A1', 'Resumen por emprendimiento');
        $h->getStyle('A1')->getFont()->setBold(true)->setSize(16)->getColor()->setRGB('FFFFFF');
        $h->getStyle('A1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::VERDE);
        $h->getStyle('A1')->getAlignment()->setVertical(Alignment::VERTICAL_CENTER)->setIndent(1);
        $h->getRowDimension(1)->setRowHeight(24);

        $this->encabezadoTabla($h, 3, ['Emprendimiento', 'Plan', 'Reservas concretadas']);
        $r = 4;
        foreach ($resumen as $p) {
            // Nombre del emprendimiento: texto libre escrito por la pyme (dato no
            // confiable). Se fuerza como TYPE_STRING para que un nombre como
            // "=cmd|'/c calc'!A1" no se interprete como formula al abrir el Excel.
            $h->setCellValueExplicit("A{$r}", (string) $p['nombre'], DataType::TYPE_STRING);
            $h->setCellValue("B{$r}", $p['plan']);
            $h->setCellValue("C{$r}", (int) $p['n']);
            $r++;
        }
        $fin = $r - 1;
        if ($fin >= 4) {
            $this->bordesTabla($h, "A3:C{$fin}");
            $this->rayado($h, 4, $fin, 'A', 'C');
            $h->freezePane('A4');
        }
    }

    private function tarjetaKpi(Worksheet $h, string $c1, string $c2, int $fila, string $titulo, string $valor, string $fmt): void
    {
        $rango = "{$c1}{$fila}:{$c2}" . ($fila + 1);
        $h->mergeCells("{$c1}{$fila}:{$c2}{$fila}");
        $h->mergeCells("{$c1}" . ($fila + 1) . ":{$c2}" . ($fila + 1));
        $h->setCellValue("{$c1}{$fila}", $titulo);
        $h->getStyle("{$c1}{$fila}")->getFont()->setSize(9)->setBold(true)->getColor()->setRGB('6B7A52');
        $celdaValor = "{$c1}" . ($fila + 1);
        $h->setCellValue($celdaValor, is_numeric($valor) ? (int) $valor : $valor);
        if ($fmt !== '@') {
            $h->getStyle($celdaValor)->getNumberFormat()->setFormatCode($fmt);
        }
        $h->getStyle($celdaValor)->getFont()->setBold(true)->setSize(16)->getColor()->setRGB(self::VERDE);
        $h->getStyle($rango)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::CREMA);
        $h->getStyle($rango)->getAlignment()->setIndent(1);
        $h->getStyle($rango)->getBorders()->getOutline()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB(self::VERDE_CLARO);
    }

    private function encabezadoTabla(Worksheet $h, int $fila, array $cols): void
    {
        $letra = 'A';
        foreach ($cols as $txt) {
            $h->setCellValue("{$letra}{$fila}", $txt);
            $letra++;
        }
        $ultima = chr(ord('A') + count($cols) - 1);
        $rango = "A{$fila}:{$ultima}{$fila}";
        $h->getStyle($rango)->getFont()->setBold(true)->getColor()->setRGB('FFFFFF');
        $h->getStyle($rango)->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB(self::VERDE);
        $h->freezePane('A' . ($fila + 1));
    }

    private function bordesTabla(Worksheet $h, string $rango): void
    {
        $h->getStyle($rango)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN)->getColor()->setRGB('DADED0');
    }

    private function rayado(Worksheet $h, int $ini, int $fin, string $c1, string $c2): void
    {
        for ($r = $ini; $r <= $fin; $r++) {
            if (($r - $ini) % 2 === 1) {
                $h->getStyle("{$c1}{$r}:{$c2}{$r}")->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('F3F5EC');
            }
        }
    }

    /** Grafico de barras de la venta por mes (columna C), usando los meses (A). */
    private function grafico(Worksheet $h, int $ini, int $fin, int $filaEncabezado): void
    {
        $titulo = 'Resumen';
        $valores = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_NUMBER, "{$titulo}!\$B\${$ini}:\$B\${$fin}", null, $fin - $ini + 1)];
        $etiquetas = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, "{$titulo}!\$A\${$ini}:\$A\${$fin}", null, $fin - $ini + 1)];
        $leyendaSerie = [new DataSeriesValues(DataSeriesValues::DATASERIES_TYPE_STRING, "{$titulo}!\$B\${$filaEncabezado}", null, 1)];

        $serie = new DataSeries(
            DataSeries::TYPE_BARCHART,
            DataSeries::GROUPING_STANDARD,
            range(0, count($valores) - 1),
            $leyendaSerie,
            $etiquetas,
            $valores
        );
        $serie->setPlotDirection(DataSeries::DIRECTION_COL);

        $plot = new PlotArea(null, [$serie]);
        $leyenda = new Legend(Legend::POSITION_BOTTOM, null, false);
        $chart = new Chart('ventasMes', new Title('Reservas por mes'), $leyenda, $plot);

        $col = 'E';
        $chart->setTopLeftPosition("{$col}{$filaEncabezado}");
        $chart->setBottomRightPosition('K' . ($filaEncabezado + 15));
        $h->addChart($chart);
    }
}
