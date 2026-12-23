<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\SanitizadorHtml;
use App\Models\EstadoModel;
use App\Models\PaginaContenidoModel;

/**
 * Gestion de contenido editorial (blog / rutas / eventos) con el editor propio
 * de BioTour. Permite crear, editar, publicar/despublicar y eliminar, con foto
 * de portada e imagenes dentro del cuerpo. El cuerpo se guarda como HTML
 * saneado (ver SanitizadorHtml).
 */
class Contenido extends BaseController
{
    private const TIPOS = ['blog', 'ruta', 'evento'];

    public function index()
    {
        return view('admin/contenido/index', [
            'titulo'     => 'Contenido · BioTour Gestión',
            'encabezado' => 'Contenido (blog / rutas / eventos)',
            'seccion'    => 'contenido',
            'items'      => (new PaginaContenidoModel())
                ->select('pagina_contenido.*, e.codigo AS estado_cod')
                ->join('estado e', 'e.id = pagina_contenido.estado_id', 'left')
                ->orderBy('pagina_contenido.creado_en', 'DESC')->findAll(),
        ]);
    }

    public function nuevo()
    {
        return view('admin/contenido/form', [
            'titulo'     => 'Nueva publicacion · BioTour Gestión',
            'encabezado' => 'Nueva publicacion',
            'seccion'    => 'contenido',
            'pieza'      => null,
        ]);
    }

    public function crear()
    {
        $datos = $this->validarEntrada();
        if ($datos === null) {
            return redirect()->back()->withInput()->with('error', 'Completa al menos el titulo y el tipo.');
        }

        $modelo = new PaginaContenidoModel();
        $datos['slug']      = $this->slugUnico($datos['titulo']);
        $datos['creado_en'] = date('Y-m-d H:i:s');
        if ($ruta = subir_imagen($this->request->getFile('portada'), 'contenido')) {
            $datos['imagen_ruta'] = $ruta;
        }
        $modelo->insert($datos);

        return redirect()->to(site_url('admin/contenido'))->with('exito', 'Publicacion creada.');
    }

    public function editar(int $id)
    {
        $pieza = (new PaginaContenidoModel())->find($id);
        if (! $pieza) {
            return redirect()->to(site_url('admin/contenido'))->with('error', 'No encontramos esa publicacion.');
        }

        return view('admin/contenido/form', [
            'titulo'     => 'Editar publicacion · BioTour Gestión',
            'encabezado' => 'Editar publicacion',
            'seccion'    => 'contenido',
            'pieza'      => $pieza,
        ]);
    }

    public function actualizar(int $id)
    {
        $modelo = new PaginaContenidoModel();
        $pieza  = $modelo->find($id);
        if (! $pieza) {
            return redirect()->to(site_url('admin/contenido'))->with('error', 'No encontramos esa publicacion.');
        }
        $datos = $this->validarEntrada((int) $pieza['estado_id']);
        if ($datos === null) {
            return redirect()->back()->withInput()->with('error', 'Completa al menos el titulo y el tipo.');
        }
        if ($ruta = subir_imagen($this->request->getFile('portada'), 'contenido')) {
            $datos['imagen_ruta'] = $ruta;
        }
        $modelo->update($id, $datos);

        return redirect()->to(site_url('admin/contenido'))->with('exito', 'Publicacion actualizada.');
    }

    public function eliminar(int $id)
    {
        (new PaginaContenidoModel())->delete($id);

        return redirect()->to(site_url('admin/contenido'))->with('exito', 'Publicacion eliminada.');
    }

    /** Subida de imagenes del editor (AJAX). Devuelve {ok, url}. */
    public function subirImagen()
    {
        $ruta = subir_imagen($this->request->getFile('imagen'), 'contenido');
        if (! $ruta) {
            return $this->response->setStatusCode(422)->setJSON(['ok' => false, 'error' => 'Imagen no valida (JPG, PNG o WEBP, max 3 MB).', 'csrf' => csrf_hash()]);
        }

        // Devolvemos el token regenerado para que el guardado del formulario siga valido.
        return $this->response->setJSON(['ok' => true, 'url' => base_url('assets/' . $ruta), 'csrf' => csrf_hash()]);
    }

    /**
     * Valida y arma los datos del formulario. Devuelve null si falta lo esencial.
     *
     * @return array<string,mixed>|null
     */
    private function validarEntrada(?int $estadoActual = null): ?array
    {
        $titulo = trim((string) $this->request->getPost('titulo'));
        $tipo   = (string) $this->request->getPost('tipo');
        if ($titulo === '' || mb_strlen($titulo) < 3 || ! in_array($tipo, self::TIPOS, true)) {
            return null;
        }

        $publicar = (bool) $this->request->getPost('publicar');
        $estadoId = (new EstadoModel())->id('pagina_contenido', $publicar ? 'publicada' : 'borrador');

        return [
            'tipo'         => $tipo,
            'titulo'       => $titulo,
            'resumen'      => mb_substr(trim((string) $this->request->getPost('resumen')), 0, 300),
            'cuerpo'       => (new SanitizadorHtml())->limpiar((string) $this->request->getPost('cuerpo')),
            'estado_id'    => $estadoId,
            'publicado_en' => $publicar ? date('Y-m-d H:i:s') : null,
        ];
    }

    /** Genera un slug sin acentos y unico en la tabla. */
    private function slugUnico(string $titulo): string
    {
        $base = url_title(strtolower($titulo), '-', true) ?: 'contenido';
        $slug = $base;
        $modelo = new PaginaContenidoModel();
        $i = 2;
        while ($modelo->where('slug', $slug)->first()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
