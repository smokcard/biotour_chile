<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EstadoModel;
use App\Models\OfertaModel;
use App\Models\PlanModel;
use App\Models\PymeModel;
use App\Models\SolicitudCambioModel;
use App\Models\SolicitudPymeModel;

/**
 * Solicitudes de cambio: cuando una pyme edita datos descriptivos, llegan aqui
 * como pendientes. La administradora ve antes/despues, aprueba o rechaza con
 * comentario; la version anterior se conserva.
 */
class Cambios extends BaseController
{
    public function index()
    {
        $model = new SolicitudCambioModel();
        $items = $model->listado($this->request->getGet('estado') ?: null);
        $planes = array_column((new PlanModel())->findAll(), 'nombre', 'id');
        foreach ($items as &$it) {
            $it['nuevos'] = json_decode($it['datos_nuevos'] ?? '{}', true) ?: [];
            $it['anteriores'] = json_decode($it['datos_anteriores'] ?? '{}', true) ?: [];
            // Resumen legible cuando la solicitud es un cambio de plan.
            if ($it['entidad'] === 'pyme' && isset($it['nuevos']['plan_id'])) {
                $it['cambio_plan'] = [
                    'de' => $planes[$it['anteriores']['plan_id'] ?? 0] ?? 'Sin plan',
                    'a'  => $planes[$it['nuevos']['plan_id'] ?? 0] ?? 'Sin plan',
                ];
            }
        }
        unset($it);

        return view('admin/cambios/index', [
            'titulo' => 'Solicitudes', 'encabezado' => 'Solicitudes', 'seccion' => 'cambios',
            'items'  => $items,
            // Altas de nuevas pymes pendientes (formulario publico "Suma tu negocio").
            'nuevasPymes' => (new SolicitudPymeModel())->pendientes(),
        ]);
    }

    /** Rechaza una solicitud de alta de nueva pyme (no crea cuenta). */
    public function rechazarPyme(int $id)
    {
        $model = new SolicitudPymeModel();
        $sol = $model->find($id);
        if (! $sol || $sol['estado'] !== 'pendiente') {
            return redirect()->back()->with('error', 'La solicitud ya fue procesada.');
        }
        // El motivo del rechazo es obligatorio (se le informa al solicitante).
        $comentario = trim((string) $this->request->getPost('comentario'));
        if (mb_strlen($comentario) < 5) {
            return redirect()->back()->withInput()->with('error', 'Escribe el motivo del rechazo (al menos 5 caracteres).');
        }
        $model->update($id, [
            'estado'       => 'rechazada',
            'revisado_por' => usuario_id(),
            'revisado_en'  => date('Y-m-d H:i:s'),
            'comentario'   => $comentario,
        ]);

        return redirect()->to(site_url('admin/cambios'))->with('exito', 'Solicitud de pyme rechazada.');
    }

    public function aprobar(int $id)
    {
        $model = new SolicitudCambioModel();
        $estadoModel = new EstadoModel();
        $sol = $model->find($id);
        if (! $sol || ! $this->esPendiente($sol)) {
            return redirect()->back()->with('error', 'La solicitud ya fue procesada.');
        }
        $nuevos = json_decode($sol['datos_nuevos'] ?? '{}', true) ?: [];

        // Aplica los cambios a la entidad (oferta o pyme)
        if ($sol['entidad'] === 'oferta') {
            (new OfertaModel())->update($sol['entidad_id'], $nuevos);
        } elseif ($sol['entidad'] === 'pyme') {
            (new PymeModel())->update($sol['entidad_id'], $nuevos);
        }

        $model->update($id, [
            'estado_id'   => $estadoModel->id('solicitud_cambio', 'aprobada'),
            'revisado_por'=> usuario_id(), 'revisado_en' => date('Y-m-d H:i:s'),
            'comentario'  => $this->request->getPost('comentario'),
        ]);

        return redirect()->to(site_url('admin/cambios'))->with('exito', 'Solicitud aprobada y aplicada.');
    }

    public function rechazar(int $id)
    {
        $model = new SolicitudCambioModel();
        $estadoModel = new EstadoModel();
        $sol = $model->find($id);
        if (! $sol || ! $this->esPendiente($sol)) {
            return redirect()->back()->with('error', 'La solicitud ya fue procesada.');
        }
        $model->update($id, [
            'estado_id'   => $estadoModel->id('solicitud_cambio', 'rechazada'),
            'revisado_por'=> usuario_id(), 'revisado_en' => date('Y-m-d H:i:s'),
            'comentario'  => $this->request->getPost('comentario') ?: 'Sin comentario',
        ]);

        return redirect()->to(site_url('admin/cambios'))->with('exito', 'Solicitud rechazada.');
    }

    private function esPendiente(array $sol): bool
    {
        $e = (new EstadoModel())->find($sol['estado_id']);

        return ($e['codigo'] ?? '') === 'pendiente';
    }
}
