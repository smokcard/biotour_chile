<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ParametroModel;

class Parametros extends BaseController
{
    public function index()
    {
        return view('admin/parametros/index', [
            'titulo' => 'Parámetros · BioTour Gestión', 'encabezado' => 'Parámetros', 'seccion' => 'parametros',
            'parametros' => (new ParametroModel())->todos(),
        ]);
    }

    public function guardar()
    {
        $r = $this->request;

        // --- Validacion en el servidor (no confiar en los limites del navegador) ---
        $errores = [];

        // Enteros con rango coherente.
        $enteros = [
            'plazo_pago_horas'       => [1, 168, 'El plazo de pago debe estar entre 1 y 168 horas.'],
            'cooldown_pyme_horas'    => [0, 720, 'El cooldown de la pyme debe estar entre 0 y 720 horas.'],
            'plazo_validacion_horas' => [1, 720, 'El plazo de validación debe estar entre 1 y 720 horas.'],
            'trial_dias'             => [0, 365, 'La prueba gratis debe estar entre 0 y 365 días.'],
        ];
        foreach ($enteros as $clave => [$min, $max, $msg]) {
            $v = $r->getPost($clave);
            if ($v !== null && $v !== '') {
                if (! is_numeric($v) || (float) $v != (int) $v || (int) $v < $min || (int) $v > $max) {
                    $errores[] = $msg;
                }
            }
        }

        // Comision: numero (admite decimales) entre 0 y 100.
        $comision = $r->getPost('porcentaje_comision');
        if ($comision !== null && $comision !== '') {
            if (! is_numeric($comision) || (float) $comision < 0 || (float) $comision > 100) {
                $errores[] = 'La comision debe estar entre 0 y 100.';
            }
        }

        // Enlaces de redes sociales: solo http/https (bloquea javascript:, data:, etc.).
        foreach (['red_instagram', 'red_tiktok', 'red_facebook', 'red_youtube', 'red_x'] as $clave) {
            $v = trim((string) $r->getPost($clave));
            if ($v !== '' && ! preg_match('#^https?://#i', $v)) {
                $errores[] = 'Los enlaces de redes sociales deben empezar con http:// o https://.';
                break;
            }
        }

        // Correo de contacto valido.
        $email = trim((string) $r->getPost('contacto_email'));
        if ($email !== '' && ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo de contacto no es válido.';
        }

        if ($errores !== []) {
            return redirect()->back()->withInput()->with('error', implode(' ', array_unique($errores)));
        }

        // --- Guardado (solo si todo es valido) ---
        $model = new ParametroModel();
        foreach (['plazo_pago_horas', 'cooldown_pyme_horas', 'plazo_validacion_horas', 'porcentaje_comision',
                  'validacion_horario', 'trial_dias',
                  'aviso_texto', 'aviso_enlace_texto', 'aviso_enlace_url',
                  'contacto_whatsapp', 'contacto_email',
                  'red_instagram', 'red_tiktok', 'red_facebook', 'red_youtube', 'red_x'] as $clave) {
            $valor = $r->getPost($clave);
            if ($valor !== null) {
                $model->guardar($clave, trim((string) $valor));
            }
        }
        // Aviso activo: checkbox (si no viene, queda apagado).
        $model->guardar('aviso_activo', $r->getPost('aviso_activo') ? '1' : '0');

        return redirect()->to(site_url('admin/parametros'))->with('exito', 'Parámetros guardados.');
    }
}
