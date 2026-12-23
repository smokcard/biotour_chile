<?php

declare(strict_types=1);

namespace App\Libraries\Imagenes;

use CodeIgniter\Files\File;
use Config\Services;

/**
 * Procesa imagenes subidas (solo BioTour sube): valida tipo real, genera una
 * variante WebP optimizada y una miniatura DIFUMINADA pequena (no blur CSS sobre
 * la imagen real). Las imagenes se guardan FUERA de public/ (writable/media/) y
 * se sirven por un controlador que verifica sesion (seccion 4.3 del encargo).
 */
class ProcesadorImagen
{
    private array $mimesPermitidos = ['image/jpeg', 'image/png', 'image/webp'];

    public function __construct(
        private string $directorioBase = WRITEPATH . 'media',
        private int $maxBytes = 5242880 // 5 MB
    ) {
    }

    /**
     * @return array{ok:bool,error?:string,ruta?:string,ruta_webp?:string,ruta_thumb_blur?:string}
     */
    public function procesar(File $archivo, string $subcarpeta = 'ofertas'): array
    {
        if (! $archivo->isValid()) {
            return ['ok' => false, 'error' => 'Archivo invalido.'];
        }
        if ($archivo->getSize() > $this->maxBytes) {
            return ['ok' => false, 'error' => 'La imagen supera el maximo de ' . round($this->maxBytes / 1048576) . ' MB.'];
        }
        $mime = $archivo->getMimeType(); // tipo REAL (no la extension)
        if (! in_array($mime, $this->mimesPermitidos, true)) {
            return ['ok' => false, 'error' => 'Formato no permitido (' . esc($mime) . ').'];
        }

        $dir = rtrim($this->directorioBase, '/\\') . DIRECTORY_SEPARATOR . $subcarpeta;
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $nombre   = bin2hex(random_bytes(10)); // renombrar al guardar
        $ext      = $this->extensionDe($mime);
        $original = $dir . DIRECTORY_SEPARATOR . $nombre . '.' . $ext;
        $webp     = $dir . DIRECTORY_SEPARATOR . $nombre . '.webp';
        // La miniatura difuminada se guarda con la MISMA extension del original,
        // porque el controlador que sirve la foto a visitantes no registrados
        // busca "<nombre>_blur.<ext>". Asi el difuminado funciona de forma
        // automatica para cualquier imagen que suba BioTour.
        $thumb    = $dir . DIRECTORY_SEPARATOR . $nombre . '_blur.' . $ext;

        $archivo->move($dir, $nombre . '.' . $this->extensionDe($mime));

        try {
            // Marca de agua de BioTour sobre la foto original (se graba en el
            // archivo, asi la proteccion viaja con la imagen).
            self::marcaDeAgua($original);

            // Variante WebP optimizada (max 1600px de ancho), ya con marca de agua.
            Services::image()
                ->withFile($original)
                ->resize(1600, 1600, true, 'width')
                ->convert(IMAGETYPE_WEBP)
                ->save($webp, 82);

            // Miniatura difuminada (variante pequena, no blur CSS sobre la real)
            $this->generarThumbBlur($original, $thumb);
        } catch (\Throwable $e) {
            log_message('error', 'ProcesadorImagen: ' . $e->getMessage());
            // Si falla la conversion, al menos queda el original
            $webp  = $original;
            $thumb = $original;
        }

        return [
            'ok'              => true,
            'ruta'            => $this->rel($original, $subcarpeta, $nombre),
            'ruta_webp'       => $this->rel($webp, $subcarpeta, $nombre),
            'ruta_thumb_blur' => $this->rel($thumb, $subcarpeta, $nombre),
        ];
    }

    /**
     * Genera una miniatura pequena FUERTEMENTE difuminada con GD, en el mismo
     * formato (jpg/png/webp) que indique la extension de $destino.
     *
     * El difuminado se logra combinando dos efectos: reducir la imagen a muy
     * pocos pixeles (al reescalarla a tamano de tarjeta pierde todo el detalle)
     * y aplicar varias pasadas de desenfoque gaussiano.
     */
    private function generarThumbBlur(string $origen, string $destino): void
    {
        if (! function_exists('imagecreatefromstring')) {
            copy($origen, $destino);

            return;
        }
        $datos = @file_get_contents($origen);
        $img   = $datos ? @imagecreatefromstring($datos) : false;
        if (! $img) {
            copy($origen, $destino);

            return;
        }
        $wo = imagesx($img);
        $ho = imagesy($img);
        $w  = 32; // muy pequena -> al ampliarse en la tarjeta queda muy difuminada
        $h  = max(1, (int) round($ho * ($w / $wo)));
        $mini = imagecreatetruecolor($w, $h);
        imagecopyresampled($mini, $img, 0, 0, 0, 0, $w, $h, $wo, $ho);
        for ($i = 0; $i < 22; $i++) {
            imagefilter($mini, IMG_FILTER_GAUSSIAN_BLUR);
        }
        imagefilter($mini, IMG_FILTER_SMOOTH, 12);

        $ext = strtolower(pathinfo($destino, PATHINFO_EXTENSION));
        switch ($ext) {
            case 'png':
                imagepng($mini, $destino, 7);
                break;
            case 'webp':
                if (function_exists('imagewebp')) {
                    imagewebp($mini, $destino, 70);
                } else {
                    imagejpeg($mini, preg_replace('/\.webp$/', '.jpg', $destino), 70);
                }
                break;
            default:
                imagejpeg($mini, $destino, 70);
        }
        imagedestroy($mini);
        imagedestroy($img);
    }

    private function extensionDe(string $mime): string
    {
        return match ($mime) {
            'image/png'  => 'png',
            'image/webp' => 'webp',
            default      => 'jpg',
        };
    }

    /**
     * Graba la marca de agua de BioTour (logo blanco semitransparente, centrado)
     * sobre la imagen indicada, en su mismo formato (jpg/png/webp).
     *
     * @param string $rutaImagen Ruta absoluta de la imagen a marcar.
     * @param float  $opacidad   0..1 (0.20 por defecto: visible pero sutil).
     * @param float  $anchoRel   Ancho del logo relativo al de la foto (0.42).
     */
    public static function marcaDeAgua(string $rutaImagen, float $opacidad = 0.20, float $anchoRel = 0.42): bool
    {
        $logoPath = FCPATH . 'assets/img/logo-biotour-blanco.png';
        if (! is_file($rutaImagen) || ! is_file($logoPath) || ! function_exists('imagecreatefrompng')) {
            return false;
        }

        $ext = strtolower(pathinfo($rutaImagen, PATHINFO_EXTENSION));
        $src = match ($ext) {
            'png'  => @imagecreatefrompng($rutaImagen),
            'webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($rutaImagen) : false,
            default => @imagecreatefromjpeg($rutaImagen),
        };
        if (! $src) {
            return false;
        }
        $logo = @imagecreatefrompng($logoPath);
        if (! $logo) {
            imagedestroy($src);

            return false;
        }

        $iw = imagesx($src);
        $ih = imagesy($src);
        $lw0 = imagesx($logo);
        $lh0 = imagesy($logo);
        $lw = max(1, (int) round($iw * $anchoRel));
        $lh = max(1, (int) round($lh0 * ($lw / $lw0)));

        // Dos capas para que la marca se lea sobre fondos claros Y oscuros:
        // una sombra oscura detras y el logo blanco encima.
        $sombra = self::capaLogo($logo, $lw0, $lh0, $lw, $lh, 0, 0, 0, min(1.0, $opacidad * 0.7));
        $blanco = self::capaLogo($logo, $lw0, $lh0, $lw, $lh, 255, 255, 255, $opacidad);

        imagealphablending($src, true);
        $px = (int) round(($iw - $lw) / 2);
        $py = (int) round(($ih - $lh) / 2);
        $off = max(1, (int) round($lw * 0.006));
        imagecopy($src, $sombra, $px + $off, $py + $off, 0, 0, $lw, $lh);
        imagecopy($src, $blanco, $px, $py, 0, 0, $lw, $lh);
        imagedestroy($sombra);
        imagedestroy($blanco);

        switch ($ext) {
            case 'png':
                imagesavealpha($src, true);
                imagepng($src, $rutaImagen, 7);
                break;
            case 'webp':
                if (function_exists('imagewebp')) {
                    imagewebp($src, $rutaImagen, 85);
                } else {
                    imagejpeg($src, $rutaImagen, 85);
                }
                break;
            default:
                imagejpeg($src, $rutaImagen, 85);
        }

        imagedestroy($src);
        imagedestroy($logo);

        return true;
    }

    /**
     * Devuelve una capa (imagen GD con alfa) del logo escalada a $lw x $lh,
     * tintada al color (r,g,b) y con la opacidad dada (0..1), conservando la
     * forma del logo original.
     */
    private static function capaLogo($logo, int $lw0, int $lh0, int $lw, int $lh, int $r, int $g, int $b, float $op)
    {
        $capa = imagecreatetruecolor($lw, $lh);
        imagealphablending($capa, false);
        imagesavealpha($capa, true);
        imagefill($capa, 0, 0, imagecolorallocatealpha($capa, 0, 0, 0, 127));
        imagecopyresampled($capa, $logo, 0, 0, 0, 0, $lw, $lh, $lw0, $lh0);

        for ($y = 0; $y < $lh; $y++) {
            for ($x = 0; $x < $lw; $x++) {
                $c = imagecolorat($capa, $x, $y);
                $a = ($c >> 24) & 0x7F;
                $na = (int) round(127 - (127 - $a) * $op);
                if ($na > 127) {
                    $na = 127;
                }
                imagesetpixel($capa, $x, $y, ($na << 24) | ($r << 16) | ($g << 8) | $b);
            }
        }

        return $capa;
    }

    /** Ruta relativa guardada en BD (p. ej. "ofertas/abc123.webp"). */
    private function rel(string $absoluta, string $subcarpeta, string $nombre): string
    {
        return $subcarpeta . '/' . basename($absoluta);
    }
}
