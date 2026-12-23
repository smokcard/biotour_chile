<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Models\CuponModel;
use App\Models\OfertaModel;

/**
 * Carrito de experiencias (en sesion). El pago no se procesa aqui: se muestra el
 * detalle de lo que corresponde pagar y se continua a la reserva de cada
 * experiencia (modulo del otro grupo) donde se coordina el pago/transferencia.
 * Los cupones SOLO aplican a cabañas (categoria "alojamientos").
 */
class Carrito extends BaseController
{
    /** Categoria sobre la que aplican los cupones (cabañas). */
    private const CATEGORIA_CABANAS = 'alojamientos';

    /**
     * Resuelve el detalle del carrito.
     * @return array{0: array, 1: int, 2: int} [ofertas, totalGeneral, subtotalCabanas]
     */
    private function detalle(): array
    {
        $items = carrito_items();
        if ($items === []) {
            return [[], 0, 0];
        }
        [$ofertas] = (new OfertaModel())->buscar(['ids' => array_keys($items)], 1, 100);

        // Poda: quita del carrito lo que ya no este publicado/exista.
        $validos = array_map('intval', array_column($ofertas, 'id'));
        $podado  = array_intersect_key($items, array_flip($validos));
        if (count($podado) !== count($items)) {
            session()->set('carrito', $podado);
        }

        // Servicios (etiquetas) de cada oferta para mostrar el detalle completo.
        $servicios = (new OfertaModel())->etiquetasDe($validos);

        $total = 0;
        $cabanas = 0;
        foreach ($ofertas as &$o) {
            $tope = (int) ($o['capacidad'] ?? 0) ?: 99;
            $cant = max(1, min($tope, (int) ($items[$o['id']] ?? 1)));
            $o['cantidad']    = $cant;
            $o['subtotal']    = (int) $o['precio_base'] * $cant;
            $o['es_cabana']   = ($o['categoria_slug'] ?? '') === self::CATEGORIA_CABANAS;
            $o['disponible']  = (int) ($o['disponible'] ?? 1);
            $o['servicios']   = $servicios[(int) $o['id']] ?? [];
            $total   += $o['subtotal'];
            if ($o['es_cabana']) {
                $cabanas += $o['subtotal'];
            }
        }
        unset($o);

        return [$ofertas, $total, $cabanas];
    }

    /** Valida el cupon de la sesion contra el subtotal de cabañas. */
    private function cuponInfo(int $subtotalCabanas): array
    {
        $codigo = strtoupper(trim((string) session('cupon')));
        if ($codigo === '') {
            return ['codigo' => '', 'ok' => false, 'descuento' => 0, 'cupon' => null, 'error' => ''];
        }
        $model = new CuponModel();
        // Primero: ¿el codigo existe y esta activo? (asi no decimos "solo aplica a
        // cabañas" cuando en realidad el codigo no existe).
        $cupon = $model->porCodigo($codigo);
        if (! $cupon || (int) $cupon['activo'] !== 1) {
            return ['codigo' => $codigo, 'ok' => false, 'descuento' => 0, 'cupon' => null,
                'error' => 'El cupón no existe o no está activo.'];
        }
        if ($subtotalCabanas <= 0) {
            return ['codigo' => $codigo, 'ok' => false, 'descuento' => 0, 'cupon' => null,
                'error' => 'El cupón solo aplica a cabañas y no tienes cabañas en el carrito.'];
        }
        $res = $model->validar($codigo, $subtotalCabanas);

        return ['codigo' => $codigo] + $res;
    }

    private function datosVista(): array
    {
        [$ofertas, $total, $cabanas] = $this->detalle();
        $cupon = $this->cuponInfo($cabanas);
        $descuento = (int) ($cupon['descuento'] ?? 0);

        return [
            'ofertas'    => $ofertas,
            'total'      => $total,
            'cabanas'    => $cabanas,
            'cupon'      => $cupon,
            'descuento'  => $descuento,
            'totalFinal' => max(0, $total - $descuento),
        ];
    }

    public function index()
    {
        return $this->render('portal/carrito', ['titulo' => 'Tu carrito · BioTour'] + $this->datosVista());
    }

    public function agregar()
    {
        $ofertaId = (int) $this->request->getPost('oferta_id');
        $cantidad = (int) ($this->request->getPost('cantidad') ?: 1);
        $cap      = $this->capacidadDe($ofertaId);
        // La oferta debe existir (capacidad 0 = no existe) antes de agregarla.
        if ($cap <= 0) {
            return redirect()->to(site_url('carrito'))->with('error', 'Esa experiencia no está disponible.');
        }
        $antes    = (int) (carrito_items()[$ofertaId] ?? 0);

        carrito_agregar($ofertaId, $cantidad, $cap ?: 99);

        if ($cap > 0 && ($antes + max(1, $cantidad)) > $cap) {
            return redirect()->to(site_url('carrito'))
                ->with('error', "Esta experiencia admite hasta {$cap} personas. Dejamos {$cap} en el carrito.");
        }

        return redirect()->to(site_url('carrito'))->with('exito', 'Agregamos la experiencia a tu carrito.');
    }

    public function actualizar()
    {
        $ofertaId = (int) $this->request->getPost('oferta_id');
        $crudo    = trim((string) $this->request->getPost('cantidad'));
        $cantidad = (int) $crudo;
        $cap      = $this->capacidadDe($ofertaId);

        carrito_actualizar($ofertaId, $cantidad, $cap ?: 99);

        // Avisa si el numero no era valido o superaba el maximo (ya se acoto).
        if ($crudo === '' || ! ctype_digit($crudo) || $cantidad < 1) {
            return redirect()->to(site_url('carrito'))
                ->with('error', 'Ingresa un número de personas válido. Dejamos 1 en el carrito.');
        }
        if ($cap > 0 && $cantidad > $cap) {
            return redirect()->to(site_url('carrito'))
                ->with('error', "Esta experiencia admite hasta {$cap} personas.");
        }

        return redirect()->to(site_url('carrito'));
    }

    /** Capacidad (maximo de personas) de una oferta publicada; 0 si no existe. */
    private function capacidadDe(int $ofertaId): int
    {
        if ($ofertaId <= 0) {
            return 0;
        }
        $row = \Config\Database::connect()->table('oferta')
            ->select('capacidad')->where('id', $ofertaId)->get()->getRowArray();

        return (int) ($row['capacidad'] ?? 0);
    }

    public function quitar(int $id)
    {
        carrito_quitar($id);

        return redirect()->to(site_url('carrito'))->with('exito', 'Quitamos la experiencia del carrito.');
    }

    public function vaciar()
    {
        carrito_vaciar();
        session()->remove('cupon');

        return redirect()->to(site_url('carrito'))->with('exito', 'Vaciamos tu carrito.');
    }

    /** Aplica un cupon (solo valido sobre cabañas). */
    public function cupon()
    {
        $codigo = strtoupper(trim((string) $this->request->getPost('cupon')));
        if ($codigo === '') {
            session()->remove('cupon');

            return redirect()->to(site_url('carrito'))->with('error', 'Ingresa un código de cupón.');
        }
        [, , $cabanas] = $this->detalle();
        $model = new CuponModel();
        // El codigo debe existir y estar activo antes de hablar de cabañas.
        $cupon = $model->porCodigo($codigo);
        if (! $cupon || (int) $cupon['activo'] !== 1) {
            return redirect()->to(site_url('carrito'))->with('error', 'El cupón no existe o no está activo.');
        }
        if ($cabanas <= 0) {
            return redirect()->to(site_url('carrito'))->with('error', 'El cupón solo aplica a cabañas y no tienes cabañas en el carrito.');
        }
        $res = $model->validar($codigo, $cabanas);
        if (! $res['ok']) {
            return redirect()->to(site_url('carrito'))->with('error', $res['error']);
        }
        session()->set('cupon', $codigo);

        return redirect()->to(site_url('carrito'))->with('exito', 'Cupón aplicado: ' . $codigo . '.');
    }

    public function quitarCupon()
    {
        session()->remove('cupon');

        return redirect()->to(site_url('carrito'))->with('exito', 'Quitamos el cupon.');
    }

    /** Resumen de pago: detalle y total. El pago se coordina al reservar cada experiencia. */
    public function pago()
    {
        $datos = $this->datosVista();
        if ($datos['ofertas'] === []) {
            return redirect()->to(site_url('carrito'))->with('error', 'Tu carrito esta vacio.');
        }

        return $this->render('portal/carrito_pago', ['titulo' => 'Resumen de pago · BioTour'] + $datos);
    }
}
