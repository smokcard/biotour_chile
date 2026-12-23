<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\MensajeriaModel;

/**
 * Panel de administracion: consulta de la mensajeria viajero <-> pyme (solo
 * lectura). El admin puede revisar las conversaciones, no participar en ellas.
 */
class Mensajes extends BaseController
{
    public function index()
    {
        return view('admin/mensajes/index', [
            'titulo'     => 'Mensajes · BioTour Gestión',
            'encabezado' => 'Mensajes',
            'seccion'    => 'mensajes',
            'items'      => (new MensajeriaModel())->adminBandeja(),
        ]);
    }

    public function ver(int $id)
    {
        $modelo = new MensajeriaModel();
        $conv   = $modelo->adminConversacion($id);
        if (! $conv) {
            return redirect()->to(site_url('admin/mensajes'))->with('error', 'Conversación no encontrada.');
        }

        return view('admin/mensajes/ver', [
            'titulo'     => 'Conversación · BioTour Gestión',
            'encabezado' => 'Conversación',
            'seccion'    => 'mensajes',
            'conv'       => $conv,
            'hilo'       => $modelo->hilo($id),
        ]);
    }
}
