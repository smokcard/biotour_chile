<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Datos de DEMO para los reportes del panel de administracion:
 * varios emprendimientos (pymes), sus ofertas, y reservas / pagos / ventas de
 * planes repartidos por meses. Es rerunnable: borra primero sus propios datos
 * (reservas con origen 'demo', pymes con rut 'DEMO-%', ventas de plan) y los
 * vuelve a crear.
 *
 *   php spark db:seed AnaliticaDemoSeeder
 */
class AnaliticaDemoSeeder extends Seeder
{
    public function run(): void
    {
        $db = $this->db;

        $estadoId = static function (string $entidad, string $codigo) use ($db): int {
            $row = $db->table('estado')->select('id')->where('entidad', $entidad)->where('codigo', $codigo)->get()->getRow();
            return $row ? (int) $row->id : 0;
        };
        $catId = static function (string $slug) use ($db): int {
            $row = $db->table('categoria')->select('id')->where('slug', $slug)->get()->getRow();
            return $row ? (int) $row->id : 1;
        };
        $comId = static function (string $slug) use ($db): int {
            $row = $db->table('comuna')->select('id')->where('slug', $slug)->get()->getRow();
            return $row ? (int) $row->id : 11;
        };
        $planId = static function (string $slug) use ($db): int {
            $row = $db->table('plan')->select('id,precio_mensual')->where('slug', $slug)->get()->getRow();
            return $row ? (int) $row->id : 1;
        };
        $planPrecio = static function (int $id) use ($db): int {
            $row = $db->table('plan')->select('precio_mensual')->where('id', $id)->get()->getRow();
            return $row ? (int) $row->precio_mensual : 0;
        };

        // ---------- 1) Limpiar datos demo previos ----------
        $demoPymes = $db->table('pyme')->select('id')->like('rut', 'DEMO-', 'after')->get()->getResultArray();
        $demoPymeIds = array_map(static fn ($r) => (int) $r['id'], $demoPymes);
        if ($demoPymeIds) {
            $demoOfertas = $db->table('oferta')->select('id')->whereIn('pyme_id', $demoPymeIds)->get()->getResultArray();
            $demoOfertaIds = array_map(static fn ($r) => (int) $r['id'], $demoOfertas);
            if ($demoOfertaIds) {
                $db->table('media')->whereIn('oferta_id', $demoOfertaIds)->delete();
            }
        }
        // Reservas demo (en cualquier oferta): primero sus pagos (FK), luego las reservas.
        $db->query("DELETE FROM pago WHERE reserva_id IN (SELECT id FROM reserva WHERE origen = 'demo')");
        $db->table('reserva')->where('origen', 'demo')->delete();
        $db->table('venta_plan')->truncate();
        if ($demoPymeIds) {
            $db->table('oferta')->whereIn('pyme_id', $demoPymeIds)->delete();
            $db->table('pyme')->whereIn('id', $demoPymeIds)->delete();
        }
        $db->table('usuario')->like('email', 'demo+', 'after')->delete();

        // ---------- 2) Emprendedores + pymes ----------
        $rolPyme   = $estadoId('usuario', 'activo'); // placeholder; se corrige abajo
        $rolPymeId = (int) ($db->table('rol')->select('id')->where('codigo', 'pyme')->get()->getRow()->id ?? 2);
        $uActivo   = $estadoId('usuario', 'activo');
        $pymeActiva = $estadoId('pyme', 'activa');
        $hash = password_hash('Biotour.2026', PASSWORD_DEFAULT);
        $ahora = date('Y-m-d H:i:s');

        // [nombre_fantasia, email, comuna_slug, plan_slug, fuerza (peso de ventas), mes_inicio 'Y-m']
        $defsPymes = [
            ['Termas del Valle',   'Patricia Soto',   'alto-biobio',  'crece',         1.4, '2025-12'],
            ['Aventura Pehuenche', 'Rodrigo Nahuel',  'antuco',       'emprende',      0.8, '2026-02'],
            ['Sabores del Biobío', 'Claudia Fuentes', 'los-angeles',  'crece',         1.1, '2026-01'],
            ['EcoLodge Laguna',    'Marcelo Vidal',   'laja',         'socio-biotour', 1.6, '2025-12'],
        ];

        $pymes = []; // id => ['peso'=>, 'plan_id'=>, 'inicio'=>]
        $i = 0;
        foreach ($defsPymes as [$nombre, $persona, $comuna, $plan, $peso, $inicio]) {
            $i++;
            $partes = explode(' ', $persona, 2);
            $db->table('usuario')->insert([
                'rol_id' => $rolPymeId, 'estado_id' => $uActivo,
                'nombre' => $partes[0], 'apellidos' => $partes[1] ?? '',
                'email' => 'demo+pyme' . $i . '@biotour.cl', 'password_hash' => $hash,
                'creado_en' => $ahora,
            ]);
            $uid = (int) $db->insertID();
            $pid_plan = $planId($plan);
            $db->table('pyme')->insert([
                'usuario_id' => $uid, 'estado_id' => $pymeActiva, 'comuna_id' => $comId($comuna),
                'region' => 'Biobío', 'plan_id' => $pid_plan,
                'nombre_fantasia' => $nombre, 'razon_social' => $nombre . ' SpA',
                'rut' => 'DEMO-' . (70000000 + $i) . '-' . $i, 'tipo_contribuyente' => 'no_formalizado', 'inicio_actividades' => 0,
                'telefono_contacto' => '5699000000' . $i,
                'direccion' => 'Direccion ' . $i, 'descripcion' => 'Emprendimiento de demostracion para reportes.',
                'aprobada_por' => 1, 'aprobada_en' => $ahora, 'sancion' => 'ninguna',
            ]);
            $pid = (int) $db->insertID();
            $pymes[$pid] = ['peso' => $peso, 'plan_id' => $pid_plan, 'inicio' => $inicio, 'nombre' => $nombre];
        }

        // ---------- 3) Ofertas de las pymes demo (reusando fotos existentes) ----------
        // [pyme_index(0..3), nombre, categoria_slug, precio_base, unidad, foto_n]
        $defsOfertas = [
            [0, 'Circuito de termas al aire libre', 'termas',      28000, 'persona', 4],
            [0, 'Tinajas con vista a la cordillera', 'relax',      22000, 'persona', 10],
            [1, 'Rafting y canopy Pehuenche',       'aventura',    35000, 'persona', 3],
            [1, 'Trekking guiado Laguna del Laja',  'trekking',    18000, 'persona', 8],
            [2, 'Ruta de sabores campesinos',       'gastronomia', 16000, 'persona', 6],
            [2, 'Cena mapuche con productos locales','gastronomia',24000, 'persona', 9],
            [3, 'Domos frente a la laguna',         'alojamientos',62000, 'noche',   1],
            [3, 'Kayak y pesca en la laguna',       'rio-y-lagos', 30000, 'persona', 5],
        ];
        $pymeIds = array_keys($pymes);
        $ofPub = $estadoId('oferta', 'publicada');
        $ofertaInfo = []; // oferta_id => ['pyme'=>pid,'precio'=>]
        foreach ($defsOfertas as $k => [$pix, $nombre, $cat, $precio, $unidad, $foton]) {
            $pid = $pymeIds[$pix];
            $slug = $this->slug($nombre) . '-' . ($k + 1);
            $db->table('oferta')->insert([
                'pyme_id' => $pid, 'categoria_id' => $catId($cat), 'comuna_id' => $comId($defsPymes[$pix][2]),
                'estado_id' => $ofPub, 'slug' => $slug, 'nombre' => $nombre,
                'descripcion' => 'Experiencia de demostracion para los reportes del panel.',
                'capacidad' => 10, 'precio_base' => $precio, 'unidad_precio' => $unidad,
                'disponible' => 1, 'politica_cancelacion' => 'flexible', 'es_ejemplo' => 1,
                'creado_en' => $ahora,
            ]);
            $oid = (int) $db->insertID();
            $ofertaInfo[$oid] = ['pyme' => $pid, 'precio' => $precio];
            // media reusando una foto existente
            $db->table('media')->insert([
                'oferta_id' => $oid, 'subido_por' => 1, 'tipo' => 'foto',
                'ruta' => 'ofertas/oferta-' . $foton . '.jpg', 'ruta_webp' => null,
                'ruta_thumb_blur' => 'ofertas/oferta-' . $foton . '_blur.jpg', 'orden' => 0,
            ]);
        }

        // Incluir tambien la pyme existente (pyme 1) y sus ofertas en el universo de ventas.
        $pyme1 = $db->table('pyme')->select('id,plan_id')->notLike('rut', 'DEMO-', 'after')->get()->getRow();
        if ($pyme1) {
            $pymes[(int) $pyme1->id] = ['peso' => 1.2, 'plan_id' => (int) ($pyme1->plan_id ?: $planId('crece')), 'inicio' => '2025-12', 'nombre' => 'Cabanas del Rio Biobio'];
            foreach ($db->table('oferta')->select('id,precio_base')->where('pyme_id', $pyme1->id)->get()->getResultArray() as $o) {
                $ofertaInfo[(int) $o['id']] = ['pyme' => (int) $pyme1->id, 'precio' => (int) $o['precio_base']];
            }
        }

        // ---------- 4) Reservas + pagos por meses ----------
        mt_srand(2026);
        // reserva.viajero_id referencia usuario(id): usamos usuarios con rol viajero.
        $viajeros = array_map(
            static fn ($r) => (int) $r['id'],
            $db->table('usuario u')->select('u.id')->join('rol r', 'r.id = u.rol_id')->where('r.codigo', 'viajero')->get()->getResultArray()
        );
        if (! $viajeros) {
            $viajeros = [3];
        }
        $rReservada = $estadoId('reserva', 'reservada');
        $rCompletada = $estadoId('reserva', 'completada');
        $rCancelada = $estadoId('reserva', 'cancelada');
        $rPendiente = $estadoId('reserva', 'pendiente');
        $pagoValidado = $estadoId('pago', 'validado');

        // Agrupar ofertas por pyme para repartir reservas segun el "peso".
        $ofertasPorPyme = [];
        foreach ($ofertaInfo as $oid => $info) {
            $ofertasPorPyme[$info['pyme']][] = $oid;
        }

        // Estacionalidad: verano (12,1,2) y vacaciones de invierno (7) mas altas.
        $factorMes = [1 => 1.3, 2 => 1.2, 3 => .8, 4 => .6, 5 => .5, 6 => .6, 7 => 1.1, 8 => .7, 9 => .8, 10 => .9, 11 => 1.0, 12 => 1.4];

        // Meses: desde 2025-12 hasta 2026-11.
        $meses = [];
        $cursor = strtotime('2025-12-01');
        for ($mI = 0; $mI < 12; $mI++) {
            $meses[] = date('Y-m', $cursor);
            $cursor = strtotime('+1 month', $cursor);
        }

        $totalReservas = 0;
        foreach ($pymes as $pid => $meta) {
            $ofertas = $ofertasPorPyme[$pid] ?? [];
            if (! $ofertas) {
                continue;
            }
            foreach ($meses as $ym) {
                if ($ym < $meta['inicio']) {
                    continue;
                }
                [$yy, $mm] = array_map('intval', explode('-', $ym));
                $fm = $factorMes[$mm] ?? 1.0;
                // cantidad de reservas de esta pyme en este mes
                $base = $meta['peso'] * $fm * 2.2;
                $cant = max(0, (int) round($base + mt_rand(-1, 1)));
                for ($c = 0; $c < $cant; $c++) {
                    $oid = $ofertas[array_rand($ofertas)];
                    $precio = max(8000, (int) $ofertaInfo[$oid]['precio']);
                    $personas = mt_rand(1, 4);
                    $monto = $precio * $personas;
                    $dia = mt_rand(1, 28);
                    $fIni = sprintf('%04d-%02d-%02d', $yy, $mm, $dia);
                    $fFin = date('Y-m-d', strtotime($fIni . ' +' . mt_rand(1, 3) . ' day'));
                    $creado = $fIni . ' ' . sprintf('%02d:%02d:00', mt_rand(8, 20), mt_rand(0, 59));
                    // distribucion de estado
                    $d = mt_rand(1, 100);
                    if ($d <= 65) {
                        $estado = $rCompletada;
                        $concretada = true;
                    } elseif ($d <= 80) {
                        $estado = $rReservada;
                        $concretada = true;
                    } elseif ($d <= 92) {
                        $estado = $rCancelada;
                        $concretada = false;
                    } else {
                        $estado = $rPendiente;
                        $concretada = false;
                    }
                    $db->table('reserva')->insert([
                        'codigo' => 'DEMO' . str_pad((string) (++$totalReservas), 5, '0', STR_PAD_LEFT),
                        'oferta_id' => $oid, 'viajero_id' => $viajeros[array_rand($viajeros)],
                        'estado_id' => $estado, 'origen' => 'demo',
                        'codigo_confirmacion' => $concretada ? strtoupper(bin2hex(random_bytes(3))) : null,
                        'fecha_inicio' => $fIni, 'fecha_fin' => $fFin, 'personas' => $personas,
                        'monto_total' => $monto, 'creado_en' => $creado,
                    ]);
                    $rid = (int) $db->insertID();
                    if ($concretada) {
                        $db->table('pago')->insert([
                            'reserva_id' => $rid, 'estado_id' => $pagoValidado, 'monto' => $monto,
                            'subido_en' => $creado, 'validado_por' => 1, 'validado_en' => $creado,
                        ]);
                    }
                }
            }
        }

        // ---------- 5) Ventas de planes por mes ----------
        $ventasPlan = 0;
        foreach ($pymes as $pid => $meta) {
            $precioPlan = $planPrecio($meta['plan_id']);
            if ($precioPlan <= 0) {
                // plan a medida: monto negociado de ejemplo
                $precioPlan = 199990;
            }
            foreach ($meses as $ym) {
                if ($ym < $meta['inicio']) {
                    continue;
                }
                $medio = $ym >= '2026-06' ? 'mercado_pago' : 'manual';
                $db->table('venta_plan')->insert([
                    'pyme_id' => $pid, 'plan_id' => $meta['plan_id'], 'monto' => $precioPlan,
                    'estado' => 'pagado', 'medio_pago' => $medio, 'referencia' => null,
                    'periodo' => $ym, 'creado_en' => $ym . '-05 10:00:00',
                ]);
                $ventasPlan++;
            }
        }

        echo "AnaliticaDemoSeeder: " . count($pymes) . " pymes, " . count($ofertaInfo) . " ofertas, "
            . $totalReservas . " reservas, " . $ventasPlan . " ventas de plan.\n";
    }

    private function slug(string $t): string
    {
        $t = strtr($t, ['á' => 'a', 'é' => 'e', 'í' => 'i', 'ó' => 'o', 'ú' => 'u', 'ñ' => 'n', 'Á' => 'a', 'É' => 'e', 'Í' => 'i', 'Ó' => 'o', 'Ú' => 'u', 'Ñ' => 'n']);
        $t = strtolower(trim($t));
        $t = preg_replace('/[^a-z0-9]+/', '-', $t);

        return trim((string) $t, '-');
    }
}
