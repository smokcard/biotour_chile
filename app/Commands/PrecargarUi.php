<?php

declare(strict_types=1);

namespace App\Commands;

use App\Libraries\ServicioTraduccion;
use App\Models\ContenidoTraduccionModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Barre las vistas buscando literales tt('...') (textos fijos de interfaz) y
 * cachea su traduccion, igual que traducir:precargar pero para la UI.
 *
 *   php spark traducir:ui            -> todos los idiomas (en, pt)
 *   php spark traducir:ui en         -> solo un idioma
 *
 * Incremental y rerunnable: solo traduce lo que falta. Si no hay proveedor,
 * avisa y no hace nada.
 */
class PrecargarUi extends BaseCommand
{
    protected $group       = 'BioTour';
    protected $name        = 'traducir:ui';
    protected $description = 'Cachea las traducciones de los textos fijos de la interfaz (literales tt() de las vistas).';
    protected $usage       = 'traducir:ui [locale]';

    public function run(array $params): void
    {
        $servicio = new ServicioTraduccion();
        if (! $servicio->disponible()) {
            CLI::error('No hay proveedor de traduccion configurado (traduccion.proveedor=off). Nada que hacer.');

            return;
        }

        $textos = array_values(array_unique(array_merge(
            $this->escanear(APPPATH . 'Views'),
            $this->seedDinamico(),
        )));
        CLI::write('Textos de UI a traducir: ' . count($textos) . ' (literales tt() + vocabulario dinamico)', 'yellow');
        if ($textos === []) {
            return;
        }

        $idiomas = isset($params[0]) ? [$params[0]] : ['en', 'pt'];
        $modelo  = new ContenidoTraduccionModel();
        $total   = 0;

        foreach ($idiomas as $locale) {
            CLI::write("Idioma: {$locale}", 'yellow');
            foreach ($textos as $base) {
                $hash = md5($base);
                if ($modelo->obtener('ui', 0, $hash, $locale) !== null) {
                    continue;
                }
                $trad = $servicio->traducir($base, $locale);
                if ($trad !== null && trim($trad) !== '') {
                    $modelo->guardar('ui', 0, $hash, $locale, $trad, 'auto');
                    $total++;
                    CLI::print('.', 'green');
                    usleep(120000);
                } else {
                    CLI::print('x', 'red');
                }
            }
            CLI::newLine();
        }

        CLI::write("Listo. {$total} textos de UI cacheados.", 'green');
    }

    /**
     * Textos que tambien pasan por tt() pero NO son literales (vienen de la BD o de
     * helpers), por lo que el escaner no los ve. Se arma leyendo la BD, asi que el
     * contenido NUEVO (una categoria, comuna, servicio o beneficio recien creado) se
     * toma solo en la proxima corrida del comando, sin tocar codigo:
     *  - unidad de precio de las ofertas (tt($o['unidad_precio']))
     *  - nombres de categoria y comuna (se muestran via tt() en carrito, comparar,
     *    reservar y en las cabeceras de los listados)
     *  - subtitulos de los listados de categoria/comuna (frase completa, igual que la
     *    arma el controlador Portal\Listado)
     *  - beneficios de los planes, separados en titulo y descripcion por ':' (igual
     *    que los parte la vista portal/planes)
     *  - etiquetas de servicio, y las etiquetas de politica de cancelacion y de rango
     *    de calificacion.
     */
    private function seedDinamico(): array
    {
        helper('formato');
        $db  = \Config\Database::connect();
        $out = [];

        foreach ($db->table('oferta')->distinct()->select('unidad_precio')->get()->getResultArray() as $r) {
            if (trim((string) $r['unidad_precio']) !== '') {
                $out[] = $r['unidad_precio'];
            }
        }
        foreach ($db->table('etiqueta')->select('nombre')->get()->getResultArray() as $r) {
            $out[] = $r['nombre'];
        }
        foreach ($db->table('categoria')->select('nombre')->get()->getResultArray() as $r) {
            $nombre = trim((string) $r['nombre']);
            if ($nombre !== '') {
                $out[] = $nombre;
                $out[] = 'Experiencias de la categoria ' . $nombre; // subtitulo del listado
            }
        }
        foreach ($db->table('comuna')->select('nombre')->get()->getResultArray() as $r) {
            $nombre = trim((string) $r['nombre']);
            if ($nombre !== '') {
                $out[] = $nombre;
                $out[] = 'Experiencias en la comuna de ' . $nombre; // subtitulo del listado
            }
        }
        foreach ($db->table('plan_beneficio')->distinct()->select('texto')->get()->getResultArray() as $r) {
            $texto = trim((string) $r['texto']);
            if ($texto === '') {
                continue;
            }
            // La vista parte el beneficio en "titulo: descripcion" y traduce cada parte.
            $partes = explode(':', $texto, 2);
            $out[]  = trim($partes[0]);
            if (isset($partes[1]) && trim($partes[1]) !== '') {
                $out[] = trim($partes[1]);
            }
        }
        if (function_exists('politica_cancelacion')) {
            foreach (['flexible', 'moderada', 'estricta'] as $slug) {
                $p     = politica_cancelacion($slug);
                $out[] = $p['nombre'];
                $out[] = $p['resumen'];
            }
        }
        if (function_exists('rango_calificacion')) {
            foreach ([5.0, 4.2, 3.5, 2.5, 1.5, 0.0] as $score) {
                $out[] = rango_calificacion($score)['label'];
            }
        }

        // Chrome de los paneles (badge + nav + "Salir"): el layout los pasa por tt()
        // como variables, asi que el escaner de literales no los ve.
        $out = array_merge($out, [
            'Panel', 'Salir',
            'Panel del Viajero', 'Mis reservas', 'Favoritos', 'Mensajes', 'Mi perfil', 'Explorar',
            'Panel del Emprendedor', 'Reservas', 'Mis publicaciones', 'Estadísticas', 'Reseñas', 'Publicar', 'Mi cuenta',
        ]);

        return array_values(array_filter(array_map('strval', $out), static fn ($t) => trim($t) !== ''));
    }

    /** Recorre los .php de las vistas y extrae los literales de tt('...') / tt("..."). */
    private function escanear(string $dir): array
    {
        $out  = [];
        $iter = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($dir, \FilesystemIterator::SKIP_DOTS));
        foreach ($iter as $archivo) {
            if ($archivo->getExtension() !== 'php') {
                continue;
            }
            $src = (string) file_get_contents($archivo->getPathname());
            // tt('...') con comillas simples (admite \' escapada)
            if (preg_match_all("/\\btt\\(\\s*'((?:[^'\\\\]|\\\\.)*)'/", $src, $m)) {
                foreach ($m[1] as $t) {
                    $out[stripcslashes($t)] = true;
                }
            }
            // tt("...") con comillas dobles
            if (preg_match_all('/\\btt\\(\\s*"((?:[^"\\\\]|\\\\.)*)"/', $src, $m)) {
                foreach ($m[1] as $t) {
                    $out[stripcslashes($t)] = true;
                }
            }
        }

        return array_keys($out);
    }
}
