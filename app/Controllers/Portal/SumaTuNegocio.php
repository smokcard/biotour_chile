<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Models\CategoriaModel;
use App\Models\ComunaModel;
use App\Models\SolicitudPymeModel;

/**
 * "Suma tu negocio": formulario publico para que un emprendimiento pida unirse.
 * No crea la cuenta; registra una solicitud que la administradora revisa en
 * "Solicitudes" y, si aprueba, usa para crear la pyme.
 */
class SumaTuNegocio extends BaseController
{
    public function index()
    {
        return $this->render('portal/suma_tu_negocio', [
            'titulo'      => 'Suma tu negocio · BioTour',
            'descripcion' => 'Publica tu emprendimiento turistico del Biobío en BioTour. Cuentanos de tu negocio y te contactamos para activar tu cuenta.',
            'comunas'     => (new ComunaModel())->todas(),
            'categorias'  => (new CategoriaModel())->orderBy('orden', 'ASC')->findAll(),
        ]);
    }

    public function enviar()
    {
        $reglas = [
            'nombre_fantasia'    => 'required|min_length[2]|max_length[150]',
            'email'              => 'required|valid_email|max_length[150]',
            'telefono'           => 'required|max_length[30]|regex_match[/^[0-9+().\s-]{7,20}$/]',
            'comuna_id'          => 'required|is_natural_no_zero|is_not_unique[comuna.id]',
            'categoria_id'       => 'required|is_natural_no_zero|is_not_unique[categoria.id]',
            'direccion'          => 'required|max_length[200]',
            'descripcion'        => 'required|min_length[10]',
            'razon_social'       => 'permit_empty|max_length[150]',
            'persona_tipo'       => 'permit_empty|in_list[natural,juridica]',
            'representante_legal' => 'permit_empty|max_length[150]',
            'rut_representante'  => 'permit_empty|max_length[20]',
            'tipo_contribuyente' => 'required|in_list[empresa,no_formalizado]',
            'giro'               => 'permit_empty|max_length[150]',
            'comprobante'        => 'permit_empty|max_size[comprobante,4096]|ext_in[comprobante,pdf,jpg,jpeg,png]',
            'acepta_calidad'     => 'required',
        ];
        $mensajes = [
            'nombre_fantasia' => ['required' => 'El nombre de tu negocio es obligatorio.', 'min_length' => 'El nombre es muy corto.', 'max_length' => 'El nombre es demasiado largo.'],
            'email'           => ['required' => 'El correo es obligatorio.', 'valid_email' => 'El correo no es válido.'],
            'telefono'        => ['required' => 'El teléfono es obligatorio.', 'regex_match' => 'El teléfono solo puede tener números y los signos + ( ) - (7 a 20 dígitos).'],
            'comuna_id'       => ['required' => 'Elige la comuna.', 'is_natural_no_zero' => 'Elige la comuna.', 'is_not_unique' => 'La comuna seleccionada no es válida.'],
            'categoria_id'    => ['required' => 'Elige la categoría.', 'is_natural_no_zero' => 'Elige la categoría.', 'is_not_unique' => 'La categoría seleccionada no es válida.'],
            'direccion'       => ['required' => 'La dirección es obligatoria.'],
            'descripcion'     => ['required' => 'La descripción es obligatoria.', 'min_length' => 'La descripción debe tener al menos 10 caracteres.'],
            'tipo_contribuyente' => ['required' => 'Indica tu situación tributaria.', 'in_list' => 'Situación tributaria no válida.'],
            'comprobante'     => ['max_size' => 'El comprobante no puede superar 4 MB.', 'ext_in' => 'El comprobante debe ser PDF, JPG o PNG.'],
            'acepta_calidad'  => ['required' => 'Debes aceptar los estándares de calidad y permanencia de BioTour.'],
        ];
        if (! $this->validate($reglas, $mensajes)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $tipo      = (string) $this->request->getPost('tipo_contribuyente');
        $formaliza = $tipo !== 'no_formalizado';
        $rut       = trim((string) $this->request->getPost('rut'));

        // Si declara estar formalizado, el RUT es obligatorio y debe ser valido.
        if ($formaliza) {
            if ($rut === '' || ! rut_valido($rut)) {
                return redirect()->back()->withInput()->with('error', 'Ingresa un RUT valido (con digito verificador) para tu inicio de actividades.');
            }
            $rut = rut_formatear($rut);
        } else {
            $rut = '';
        }

        // Persona natural o juridica; el representante legal solo aplica a juridica.
        $personaTipo = $formaliza ? ($this->request->getPost('persona_tipo') === 'natural' ? 'natural' : 'juridica') : null;
        $repLegal    = ($personaTipo === 'juridica') ? (trim((string) $this->request->getPost('representante_legal')) ?: null) : null;
        $rutRep      = ($personaTipo === 'juridica') ? trim((string) $this->request->getPost('rut_representante')) : '';
        if ($rutRep !== '' && ! rut_valido($rutRep)) {
            return redirect()->back()->withInput()->with('error', 'El RUT del representante legal no es valido.');
        }
        $rutRep = $rutRep !== '' ? rut_formatear($rutRep) : null;

        $email = strtolower(trim((string) $this->request->getPost('email')));
        // Evita solicitudes duplicadas: mismo correo o RUT con una solicitud aun pendiente.
        $sm  = new SolicitudPymeModel();
        $dup = $sm->where('estado', 'pendiente')->groupStart()->where('email', $email);
        if ($rut) {
            $dup->orWhere('rut', $rut);
        }
        if ($dup->groupEnd()->countAllResults() > 0) {
            return redirect()->back()->withInput()
                ->with('error', 'Ya tenemos una solicitud pendiente con ese correo o RUT. Te contactaremos pronto.');
        }

        // Limpia etiquetas HTML de los campos de texto libre (evita guardar "<b>QA</b>").
        $req = $this->request;
        $limpio = static fn (string $campo): string => trim(strip_tags((string) $req->getPost($campo)));

        $sm->insert([
            'nombre_fantasia'    => $limpio('nombre_fantasia'),
            'razon_social'       => $limpio('razon_social') ?: null,
            'rut'                => $rut ?: null,
            'tipo_contribuyente' => $tipo,
            'inicio_actividades' => $formaliza ? 1 : 0,
            'giro'               => $formaliza ? ($limpio('giro') ?: null) : null,
            'comprobante_ruta'   => $formaliza ? $this->guardarComprobante() : null,
            'persona_tipo'       => $personaTipo,
            'representante_legal' => $repLegal ? strip_tags($repLegal) : $repLegal,
            'rut_representante'  => $rutRep,
            'categoria_id'       => (int) $this->request->getPost('categoria_id') ?: null,
            'direccion'          => $limpio('direccion') ?: null,
            'email'              => $email,
            'telefono'           => trim((string) $this->request->getPost('telefono')),
            'comuna_id'          => (int) $this->request->getPost('comuna_id'),
            'descripcion'        => $limpio('descripcion'),
            'estado'             => 'pendiente',
            'creado_en'          => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('suma-tu-negocio'))
            ->with('exito', '¡Gracias! Recibimos tu solicitud. BioTour revisará tus datos y te contactará para activar tu cuenta.');
    }

    /**
     * Guarda el comprobante de inicio de actividades fuera de public/ (dato
     * tributario sensible). Devuelve la ruta relativa o null.
     */
    private function guardarComprobante(): ?string
    {
        $archivo = $this->request->getFile('comprobante');
        if (! $archivo || ! $archivo->isValid() || $archivo->hasMoved()) {
            return null;
        }
        $dir = WRITEPATH . 'comprobantes';
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $nombre = $archivo->getRandomName();
        $archivo->move($dir, $nombre);

        return 'comprobantes/' . $nombre;
    }
}
