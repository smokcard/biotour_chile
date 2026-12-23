<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Models\PaginaContenidoModel;

class Paginas extends BaseController
{
    public function quienesSomos()
    {
        return $this->render('portal/paginas/quienes_somos', ['titulo' => 'Quienes somos · BioTour']);
    }

    public function contacto()
    {
        return $this->render('portal/paginas/contacto', ['titulo' => 'Contacto · BioTour']);
    }

    public function enviarContacto()
    {
        $reglas = [
            'nombre'  => 'required|min_length[2]',
            'email'   => 'required|valid_email',
            'mensaje' => 'required|min_length[5]',
        ];
        $mensajes = [
            'nombre'  => ['required' => 'Escribe tu nombre.', 'min_length' => 'El nombre es demasiado corto.'],
            'email'   => ['required' => 'Escribe tu correo.', 'valid_email' => 'El correo no es válido.'],
            'mensaje' => ['required' => 'Escribe tu mensaje.', 'min_length' => 'El mensaje debe tener al menos 5 caracteres.'],
        ];
        if (! $this->validate($reglas, $mensajes)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }
        // En el piloto no se envia correo real: se registra y se ofrece WhatsApp.
        log_message('info', 'Contacto: ' . json_encode($this->request->getPost(['nombre', 'email'])));

        return redirect()->to(site_url('contacto'))->with('exito', 'Gracias por tu mensaje. Te responderemos pronto.');
    }

    public function privacidad()
    {
        return $this->render('portal/paginas/privacidad', ['titulo' => 'Politica de privacidad · BioTour']);
    }

    /** Instrucciones de eliminacion de datos (requerido por el Login de Facebook). */
    public function eliminarDatos()
    {
        return $this->render('portal/paginas/eliminar_datos', ['titulo' => 'Eliminación de datos · BioTour']);
    }

    public function terminos()
    {
        return $this->render('portal/paginas/terminos', ['titulo' => 'Terminos y condiciones · BioTour']);
    }

    /** Terminos y condiciones para viajeros (documento completo). */
    public function terminosViajeros()
    {
        return $this->render('portal/paginas/terminos_viajeros', ['titulo' => 'Términos para viajeros · BioTour']);
    }

    /** Terminos y condiciones para prestadores / emprendedores (documento completo). */
    public function terminosEmprendedores()
    {
        return $this->render('portal/paginas/terminos_emprendedores', ['titulo' => 'Términos para emprendedores · BioTour']);
    }

    public function blog()
    {
        return $this->listadoContenido('blog', 'Blog');
    }

    public function rutas()
    {
        return $this->listadoContenido('ruta', 'Rutas');
    }

    public function eventos()
    {
        return $this->listadoContenido('evento', 'Eventos');
    }

    private function listadoContenido(string $tipo, string $titulo)
    {
        $items = (new PaginaContenidoModel())->publicadasDe($tipo);

        return $this->render('portal/paginas/contenido_listado', [
            'titulo'   => $titulo . ' · BioTour',
            'cabecera' => $titulo,
            'tipo'     => $tipo,
            'items'    => $items,
        ]);
    }

    public function contenido(string $tipo, string $slug)
    {
        $pagina = (new PaginaContenidoModel())->porSlug($slug);
        if (! $pagina) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return $this->render('portal/paginas/contenido_detalle', [
            'titulo'  => $pagina['titulo'] . ' · BioTour',
            'pagina'  => $pagina,
        ]);
    }
}
