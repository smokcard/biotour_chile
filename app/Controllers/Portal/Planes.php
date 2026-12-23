<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Models\EstadoModel;
use App\Models\PlanModel;
use App\Models\PymeModel;
use App\Models\SolicitudCambioModel;

class Planes extends BaseController
{
    public function index()
    {
        $pyme = (autenticado() && es_rol('pyme')) ? (new PymeModel())->porUsuario((int) usuario_id()) : null;

        return $this->render('portal/planes', [
            'titulo'      => 'Planes y beneficios · BioTour',
            'descripcion' => 'Elige el plan que acompana tu forma de viajar por el Biobío.',
            'planes'      => (new PlanModel())->activosConBeneficios(),
            'esPyme'      => $pyme !== null,
            'pymePlanId'  => $pyme ? (int) ($pyme['plan_id'] ?? 0) : 0,
        ]);
    }

    /**
     * Una pyme solicita cambiar/subir de plan. Como las pymes no tienen panel,
     * la peticion llega al admin como una solicitud de cambio (entidad "pyme"),
     * y al aprobarla se aplica el nuevo plan a la pyme.
     */
    public function solicitar()
    {
        if (! autenticado() || ! es_rol('pyme')) {
            return redirect()->to(site_url('planes'))->with('error', 'Inicia sesion con tu cuenta de pyme para solicitar un plan.');
        }
        $planId = (int) $this->request->getPost('plan_id');
        $plan   = (new PlanModel())->find($planId);
        if (! $plan || (int) $plan['activo'] !== 1) {
            return redirect()->to(site_url('planes'))->with('error', 'El plan seleccionado no es valido.');
        }
        $pyme = (new PymeModel())->porUsuario((int) usuario_id());
        if (! $pyme) {
            return redirect()->to(site_url('planes'))->with('error', 'No encontramos tu pyme.');
        }
        if ((int) ($pyme['plan_id'] ?? 0) === $planId) {
            return redirect()->to(site_url('planes'))->with('error', 'Ese ya es tu plan actual.');
        }

        $sc          = new SolicitudCambioModel();
        $pendienteId = (new EstadoModel())->id('solicitud_cambio', 'pendiente');

        // Evita duplicar una solicitud pendiente de la misma pyme.
        if ($sc->where('pyme_id', (int) $pyme['id'])->where('entidad', 'pyme')->where('estado_id', $pendienteId)->first()) {
            return redirect()->to(site_url('planes'))->with('error', 'Ya tienes una solicitud pendiente. Espera la revision de BioTour.');
        }

        $sc->insert([
            'pyme_id'          => (int) $pyme['id'],
            'estado_id'        => $pendienteId,
            'entidad'          => 'pyme',
            'entidad_id'       => (int) $pyme['id'],
            'datos_anteriores' => json_encode(['plan_id' => (int) ($pyme['plan_id'] ?? 0)]),
            'datos_nuevos'     => json_encode(['plan_id' => $planId]),
            'solicitado_por'   => (int) usuario_id(),
            'solicitado_en'    => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('planes'))->with('exito', 'Enviamos tu solicitud para pasar al plan ' . $plan['nombre'] . '. BioTour la revisara y te avisara.');
    }

    /**
     * Inicia la compra de un plan de pago con Mercado Pago. Crea (o reutiliza) una
     * venta pendiente y envia a la pyme a la pasarela (hoy, checkout simulado).
     */
    public function pagar(int $planId)
    {
        [$pyme, $plan, $error] = $this->validarCompra($planId);
        if ($error !== null) {
            return redirect()->to(site_url('planes'))->with('error', $error);
        }

        $db   = db_connect();
        $tbl  = $db->table('venta_plan');
        $gw   = service('pagoPlanGateway');

        // Reutiliza una venta pendiente del mismo plan; si no, crea una nueva.
        $venta = $tbl->where('pyme_id', (int) $pyme['id'])
            ->where('plan_id', $planId)
            ->where('estado', 'pendiente')
            ->get()->getRowArray();

        if ($venta) {
            $referencia = $venta['referencia'];
        } else {
            $referencia = 'MP-' . strtoupper(bin2hex(random_bytes(5)));
            $tbl->insert([
                'pyme_id'    => (int) $pyme['id'],
                'plan_id'    => $planId,
                'monto'      => (int) $plan['precio_mensual'],
                'estado'     => 'pendiente',
                'medio_pago' => $gw->medioPago(),
                'referencia' => $referencia,
                'periodo'    => date('Y-m'),
                'creado_en'  => date('Y-m-d H:i:s'),
            ]);
        }

        $pref = $gw->crearPreferencia([
            'referencia'  => $referencia,
            'monto'       => (int) $plan['precio_mensual'],
            'titulo'      => 'Plan ' . $plan['nombre'] . ' · BioTour',
            // Al volver de la pasarela externa se verifica y activa el plan.
            'urlRetorno'  => site_url('planes/retorno/' . rawurlencode($referencia)),
            'urlCancelar' => site_url('planes'),
        ]);

        return redirect()->to($pref['url']);
    }

    /**
     * Retorno desde la pasarela externa (Mercado Pago). Verifica el pago y, si
     * esta aprobado, activa el plan. En el modo simulado no se usa (el fake vuelve
     * directo a su checkout).
     */
    public function retornoPago(string $referencia)
    {
        $venta = $this->ventaPendiente($referencia);
        if ($venta === null) {
            // Si ya fue activada (p. ej. por el webhook), avisa sin error.
            return redirect()->to(site_url('planes'))->with('exito', 'Tu pago se registró. Si ya estaba activo, no hicimos nada.');
        }

        $estado = service('pagoPlanGateway')->verificarPago($referencia);
        if ($estado === 'pagado') {
            $plan = $this->activarVenta($venta);

            return redirect()->to(site_url('planes'))
                ->with('exito', '¡Pago confirmado! Ya tienes activo el plan ' . ($plan['nombre'] ?? '') . '.');
        }
        if ($estado === 'pendiente') {
            return redirect()->to(site_url('planes'))->with('exito', 'Tu pago está en proceso. Activaremos el plan apenas se confirme.');
        }

        return redirect()->to(site_url('planes'))->with('error', 'El pago no se completó. Puedes intentarlo nuevamente.');
    }

    /**
     * Webhook de notificaciones de Mercado Pago (sin CSRF). MP avisa aqui cuando
     * cambia el estado de un pago; si quedo aprobado, activa el plan.
     */
    public function webhook()
    {
        $gw = service('pagoPlanGateway');

        // Id del pago segun el formato de notificacion de MP.
        $pagoId = (string) ($this->request->getGet('data.id')
            ?? $this->request->getGet('id')
            ?? ($this->request->getJSON(true)['data']['id'] ?? ''));

        if ($pagoId !== '' && method_exists($gw, 'pagoPorId')) {
            $info = $gw->pagoPorId($pagoId);
            if (($info['estado'] ?? '') === 'pagado' && ($info['referencia'] ?? '') !== '') {
                $venta = db_connect()->table('venta_plan')
                    ->where('referencia', $info['referencia'])
                    ->where('estado', 'pendiente')
                    ->get()->getRowArray();
                if ($venta) {
                    $this->activarVenta($venta);
                }
            }
        }

        // MP solo espera un 200 para dar por entregada la notificacion.
        return $this->response->setStatusCode(200)->setBody('ok');
    }

    /** Pantalla de pago (checkout simulado de Mercado Pago). */
    public function checkout(string $referencia)
    {
        $venta = $this->ventaPendiente($referencia);
        if ($venta === null) {
            return redirect()->to(site_url('planes'))->with('error', 'No encontramos un pago pendiente. Vuelve a elegir tu plan.');
        }
        $plan = (new PlanModel())->find((int) $venta['plan_id']);
        $gw   = service('pagoPlanGateway');

        return $this->render('portal/planes_checkout', [
            'titulo'      => 'Pagar plan · BioTour',
            'descripcion' => 'Confirma el pago de tu plan BioTour.',
            'venta'       => $venta,
            'plan'        => $plan,
            'gateway'     => $gw->nombre(),
            'simulado'    => $gw->esSimulado(),
        ]);
    }

    /** Confirma el pago (en el fake lo gatilla el boton del checkout simulado). */
    public function confirmarPago(string $referencia)
    {
        $venta = $this->ventaPendiente($referencia);
        if ($venta === null) {
            return redirect()->to(site_url('planes'))->with('error', 'No encontramos un pago pendiente.');
        }

        $gw = service('pagoPlanGateway');
        if ($gw->verificarPago($referencia) !== 'pagado') {
            return redirect()->to(site_url('planes/checkout/' . rawurlencode($referencia)))
                ->with('error', 'El pago no se pudo confirmar. Intenta nuevamente.');
        }

        $plan = $this->activarVenta($venta);

        return redirect()->to(site_url('planes'))
            ->with('exito', '¡Pago confirmado! Ya tienes activo el plan ' . ($plan['nombre'] ?? '') . '.');
    }

    /** Marca la venta como pagada y activa el plan de la pyme. Devuelve el plan. */
    private function activarVenta(array $venta): array
    {
        db_connect()->table('venta_plan')->where('id', (int) $venta['id'])->update(['estado' => 'pagado']);
        // El pago activa el plan de inmediato (reemplaza la aprobacion manual).
        (new PymeModel())->update((int) $venta['pyme_id'], ['plan_id' => (int) $venta['plan_id']]);

        return (new PlanModel())->find((int) $venta['plan_id']) ?? [];
    }

    /** Cancela una compra pendiente. */
    public function cancelarPago(string $referencia)
    {
        $venta = $this->ventaPendiente($referencia);
        if ($venta !== null) {
            db_connect()->table('venta_plan')->where('id', (int) $venta['id'])->update(['estado' => 'anulado']);
        }

        return redirect()->to(site_url('planes'))->with('error', 'Cancelaste el pago. Puedes retomarlo cuando quieras.');
    }

    // ------------------------------------------------------------------
    // Ayudas privadas
    // ------------------------------------------------------------------

    /** Valida que la pyme en sesion pueda comprar el plan de pago indicado. */
    private function validarCompra(int $planId): array
    {
        if (! autenticado() || ! es_rol('pyme')) {
            return [null, null, 'Inicia sesion con tu cuenta de pyme para contratar un plan.'];
        }
        $plan = (new PlanModel())->find($planId);
        if (! $plan || (int) $plan['activo'] !== 1) {
            return [null, null, 'El plan seleccionado no es valido.'];
        }
        if (! empty($plan['a_medida'])) {
            return [null, null, 'Ese plan se coordina por WhatsApp.'];
        }
        if ((int) $plan['precio_mensual'] <= 0) {
            return [null, null, 'Ese plan no requiere pago.'];
        }
        $pyme = (new PymeModel())->porUsuario((int) usuario_id());
        if (! $pyme) {
            return [null, null, 'No encontramos tu pyme.'];
        }
        if ((int) ($pyme['plan_id'] ?? 0) === $planId) {
            return [null, null, 'Ese ya es tu plan actual.'];
        }

        return [$pyme, $plan, null];
    }

    /** Venta pendiente por referencia, verificando que pertenezca a la pyme en sesion. */
    private function ventaPendiente(string $referencia): ?array
    {
        if (! autenticado() || ! es_rol('pyme')) {
            return null;
        }
        $pyme = (new PymeModel())->porUsuario((int) usuario_id());
        if (! $pyme) {
            return null;
        }

        return db_connect()->table('venta_plan')
            ->where('referencia', $referencia)
            ->where('pyme_id', (int) $pyme['id'])
            ->where('estado', 'pendiente')
            ->get()->getRowArray();
    }
}
