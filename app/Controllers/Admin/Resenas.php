<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\EstadoModel;
use App\Models\ParametroModel;
use App\Models\PymeModel;
use App\Models\ResenaModel;

class Resenas extends BaseController
{
    public function index()
    {
        return view('admin/resenas/index', [
            'titulo'      => 'Reseñas · BioTour Gestión',
            'encabezado'  => 'Moderación de reseñas',
            'seccion'     => 'resenas',
            'items'       => (new ResenaModel())->paraModerar($this->request->getGet('estado') ?: null),
            'umbral'      => config('Biotour')->resenaUmbralEvidencia,
            'automatico'  => ajuste('resenas_automatico', '0') === '1',
            'filtro'      => $this->request->getGet('estado') ?: '',
        ]);
    }

    /** Ficha de detalle de una reseña (comentario completo + evidencias). */
    public function ver(int $id)
    {
        $resena = (new ResenaModel())->detalle($id);
        if (! $resena) {
            return redirect()->to(site_url('admin/resenas'))->with('error', 'Resena no encontrada.');
        }

        return view('admin/resenas/ver', [
            'titulo'     => 'Detalle de reseña · BioTour Gestión',
            'encabezado' => 'Detalle de reseña',
            'seccion'    => 'resenas',
            'r'          => $resena,
            'evidencias' => (new ResenaModel())->evidencias($id),
            'automatico' => ajuste('resenas_automatico', '0') === '1',
        ]);
    }

    /** Cambia el modo de moderacion (manual <-> automatico). */
    public function modo()
    {
        $nuevo = $this->request->getPost('automatico') ? '1' : '0';
        (new ParametroModel())->guardar('resenas_automatico', $nuevo);

        if ($nuevo === '1') {
            // Al activar el modo automatico, se publican las que estaban pendientes.
            $publicadas = $this->publicarPendientes();
            $msg = $publicadas > 0
                ? 'Moderacion automatica activada. Se publicaron ' . $publicadas . ' resena(s) que estaban pendientes. Las nuevas se publicaran solas; puedes ocultar cualquiera.'
                : 'Moderacion automatica activada. Las nuevas resenas se publicaran solas; puedes ocultar cualquiera.';

            return redirect()->to(site_url('admin/resenas'))->with('exito', $msg);
        }

        return redirect()->to(site_url('admin/resenas'))->with('exito', 'Moderacion manual activada. Cada resena quedara pendiente hasta que la apruebes.');
    }

    public function moderar(int $id)
    {
        $accion = (string) $this->request->getPost('accion'); // publicar | rechazar
        $codigo = $accion === 'publicar' ? 'publicada' : 'rechazada';
        $pymeModel = new PymeModel();
        $pymeId = $pymeModel->idPorResena($id);
        $this->cambiarEstado($id, $codigo);

        if ($accion === 'publicar') {
            if ($aviso = $this->avisoSuspension($id)) {
                return redirect()->to(site_url('admin/resenas'))->with('error', $aviso);
            }
        } elseif ($pymeId !== null && $pymeModel->levantarSuspensionSiCorresponde($pymeId)) {
            return redirect()->to(site_url('admin/resenas'))
                ->with('exito', 'Resena rechazada. Se levanto la suspension automatica de la pyme porque su calificacion ya no esta bajo el limite.');
        }

        return redirect()->to(site_url('admin/resenas'))->with('exito', 'Resena ' . $codigo . '.');
    }

    /** Oculta una reseña publicada (deja de verse en la ficha, sin eliminarla). */
    public function ocultar(int $id)
    {
        $pymeModel = new PymeModel();
        $pymeId = $pymeModel->idPorResena($id);
        $this->cambiarEstado($id, 'oculta');

        $msg = 'Resena ocultada. Ya no aparece en la ficha publica.';
        if ($pymeId !== null && $pymeModel->levantarSuspensionSiCorresponde($pymeId)) {
            $msg .= ' Ademas se levanto la suspension automatica de la pyme porque su calificacion ya no esta bajo el limite.';
        }

        return redirect()->back()->with('exito', $msg);
    }

    /** Vuelve a mostrar una reseña oculta. */
    public function mostrar(int $id)
    {
        $this->cambiarEstado($id, 'publicada');

        if ($aviso = $this->avisoSuspension($id)) {
            return redirect()->back()->with('error', $aviso);
        }

        return redirect()->back()->with('exito', 'Resena visible nuevamente en la ficha publica.');
    }

    // ---------------------------------------------------------------------

    private function cambiarEstado(int $id, string $codigo): void
    {
        (new ResenaModel())->update($id, [
            'estado_id'    => (new EstadoModel())->id('resena', $codigo),
            'revisada_por' => usuario_id(),
            'revisada_en'  => date('Y-m-d H:i:s'),
        ]);
    }

    /** Publica todas las pendientes (usado al activar modo automatico). */
    private function publicarPendientes(): int
    {
        $model = new ResenaModel();
        $pendientes = $model->paraModerar('pendiente');
        $pubId = (new EstadoModel())->id('resena', 'publicada');
        foreach ($pendientes as $p) {
            $model->update((int) $p['id'], [
                'estado_id'    => $pubId,
                'revisada_por' => usuario_id(),
                'revisada_en'  => date('Y-m-d H:i:s'),
            ]);
            $this->avisoSuspension((int) $p['id']); // aplica la suspension si corresponde
        }

        return count($pendientes);
    }

    /** Evalua la permanencia de la pyme tras publicar; devuelve el aviso si quedo suspendida. */
    private function avisoSuspension(int $resenaId): ?string
    {
        $pymeModel = new PymeModel();
        $pymeId    = $pymeModel->idPorResena($resenaId);
        if ($pymeId !== null && $pymeModel->evaluarPermanencia($pymeId)) {
            $pyme = $pymeModel->find($pymeId);

            return 'Resena publicada. ⚠️ La pyme «' . esc($pyme['nombre_fantasia'] ?? '') . '» quedó suspendida automáticamente por calificación bajo 3,0 con 5 o más evaluaciones.';
        }

        return null;
    }
}
