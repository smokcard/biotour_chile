<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;

class Media extends BaseController
{
    public function servir(string $subcarpeta, string $archivo)
    {
        $subcarpeta = basename($subcarpeta);
        $archivo    = basename($archivo);
        $cfg        = config('Biotour');

        $base = WRITEPATH . 'media' . DIRECTORY_SEPARATOR . $subcarpeta . DIRECTORY_SEPARATOR;
        $soloReg = $cfg->imagenesSoloRegistrados && ! autenticado();

        if ($soloReg) {
            $archivo = preg_replace('/(\.\w+)$/', '_blur$1', $archivo);
            if (! str_contains($archivo, '_blur')) {
                $archivo .= '_blur';
            }
        }

        $ruta = $base . $archivo;
  
        if ($soloReg && ! is_file($ruta)) {
            $alt = $base . preg_replace('/\.\w+$/', '.webp', $archivo);
            if (is_file($alt)) {
                $ruta = $alt;
            }
        }
        if (! is_file($ruta)) {
            return $this->placeholder($soloReg);
        }

        $mime = mime_content_type($ruta) ?: 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Cache-Control', 'private, max-age=600')
            ->setBody((string) file_get_contents($ruta));
    }

    /** Placeholder SVG cuando aun no hay foto real cargada por BioTour. */
    private function placeholder(bool $bloqueada)
    {
        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 300">'
            . '<rect width="400" height="300" fill="#2f4a2b"/>'
            . '<text x="200" y="155" fill="#d4e2a3" font-family="sans-serif" font-size="18" text-anchor="middle">'
            . ($bloqueada ? 'Foto solo para registrados' : 'Sin foto cargada') . '</text></svg>';

        return $this->response->setHeader('Content-Type', 'image/svg+xml')->setBody($svg);
    }
}
