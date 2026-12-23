<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        $this->helpers = ['url', 'form', 'text', 'sesion', 'formato', 'carrito'];

        // Idioma elegido por el usuario (guardado en sesion). Afecta lang().
        $locale = (string) (session('locale') ?? '');
        if ($locale !== '' && config('Biotour')->idiomaValido($locale)) {
            $request->setLocale($locale);
            service('language')->setLocale($locale);
        }
    }

    /**
     * Atajo para renderizar una vista. Devuelve el HTML (la vista decide su layout
     * con $this->extend). Centraliza datos comunes si hiciera falta.
     */
    protected function render(string $vista, array $datos = []): string
    {
        return view($vista, $datos);
    }
}
