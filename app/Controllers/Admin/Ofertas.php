<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoriaModel;
use App\Models\ComunaModel;
use App\Models\EstadoModel;
use App\Models\EtiquetaModel;
use App\Models\OfertaModel;
use App\Models\PymeModel;

class Ofertas extends BaseController
{
    public function index()
    {
        $db = db_connect();
        $ofertas = $db->table('oferta o')
            ->select('o.id, o.nombre, o.slug, o.precio_base, o.unidad_precio, c.nombre AS comuna, cat.nombre AS categoria, e.codigo AS estado, p.nombre_fantasia AS pyme')
            ->join('comuna c', 'c.id = o.comuna_id')
            ->join('categoria cat', 'cat.id = o.categoria_id')
            ->join('estado e', 'e.id = o.estado_id')
            ->join('pyme p', 'p.id = o.pyme_id')
            ->orderBy('o.creado_en', 'DESC')->get()->getResultArray();

        return view('admin/ofertas/index', [
            'titulo' => 'Ofertas · BioTour Gestión', 'encabezado' => 'Ofertas', 'seccion' => 'ofertas',
            'ofertas' => $ofertas,
        ]);
    }

    public function nueva()
    {
        return $this->form(null);
    }

    public function editar(int $id)
    {
        $oferta = (new OfertaModel())->find($id);
        if (! $oferta) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->form($oferta);
    }

    private function form(?array $oferta)
    {
        return view('admin/ofertas/form', [
            'titulo'     => $oferta ? 'Editar oferta' : 'Nueva oferta',
            'encabezado' => $oferta ? 'Editar oferta' : 'Nueva oferta',
            'seccion'    => 'ofertas',
            'oferta'     => $oferta,
            'pymes'      => (new PymeModel())->listado(),
            'categorias' => (new CategoriaModel())->todas(),
            'comunas'    => (new ComunaModel())->habilitadas(),
            'estados'    => (new EstadoModel())->deEntidad('oferta'),
            'etiquetas'  => (new EtiquetaModel())->orderBy('nombre')->findAll(),
            'etiquetasOferta' => $oferta ? array_map('intval', array_column(
                db_connect()->table('oferta_etiqueta')->select('etiqueta_id')->where('oferta_id', (int) $oferta['id'])->get()->getResultArray(),
                'etiqueta_id'
            )) : [],
        ]);
    }

    /** Guarda los servicios (etiquetas) marcados para la oferta (reemplaza los anteriores). */
    private function guardarEtiquetas(int $ofertaId): void
    {
        $sel = array_values(array_unique(array_map('intval', (array) ($this->request->getPost('etiquetas') ?? []))));
        $sel = array_filter($sel, static fn ($id) => $id > 0);
        $db  = db_connect();
        $db->table('oferta_etiqueta')->where('oferta_id', $ofertaId)->delete();
        if ($sel !== []) {
            $db->table('oferta_etiqueta')->insertBatch(array_map(
                static fn ($eid) => ['oferta_id' => $ofertaId, 'etiqueta_id' => $eid],
                $sel
            ));
        }
    }

    public function crear()
    {
        $datos = $this->datosValidados();
        if ($datos === null) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $datos['creado_en'] = date('Y-m-d H:i:s');
        $datos['es_ejemplo'] = 0;
        $id = (new OfertaModel())->insert($datos, true);
        $this->guardarEtiquetas((int) $id);

        return redirect()->to(site_url('admin/ofertas/' . $id . '/editar'))->with('exito', 'Oferta creada. Ahora puedes subir fotos.');
    }

    public function actualizar(int $id)
    {
        $datos = $this->datosValidados($id);
        if ($datos === null) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        (new OfertaModel())->update($id, $datos);
        $this->guardarEtiquetas($id);

        return redirect()->to(site_url('admin/ofertas'))->with('exito', 'Oferta actualizada.');
    }

    public function cambiarEstado(int $id)
    {
        $model = new OfertaModel();
        $estadoModel = new EstadoModel();
        $codigo = (string) $this->request->getPost('estado');
        if (! in_array($codigo, ['borrador', 'publicada', 'inactiva'], true)) {
            return redirect()->back()->with('error', 'Estado inválido.');
        }
        $model->update($id, ['estado_id' => $estadoModel->id('oferta', $codigo)]);

        return redirect()->to(site_url('admin/ofertas'))->with('exito', 'Oferta ' . $codigo . '.');
    }

    private function datosValidados(?int $id = null): ?array
    {
        $reglas = [
            'nombre'        => 'required|min_length[3]|max_length[150]',
            'pyme_id'       => 'required|is_natural_no_zero',
            'categoria_id'  => 'required|is_natural_no_zero',
            'comuna_id'     => 'required|is_natural_no_zero',
            'descripcion'   => 'required|min_length[10]',
            'capacidad'     => 'required|is_natural_no_zero',
            'precio_base'   => 'required|is_natural_no_zero',
            'unidad_precio' => 'required',
        ];
        $mensajes = [
            'nombre'        => ['required' => 'El nombre es obligatorio.', 'min_length' => 'El nombre es muy corto.', 'max_length' => 'El nombre es demasiado largo.'],
            'pyme_id'       => ['required' => 'Elige la pyme.', 'is_natural_no_zero' => 'Elige la pyme.'],
            'categoria_id'  => ['required' => 'Elige la categoria.', 'is_natural_no_zero' => 'Elige la categoria.'],
            'comuna_id'     => ['required' => 'Elige la comuna.', 'is_natural_no_zero' => 'Elige la comuna.'],
            'descripcion'   => ['required' => 'La descripcion es obligatoria.', 'min_length' => 'La descripcion debe tener al menos 10 caracteres.'],
            'capacidad'     => ['required' => 'Ingresa la capacidad.', 'is_natural_no_zero' => 'La capacidad debe ser un numero mayor que cero.'],
            'precio_base'   => ['required' => 'Ingresa el precio.', 'is_natural_no_zero' => 'El precio debe ser un numero mayor que cero.'],
            'unidad_precio' => ['required' => 'Elige la unidad del precio.'],
        ];
        if (! $this->validate($reglas, $mensajes)) {
            return null;
        }
        $estadoModel = new EstadoModel();
        $nombre = (string) $this->request->getPost('nombre');
        $slug = url_title(strtolower($nombre), '-', true);
        if ($id) {
            $slug = url_title(strtolower($nombre), '-', true) . '-' . $id;
        }

        return [
            'pyme_id'          => (int) $this->request->getPost('pyme_id'),
            'categoria_id'     => (int) $this->request->getPost('categoria_id'),
            'comuna_id'        => (int) $this->request->getPost('comuna_id'),
            'estado_id'        => $estadoModel->id('oferta', $this->request->getPost('estado') ?: 'borrador'),
            'slug'             => $slug,
            'nombre'           => $nombre,
            'descripcion'      => (string) $this->request->getPost('descripcion'),
            'capacidad'        => (int) $this->request->getPost('capacidad'),
            'precio_base'      => (int) $this->request->getPost('precio_base'),
            'unidad_precio'    => (string) $this->request->getPost('unidad_precio'),
            'latitud'          => $this->request->getPost('latitud') ?: null,
            'longitud'         => $this->request->getPost('longitud') ?: null,
            'direccion_exacta' => $this->request->getPost('direccion_exacta') ?: null,
            'disponible'       => $this->request->getPost('disponible') ? 1 : 0,
        ];
    }
}
