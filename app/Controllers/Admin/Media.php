<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Imagenes\ProcesadorImagen;
use App\Models\MediaModel;
use App\Models\OfertaModel;

/**
 * Multimedia: SOLO BioTour sube fotos/videos. Genera variantes WebP y miniatura
 * difuminada; almacenamiento fuera de la ruta publica (writable/media).
 */
class Media extends BaseController
{
    public function index(int $ofertaId)
    {
        $oferta = (new OfertaModel())->find($ofertaId);
        if (! $oferta) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/media/index', [
            'titulo' => 'Multimedia · ' . $oferta['nombre'], 'encabezado' => 'Multimedia: ' . $oferta['nombre'],
            'seccion' => 'ofertas', 'oferta' => $oferta,
            'media'   => (new MediaModel())->deOferta($ofertaId),
        ]);
    }

    public function subir(int $ofertaId)
    {
        $archivo = $this->request->getFile('foto');
        if (! $archivo || ! $archivo->isValid()) {
            return redirect()->back()->with('error', 'Selecciona una imagen valida.');
        }
        $cfg = config('Biotour');
        $proc = new ProcesadorImagen(WRITEPATH . 'media', $cfg->maxBytesFoto);
        $res = $proc->procesar($archivo, 'ofertas');
        if (! $res['ok']) {
            return redirect()->back()->with('error', $res['error'] ?? 'No se pudo procesar la imagen.');
        }

        $model = new MediaModel();
        $orden = count($model->deOferta($ofertaId));
        $model->insert([
            'oferta_id'       => $ofertaId,
            'subido_por'      => usuario_id(),
            'tipo'            => 'foto',
            'ruta'            => $res['ruta'],
            'ruta_webp'       => $res['ruta_webp'],
            'ruta_thumb_blur' => $res['ruta_thumb_blur'],
            'orden'           => $orden,
        ]);

        return redirect()->to(site_url('admin/ofertas/' . $ofertaId . '/media'))->with('exito', 'Imagen subida y procesada (WebP + miniatura difuminada).');
    }

    public function eliminar(int $mediaId)
    {
        $model = new MediaModel();
        $m = $model->find($mediaId);
        if ($m) {
            // Borra archivos fisicos
            foreach (['ruta', 'ruta_webp', 'ruta_thumb_blur'] as $k) {
                if (! empty($m[$k]) && is_file(WRITEPATH . 'media/' . $m[$k])) {
                    @unlink(WRITEPATH . 'media/' . $m[$k]);
                }
            }
            $model->delete($mediaId);
        }

        return redirect()->back()->with('exito', 'Imagen eliminada.');
    }

    public function reordenar(int $ofertaId)
    {
        $ids = $this->request->getPost('orden'); // array de ids
        if (is_array($ids)) {
            (new MediaModel())->reordenar(array_map('intval', $ids));
        }

        return $this->response->setJSON(['ok' => true]);
    }
}
