<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PlanModel;

class Planes extends BaseController
{
    public function index()
    {
        return view('admin/planes/index', [
            'titulo'     => 'Planes · BioTour Gestión',
            'encabezado' => 'Planes de beneficios',
            'seccion'    => 'planes',
            'planes'     => (new PlanModel())->activosConBeneficios(),
            'todos'      => (new PlanModel())->orderBy('orden', 'ASC')->findAll(),
        ]);
    }

    public function editar(int $id)
    {
        $model = new PlanModel();
        $plan = $model->find($id);
        if (! $plan) {
            return redirect()->to(site_url('admin/planes'))->with('error', 'Plan no encontrado.');
        }

        return view('admin/planes/form', [
            'titulo'     => 'Editar plan · BioTour Gestión',
            'encabezado' => 'Editar plan: ' . $plan['nombre'],
            'seccion'    => 'planes',
            'plan'       => $plan,
            'pool'       => $model->poolBeneficios(),
            'marcados'   => $model->beneficiosDe($id),
        ]);
    }

    public function actualizar(int $id)
    {
        $model = new PlanModel();
        if (! $model->find($id)) {
            return redirect()->to(site_url('admin/planes'))->with('error', 'Plan no encontrado.');
        }
        if (! $this->validate(
            ['nombre' => 'required|min_length[2]|max_length[80]', 'precio_mensual' => 'permit_empty|is_natural'],
            [
                'nombre'         => ['required' => 'El nombre es obligatorio.', 'min_length' => 'El nombre es muy corto.', 'max_length' => 'El nombre es demasiado largo.'],
                'precio_mensual' => ['is_natural' => 'El precio debe ser un numero valido.'],
            ]
        )) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $model->update($id, [
            'nombre'         => trim((string) $this->request->getPost('nombre')),
            'descripcion'    => trim((string) $this->request->getPost('descripcion')) ?: null,
            'precio_mensual' => (int) $this->request->getPost('precio_mensual'),
            'orden'          => (int) $this->request->getPost('orden'),
            'destacado'      => $this->request->getPost('destacado') ? 1 : 0,
            'activo'         => $this->request->getPost('activo') ? 1 : 0,
        ]);

        // Beneficios: los marcados del catalogo + los nuevos (uno por linea), en orden.
        $marcados = (array) ($this->request->getPost('beneficios') ?? []);
        $nuevos   = preg_split('/\r\n|\r|\n/', (string) $this->request->getPost('beneficios_nuevos')) ?: [];
        $model->guardarBeneficios($id, array_merge($marcados, $nuevos));

        return redirect()->to(site_url('admin/planes'))->with('exito', 'Plan actualizado.');
    }

    public function alternar(int $id)
    {
        $model = new PlanModel();
        $plan = $model->find($id);
        if ($plan) {
            $model->update($id, ['activo' => (int) $plan['activo'] === 1 ? 0 : 1]);
        }

        return redirect()->to(site_url('admin/planes'))->with('exito', 'Plan actualizado.');
    }
}
