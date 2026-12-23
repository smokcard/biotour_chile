<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CuponModel;
use App\Models\OfertaModel;

class Cupones extends BaseController
{
    public function index()
    {
        return view('admin/cupones/index', [
            'titulo'     => 'Cupones · BioTour Gestión',
            'encabezado' => 'Cupones de descuento',
            'seccion'    => 'cupones',
            'cupones'    => (new CuponModel())->orderBy('activo', 'DESC')->orderBy('id', 'DESC')->findAll(),
        ]);
    }

    public function nuevo()
    {
        return view('admin/cupones/form', [
            'titulo'     => 'Nuevo cupon · BioTour Gestión',
            'encabezado' => 'Nuevo cupon',
            'seccion'    => 'cupones',
            'cupon'      => null,
            'ofertas'    => (new OfertaModel())->where('estado_id', $this->idPublicada())->findAll(),
        ]);
    }

    public function crear()
    {
        if (! $this->validar()) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $datos = $this->datosDesdePost();
        if ($this->fechasIncoherentes($datos)) {
            return redirect()->back()->withInput()->with('error', 'La fecha de término no puede ser anterior a la de inicio.');
        }
        $datos['creado_en'] = date('Y-m-d H:i:s');
        $id = (new CuponModel())->insert($datos, true);

        return redirect()->to(site_url('admin/cupones'))->with('exito', 'Cupón creado.');
    }

    public function editar(int $id)
    {
        $cupon = (new CuponModel())->find($id);
        if (! $cupon) {
            return redirect()->to(site_url('admin/cupones'))->with('error', 'Cupon no encontrado.');
        }

        return view('admin/cupones/form', [
            'titulo'     => 'Editar cupon · BioTour Gestión',
            'encabezado' => 'Editar cupon',
            'seccion'    => 'cupones',
            'cupon'      => $cupon,
            'ofertas'    => (new OfertaModel())->where('estado_id', $this->idPublicada())->findAll(),
        ]);
    }

    public function actualizar(int $id)
    {
        $model = new CuponModel();
        $cupon = $model->find($id);
        if (! $cupon) {
            return redirect()->to(site_url('admin/cupones'))->with('error', 'Cupon no encontrado.');
        }
        if (! $this->validar($id)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        $datos = $this->datosDesdePost();
        if ($this->fechasIncoherentes($datos)) {
            return redirect()->back()->withInput()->with('error', 'La fecha de término no puede ser anterior a la de inicio.');
        }
        $model->update($id, $datos);

        return redirect()->to(site_url('admin/cupones'))->with('exito', 'Cupón actualizado.');
    }

    public function alternar(int $id)
    {
        $model = new CuponModel();
        $cupon = $model->find($id);
        if ($cupon) {
            $model->update($id, ['activo' => (int) $cupon['activo'] === 1 ? 0 : 1]);
        }

        return redirect()->to(site_url('admin/cupones'))->with('exito', 'Cupón actualizado.');
    }

    /** Elimina un cupon. Si tiene usos registrados, no se borra (se desactiva). */
    public function eliminar(int $id)
    {
        $model = new CuponModel();
        if (! $model->find($id)) {
            return redirect()->to(site_url('admin/cupones'))->with('error', 'Cupon no encontrado.');
        }
        $usos = db_connect()->table('cupon_uso')->where('cupon_id', $id)->countAllResults();
        if ($usos > 0) {
            return redirect()->to(site_url('admin/cupones'))
                ->with('error', 'Ese cupon ya tiene usos registrados; no se puede borrar. Desactivalo en su lugar.');
        }
        $model->delete($id);

        return redirect()->to(site_url('admin/cupones'))->with('exito', 'Cupón eliminado.');
    }

    // ---------- helpers ----------
    private function validar(?int $id = null): bool
    {
        $unico = 'is_unique[cupon.codigo' . ($id ? ',id,' . $id : '') . ']';

        $maximo = $this->request->getPost('tipo_descuento') === 'porcentaje' ? '|less_than_equal_to[100]' : '';

        return $this->validate([
            'codigo'         => "required|alpha_dash|max_length[30]|{$unico}",
            'tipo_descuento' => 'required|in_list[porcentaje,monto]',
            'valor'          => 'required|is_natural_no_zero' . $maximo,
            'minimo_compra'  => 'permit_empty|is_natural',
            'usos_maximos'   => 'permit_empty|is_natural_no_zero',
            'oferta_id'      => 'permit_empty|is_natural_no_zero|is_not_unique[oferta.id]',
            'vigente_desde'  => 'permit_empty|valid_date[Y-m-d]',
            'vigente_hasta'  => 'permit_empty|valid_date[Y-m-d]',
        ], [
            'codigo' => [
                'required'   => 'El código es obligatorio.',
                'alpha_dash' => 'El código solo puede tener letras, números, guion y guion bajo (sin espacios ni símbolos).',
                'max_length' => 'El código no puede superar 30 caracteres.',
                'is_unique'  => 'Ya existe un cupón con ese código.',
            ],
            'tipo_descuento' => [
                'required' => 'Elige el tipo de descuento.',
                'in_list'  => 'El tipo de descuento no es válido.',
            ],
            'valor' => [
                'required'           => 'Ingresa el valor del descuento.',
                'is_natural_no_zero' => 'El valor debe ser un número mayor que cero.',
                'less_than_equal_to' => 'El porcentaje de descuento no puede superar 100.',
            ],
            'minimo_compra' => ['is_natural' => 'La compra mínima no puede ser negativa.'],
            'usos_maximos'  => ['is_natural_no_zero' => 'Los usos máximos deben ser un número mayor que cero (o déjalo vacío para ilimitado).'],
            'oferta_id'     => ['is_natural_no_zero' => 'La oferta seleccionada no es válida.', 'is_not_unique' => 'La oferta seleccionada no existe.'],
            'vigente_desde' => ['valid_date' => 'La fecha de inicio no es válida.'],
            'vigente_hasta' => ['valid_date' => 'La fecha de término no es válida.'],
        ]);
    }

    /** Fecha de termino no anterior a la de inicio (ambas en formato Y-m-d). */
    private function fechasIncoherentes(array $datos): bool
    {
        return $datos['vigente_desde'] && $datos['vigente_hasta']
            && $datos['vigente_hasta'] < $datos['vigente_desde'];
    }

    private function datosDesdePost(): array
    {
        $ofertaId = $this->request->getPost('oferta_id');

        return [
            'codigo'         => strtoupper(trim((string) $this->request->getPost('codigo'))),
            'descripcion'    => trim((string) $this->request->getPost('descripcion')) ?: null,
            'tipo_descuento' => (string) $this->request->getPost('tipo_descuento'),
            'valor'          => (int) $this->request->getPost('valor'),
            'minimo_compra'  => (int) $this->request->getPost('minimo_compra'),
            'oferta_id'      => $ofertaId !== null && $ofertaId !== '' ? (int) $ofertaId : null,
            'usos_maximos'   => $this->request->getPost('usos_maximos') !== '' ? (int) $this->request->getPost('usos_maximos') : null,
            'vigente_desde'  => $this->request->getPost('vigente_desde') ?: null,
            'vigente_hasta'  => $this->request->getPost('vigente_hasta') ?: null,
            'activo'         => $this->request->getPost('activo') ? 1 : 0,
        ];
    }

    private function idPublicada(): int
    {
        $row = db_connect()->table('estado')->where('entidad', 'oferta')->where('codigo', 'publicada')->get()->getRowArray();

        return (int) ($row['id'] ?? 0);
    }
}
