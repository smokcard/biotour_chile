<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BannerModel;
use App\Models\OfertaModel;
use CodeIgniter\Files\File;

class Banners extends BaseController
{
    public function index()
    {
        return view('admin/banners/index', [
            'titulo' => 'Banners · BioTour Gestión', 'encabezado' => 'Banners / carrusel', 'seccion' => 'banners',
            'banners' => (new BannerModel())->orderBy('orden')->findAll(),
        ]);
    }

    public function nuevo()
    {
        return view('admin/banners/form', [
            'titulo' => 'Nuevo banner', 'encabezado' => 'Nuevo banner', 'seccion' => 'banners',
            'banner' => null, 'ofertas' => $this->ofertasElegibles(), 'maxActivos' => config('Biotour')->bannerMaxActivos,
            'activos' => (new BannerModel())->contarActivos(),
        ]);
    }

    public function editar(int $id)
    {
        $banner = (new BannerModel())->find($id);
        if (! $banner) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/banners/form', [
            'titulo' => 'Editar banner', 'encabezado' => 'Editar banner', 'seccion' => 'banners',
            'banner' => $banner, 'ofertas' => $this->ofertasElegibles(), 'maxActivos' => config('Biotour')->bannerMaxActivos,
            'activos' => (new BannerModel())->contarActivos($id),
        ]);
    }

    public function crear()
    {
        if (! $this->validate([
            'titulo' => 'required|min_length[3]',
            // La imagen es obligatoria al crear (evita banners con placeholder roto).
            'imagen' => 'uploaded[imagen]|is_image[imagen]|mime_in[imagen,image/jpeg,image/png,image/webp]|max_size[imagen,5120]',
        ], [
            'titulo' => ['required' => 'El título es obligatorio.', 'min_length' => 'El título debe tener al menos 3 caracteres.'],
            'imagen' => [
                'uploaded' => 'Debes subir una imagen para el banner.',
                'is_image'      => 'El archivo debe ser una imagen.',
                'mime_in'       => 'La imagen debe ser JPG, PNG o WebP.',
                'max_size'      => 'La imagen no puede superar 5 MB.',
            ],
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        if ($this->fechasIncoherentes()) {
            return redirect()->back()->withInput()->with('error', 'La fecha de termino no puede ser anterior a la de inicio.');
        }
        // Tope del slider: no superar el maximo de banners activos.
        $max = config('Biotour')->bannerMaxActivos;
        if ($this->request->getPost('activo') && (new BannerModel())->contarActivos() >= $max) {
            return redirect()->back()->withInput()->with('error', "Ya hay {$max} banners activos (el maximo del slider). Desactiva uno antes de agregar otro.");
        }
        $ruta = $this->subirImagen();
        if (! $ruta) {
            return redirect()->back()->withInput()->with('error', 'No pudimos procesar la imagen. Intenta con un JPG, PNG o WebP de hasta 5 MB.');
        }
        $datos = [
            'titulo'        => $this->request->getPost('titulo'),
            'oferta_id'     => $this->request->getPost('oferta_id') ?: null,
            'imagen_ruta'   => $ruta,
            'orden'         => (int) $this->request->getPost('orden'),
            'activo'        => $this->request->getPost('activo') ? 1 : 0,
            'vigente_desde' => $this->request->getPost('vigente_desde') ?: null,
            'vigente_hasta' => $this->request->getPost('vigente_hasta') ?: null,
        ];
        (new BannerModel())->insert($datos);

        return redirect()->to(site_url('admin/banners'))->with('exito', 'Banner creado.');
    }

    public function actualizar(int $id)
    {
        $model = new BannerModel();
        if (! $model->find($id)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if (! $this->validate([
            'titulo' => 'required|min_length[3]',
            // Al editar la imagen es opcional (se conserva la actual si no suben otra).
            'imagen' => 'permit_empty|is_image[imagen]|mime_in[imagen,image/jpeg,image/png,image/webp]|max_size[imagen,5120]',
        ], [
            'titulo' => ['required' => 'El título es obligatorio.', 'min_length' => 'El título debe tener al menos 3 caracteres.'],
            'imagen' => [
                'is_image' => 'El archivo debe ser una imagen.',
                'mime_in'  => 'La imagen debe ser JPG, PNG o WebP.',
                'max_size' => 'La imagen no puede superar 5 MB.',
            ],
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        if ($this->fechasIncoherentes()) {
            return redirect()->back()->withInput()->with('error', 'La fecha de termino no puede ser anterior a la de inicio.');
        }
        // Tope del slider al activar este banner.
        $max = config('Biotour')->bannerMaxActivos;
        if ($this->request->getPost('activo') && $model->contarActivos($id) >= $max) {
            return redirect()->back()->withInput()->with('error', "Ya hay {$max} banners activos (el maximo del slider). Desactiva uno antes.");
        }
        $datos = [
            'titulo' => $this->request->getPost('titulo'),
            'orden'  => (int) $this->request->getPost('orden'),
            'activo' => $this->request->getPost('activo') ? 1 : 0,
        ];
        // Campos opcionales (solo desde el formulario de edicion)
        if ($this->request->getPost('oferta_id') !== null) {
            $datos['oferta_id'] = $this->request->getPost('oferta_id') ?: null;
        }
        foreach (['vigente_desde', 'vigente_hasta'] as $c) {
            if ($this->request->getPost($c) !== null) {
                $datos[$c] = $this->request->getPost($c) ?: null;
            }
        }
        $ruta = $this->subirImagen();
        if ($ruta) {
            $datos['imagen_ruta'] = $ruta;
        }
        $model->update($id, $datos);

        return redirect()->to(site_url('admin/banners'))->with('exito', 'Banner actualizado.');
    }

    public function eliminar(int $id)
    {
        (new BannerModel())->delete($id);

        return redirect()->to(site_url('admin/banners'))->with('exito', 'Banner eliminado.');
    }

    /** Fecha de termino no anterior a la de inicio (ambas en formato Y-m-d). */
    private function fechasIncoherentes(): bool
    {
        $desde = (string) $this->request->getPost('vigente_desde');
        $hasta = (string) $this->request->getPost('vigente_hasta');

        return $desde !== '' && $hasta !== '' && $hasta < $desde;
    }

    /** Sube una imagen de banner a public/assets/img/banners (institucional, publica). */
    private function subirImagen(): ?string
    {
        $archivo = $this->request->getFile('imagen');
        if (! $archivo || ! $archivo->isValid() || $archivo->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }
        if (! in_array($archivo->getMimeType(), ['image/jpeg', 'image/png', 'image/webp'], true)) {
            return null;
        }
        if ($archivo->getSize() > 5242880) {
            return null;
        }
        $dir = FCPATH . 'assets/img/banners';
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $nombre = bin2hex(random_bytes(8)) . '.' . $archivo->guessExtension();
        $archivo->move($dir, $nombre);

        return 'img/banners/' . $nombre;
    }

    /**
     * Ofertas que PUEDEN ir en el banner del hero: solo de pymes en el plan maximo
     * (Socio BioTour). Asi, "la foto de la pyme" en el banner es un beneficio del plan.
     */
    private function ofertasElegibles(): array
    {
        $pubId = (new \App\Models\EstadoModel())->id('oferta', 'publicada');
        $slug  = config('Biotour')->planMaximoSlug;

        return db_connect()->table('oferta o')
            ->select('o.id, o.nombre, pl.nombre AS plan')
            ->join('pyme p', 'p.id = o.pyme_id')
            ->join('plan pl', 'pl.id = p.plan_id')
            ->where('o.estado_id', $pubId)
            ->where('pl.slug', $slug)
            ->orderBy('o.nombre')
            ->get()->getResultArray();
    }
}
