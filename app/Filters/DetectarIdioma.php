<?php

declare(strict_types=1);

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Detecta el idioma del visitante en su PRIMERA visita (si aun no eligio uno)
 * a partir del encabezado Accept-Language del navegador, y lo guarda en sesion.
 * Si el usuario cambia el idioma a mano (controlador Idioma), eso manda y este
 * filtro ya no vuelve a tocarlo. Solo aplica al portal (no API ni admin).
 */
class DetectarIdioma implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        if ($session->get('locale')) {
            return; // ya hay idioma elegido o detectado
        }

        $ruta = ltrim($request->getUri()->getPath(), '/');
        if (str_starts_with($ruta, 'api') || str_starts_with($ruta, 'admin')) {
            return; // el portal es el unico con selector de idioma
        }

        $soportados = array_keys(config('Biotour')->idiomas);
        $defecto    = config('App')->defaultLocale;
        $accept     = (string) ($request->getServer('HTTP_ACCEPT_LANGUAGE') ?? '');

        $session->set('locale', $this->mejorIdioma($accept, $soportados, $defecto));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // nada
    }

    /**
     * Elige el idioma soportado con mayor prioridad del Accept-Language.
     *
     * @param list<string> $soportados
     */
    private function mejorIdioma(string $accept, array $soportados, string $defecto): string
    {
        if (trim($accept) === '') {
            return $defecto;
        }

        $candidatos = [];
        foreach (explode(',', $accept) as $parte) {
            $parte = trim($parte);
            if ($parte === '') {
                continue;
            }
            $q   = 1.0;
            $cod = $parte;
            if (str_contains($parte, ';')) {
                [$cod, $resto] = array_pad(explode(';', $parte, 2), 2, '');
                if (preg_match('/q=([0-9.]+)/', $resto, $m)) {
                    $q = (float) $m[1];
                }
            }
            // Nos quedamos con el subtag principal: "es-CL" -> "es", "zh-Hans" -> "zh".
            $base = strtolower(trim(explode('-', trim($cod))[0]));
            if ($base !== '' && (! isset($candidatos[$base]) || $candidatos[$base] < $q)) {
                $candidatos[$base] = $q;
            }
        }

        arsort($candidatos);
        foreach (array_keys($candidatos) as $base) {
            if (in_array($base, $soportados, true)) {
                return $base;
            }
        }

        return $defecto;
    }
}
