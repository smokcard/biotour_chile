<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoriaModel;
use App\Models\ComunaModel;
use App\Models\EtiquetaModel;
use App\Models\ParametroModel;

class Catalogos extends BaseController
{
    public function index()
    {
        return view('admin/catalogos/index', [
            'titulo' => 'Catálogos · BioTour Gestión', 'encabezado' => 'Catálogos', 'seccion' => 'catalogos',
            'comunas'    => (new ComunaModel())->todas(),
            'categorias' => (new CategoriaModel())->arbol(),
            'etiquetas'  => (new EtiquetaModel())->todas(),
            'ocultarComunas' => (new ParametroModel())->obtener('comunas_ocultar_deshabilitadas', '0') === '1',
            'ocultarEjemplos' => (new ParametroModel())->obtener('ocultar_ejemplos', '0') === '1',
        ]);
    }

    /** Habilita/deshabilita una comuna (piloto). */
    public function alternarComuna(int $id)
    {
        $model = new ComunaModel();
        $comuna = $model->find($id);
        $nuevo = empty($comuna['habilitada']) ? 1 : 0;
        $model->update($id, ['habilitada' => $nuevo]);

        return redirect()->to(site_url('admin/catalogos'))->with('exito', 'Comuna ' . ($nuevo ? 'habilitada' : 'deshabilitada') . '.');
    }

    public function editarComuna(int $id)
    {
        $comuna = (new ComunaModel())->find($id);
        if (! $comuna) {
            return redirect()->to(site_url('admin/catalogos'))->with('error', 'Comuna no encontrada.');
        }

        return view('admin/catalogos/comuna_form', [
            'titulo' => 'Editar comuna · BioTour Gestión', 'encabezado' => 'Editar comuna: ' . $comuna['nombre'],
            'seccion' => 'catalogos', 'comuna' => $comuna,
        ]);
    }

    public function actualizarComuna(int $id)
    {
        $model = new ComunaModel();
        $comuna = $model->find($id);
        if (! $comuna) {
            return redirect()->to(site_url('admin/catalogos'))->with('error', 'Comuna no encontrada.');
        }
        if (! $this->validate(
            ['nombre' => 'required|min_length[2]', 'imagen' => 'permit_empty|is_image[imagen]|max_size[imagen,4096]'],
            [
                'nombre' => ['required' => 'El nombre es obligatorio.', 'min_length' => 'El nombre es muy corto.'],
                'imagen' => ['is_image' => 'El archivo debe ser una imagen.', 'max_size' => 'La imagen no puede superar 4 MB.'],
            ]
        )) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $datos = [
            'nombre'     => trim((string) $this->request->getPost('nombre')),
            'habilitada' => $this->request->getPost('habilitada') ? 1 : 0,
        ];
        $img = subir_imagen($this->request->getFile('imagen'), 'comunas', 4194304);
        if ($img !== null) {
            $datos['imagen_ruta'] = $img;
        }
        $model->update($id, $datos);

        return redirect()->to(site_url('admin/catalogos'))->with('exito', 'Comuna actualizada.');
    }

    public function crearComuna()
    {
        $nombre = trim((string) $this->request->getPost('nombre'));
        $slug   = slugify($nombre);
        if ($nombre === '' || $slug === '') {
            return redirect()->back()->with('error', 'El nombre de la comuna es obligatorio.');
        }
        $model = new ComunaModel();
        if ($model->where('slug', $slug)->first()) {
            return redirect()->back()->with('error', 'Ya existe una comuna con ese nombre.');
        }
        $model->insert([
            'nombre' => $nombre, 'slug' => $slug,
            'habilitada' => $this->request->getPost('habilitada') ? 1 : 0,
        ]);

        return redirect()->to(site_url('admin/catalogos'))->with('exito', 'Comuna creada.');
    }

    public function crearCategoria()
    {
        $nombre = trim((string) $this->request->getPost('nombre'));
        $slug   = slugify($nombre);
        if ($nombre === '' || $slug === '') {
            return redirect()->back()->with('error', 'El nombre de la categoria es obligatorio.');
        }
        $model = new CategoriaModel();
        if ($model->where('slug', $slug)->first()) {
            return redirect()->back()->with('error', 'Ya existe una categoria con ese nombre.');
        }
        $padre = $this->request->getPost('padre_id');
        $model->insert([
            'nombre'   => $nombre,
            'slug'     => $slug,
            'icono'    => trim((string) $this->request->getPost('icono')) ?: 'compass',
            'padre_id' => $padre ? (int) $padre : null,
            'orden'    => (int) $this->request->getPost('orden'),
        ]);

        return redirect()->to(site_url('admin/catalogos'))->with('exito', 'Categoría creada.');
    }

    public function crearEtiqueta()
    {
        $nombre = trim((string) $this->request->getPost('nombre'));
        if ($nombre === '') {
            return redirect()->back()->with('error', 'El nombre de la etiqueta es obligatorio.');
        }
        $model = new EtiquetaModel();
        if ($model->where('nombre', $nombre)->first()) {
            return redirect()->back()->with('error', 'Ya existe esa etiqueta.');
        }
        $model->insert(['nombre' => $nombre]);

        return redirect()->to(site_url('admin/catalogos'))->with('exito', 'Etiqueta creada.');
    }

    /** Elimina una etiqueta y la desvincula de las ofertas (no borra ofertas). */
    public function eliminarEtiqueta(int $id)
    {
        $model = new EtiquetaModel();
        if (! $model->find($id)) {
            return redirect()->to(site_url('admin/catalogos'))->with('error', 'Etiqueta no encontrada.');
        }
        db_connect()->table('oferta_etiqueta')->where('etiqueta_id', $id)->delete();
        $model->delete($id);

        return redirect()->to(site_url('admin/catalogos'))->with('exito', 'Etiqueta eliminada.');
    }

    /** Guarda si las comunas deshabilitadas se ocultan del sitio (en vez de "Proximamente"). */
    public function guardarVisibilidad()
    {
        (new ParametroModel())->guardar('comunas_ocultar_deshabilitadas', $this->request->getPost('ocultar') ? '1' : '0');

        return redirect()->to(site_url('admin/catalogos'))->with('exito', 'Preferencia de comunas guardada.');
    }

    /** Pre-produccion: muestra u oculta en el portal las ofertas de ejemplo. */
    public function guardarDemo()
    {
        (new ParametroModel())->guardar('ocultar_ejemplos', $this->request->getPost('ocultar_ejemplos') ? '1' : '0');

        return redirect()->to(site_url('admin/catalogos'))->with('exito', 'Preferencia de contenido de ejemplo guardada.');
    }
}
