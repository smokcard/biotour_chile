<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Consultas agregadas para los reportes del panel de administracion:
 * ventas (reservas concretadas), ventas de planes, ranking de pymes,
 * rendimiento mensual y mapa de calor pyme x mes.
 *
 * "Venta concretada" = reserva en estado 'reservada' o 'completada'.
 */
class ReporteModel extends Model
{
    protected $table = 'reserva';

    /** Codigos de estado de reserva que cuentan como venta concretada. */
    private array $concretadas = ['reservada', 'completada'];

    /** Base: reservas concretadas, opcionalmente de una pyme. */
    private function baseVentas(?int $pymeId = null)
    {
        $b = $this->db->table('reserva r')
            ->join('estado e', 'e.id = r.estado_id')
            ->join('oferta o', 'o.id = r.oferta_id')
            ->join('pyme p', 'p.id = o.pyme_id')
            ->whereIn('e.codigo', $this->concretadas);
        if ($pymeId) {
            $b->where('p.id', $pymeId);
        }

        return $b;
    }

    /** Indicadores principales. */
    public function kpis(?int $pymeId = null): array
    {
        $v = $this->baseVentas($pymeId)
            ->select('COUNT(*) n, COALESCE(SUM(r.monto_total),0) monto')
            ->get()->getRowArray();

        $totB = $this->db->table('reserva r')->join('oferta o', 'o.id = r.oferta_id');
        if ($pymeId) {
            $totB->where('o.pyme_id', $pymeId);
        }
        $totales = $totB->countAllResults();

        $planB = $this->db->table('venta_plan')->selectSum('monto')->where('estado', 'pagado');
        if ($pymeId) {
            $planB->where('pyme_id', $pymeId);
        }
        $plan = $planB->get()->getRowArray();

        $n = (int) ($v['n'] ?? 0);
        $monto = (int) ($v['monto'] ?? 0);

        return [
            'ventas_n'      => $n,
            'ventas_monto'  => $monto,
            'ticket'        => $n > 0 ? (int) round($monto / $n) : 0,
            'reservas_tot'  => (int) $totales,
            'conversion'    => $totales > 0 ? round($n * 100 / $totales, 1) : 0.0,
            'planes_monto'  => (int) ($plan['monto'] ?? 0),
            'pymes_activas' => (int) $this->db->table('pyme p')->join('estado e', 'e.id = p.estado_id')->where('e.codigo', 'activa')->countAllResults(),
        ];
    }

    /** Lista continua de meses 'YYYY-MM' presentes en las ventas. */
    public function meses(): array
    {
        $row = $this->baseVentas()
            ->select('MIN(r.fecha_inicio) ini, MAX(r.fecha_inicio) fin')
            ->get()->getRowArray();
        if (empty($row['ini'])) {
            return [date('Y-m')];
        }
        $meses = [];
        $cur = strtotime(date('Y-m-01', strtotime($row['ini'])));
        $fin = strtotime(date('Y-m-01', strtotime($row['fin'])));
        while ($cur <= $fin) {
            $meses[] = date('Y-m', $cur);
            $cur = strtotime('+1 month', $cur);
        }

        return $meses;
    }

    /** Venta concretada por mes [YYYY-MM => monto]. */
    public function ventasPorMes(?int $pymeId = null): array
    {
        $rows = $this->baseVentas($pymeId)
            ->select("DATE_FORMAT(r.fecha_inicio,'%Y-%m') ym, SUM(r.monto_total) monto, COUNT(*) n")
            ->groupBy('ym')->orderBy('ym')->get()->getResultArray();
        $out = [];
        foreach ($this->meses() as $m) {
            $out[$m] = ['monto' => 0, 'n' => 0];
        }
        foreach ($rows as $r) {
            $out[$r['ym']] = ['monto' => (int) $r['monto'], 'n' => (int) $r['n']];
        }

        return $out;
    }

    /** Venta de planes por mes [YYYY-MM => monto]. */
    public function ventasPlanPorMes(): array
    {
        $rows = $this->db->table('venta_plan')
            ->select('periodo, SUM(monto) monto, COUNT(*) n')
            ->where('estado', 'pagado')
            ->groupBy('periodo')->orderBy('periodo')->get()->getResultArray();
        $out = [];
        foreach ($rows as $r) {
            $out[$r['periodo']] = ['monto' => (int) $r['monto'], 'n' => (int) $r['n']];
        }

        return $out;
    }

    /** Venta de planes agrupada por plan [nombre => monto]. */
    public function ventasPlanPorPlan(): array
    {
        $rows = $this->db->table('venta_plan vp')
            ->select('pl.nombre, SUM(vp.monto) monto')
            ->join('plan pl', 'pl.id = vp.plan_id')
            ->where('vp.estado', 'pagado')
            ->groupBy('pl.id')->orderBy('monto', 'DESC')->get()->getResultArray();
        $out = [];
        foreach ($rows as $r) {
            $out[$r['nombre']] = (int) $r['monto'];
        }

        return $out;
    }

    /** Ranking de pymes por venta concretada. */
    public function topPymes(int $limite = 10): array
    {
        return $this->baseVentas()
            ->select('p.id, p.nombre_fantasia nombre, COUNT(*) n, SUM(r.monto_total) monto')
            ->groupBy('p.id')->orderBy('monto', 'DESC')->limit($limite)
            ->get()->getResultArray();
    }

    /** Resumen por pyme: ventas, dinero, ticket, reservas totales, plan. */
    public function resumenPorPyme(): array
    {
        $ventas = $this->baseVentas()
            ->select('p.id, p.nombre_fantasia nombre, COUNT(*) n, SUM(r.monto_total) monto')
            ->groupBy('p.id')->get()->getResultArray();
        $idx = [];
        foreach ($ventas as $v) {
            $idx[(int) $v['id']] = $v;
        }

        $pymes = $this->db->table('pyme p')
            ->select('p.id, p.nombre_fantasia nombre, pl.nombre plan')
            ->join('plan pl', 'pl.id = p.plan_id', 'left')
            ->join('estado e', 'e.id = p.estado_id')
            ->where('e.codigo', 'activa') // no listar pymes inactivas en el resumen
            ->get()->getResultArray();

        $out = [];
        foreach ($pymes as $p) {
            $id = (int) $p['id'];
            $n = (int) ($idx[$id]['n'] ?? 0);
            $monto = (int) ($idx[$id]['monto'] ?? 0);
            $out[] = [
                'id'     => $id,
                'nombre' => $p['nombre'],
                'plan'   => $p['plan'] ?? '—',
                'n'      => $n,
                'monto'  => $monto,
                'ticket' => $n > 0 ? (int) round($monto / $n) : 0,
            ];
        }
        usort($out, static fn ($a, $b) => $b['monto'] <=> $a['monto']);

        return $out;
    }

    /**
     * Mapa de calor: filas = pymes, columnas = meses, valor = monto concretado.
     * Devuelve ['meses'=>[...], 'filas'=>[['nombre'=>,'valores'=>[mes=>monto],'total'=>], ...], 'max'=>int].
     */
    public function heatmapPymeMes(): array
    {
        $meses = $this->meses();
        // Conteo de reservas (no montos): el admin ve cantidades, no las ventas de las pymes.
        $rows = $this->baseVentas()
            ->select("p.id, p.nombre_fantasia nombre, DATE_FORMAT(r.fecha_inicio,'%Y-%m') ym, COUNT(*) monto")
            ->groupBy(['p.id', 'ym'])->get()->getResultArray();

        $mapa = [];
        $nombres = [];
        foreach ($rows as $r) {
            $id = (int) $r['id'];
            $nombres[$id] = $r['nombre'];
            $mapa[$id][$r['ym']] = (int) $r['monto'];
        }

        $max = 0;
        $filas = [];
        foreach ($nombres as $id => $nombre) {
            $valores = [];
            $total = 0;
            foreach ($meses as $m) {
                $val = $mapa[$id][$m] ?? 0;
                $valores[$m] = $val;
                $total += $val;
                $max = max($max, $val);
            }
            $filas[] = ['id' => $id, 'nombre' => $nombre, 'valores' => $valores, 'total' => $total];
        }
        usort($filas, static fn ($a, $b) => $b['total'] <=> $a['total']);

        return ['meses' => $meses, 'filas' => $filas, 'max' => $max];
    }

    /** Lista de pymes (para el filtro). */
    public function pymesParaFiltro(): array
    {
        return $this->db->table('pyme')->select('id, nombre_fantasia nombre')->orderBy('nombre_fantasia')->get()->getResultArray();
    }
}
