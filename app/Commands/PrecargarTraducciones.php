<?php

declare(strict_types=1);

namespace App\Commands;

use App\Libraries\ServicioTraduccion;
use App\Models\ContenidoTraduccionModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;

/**
 * Pre-carga (cachea) las traducciones del contenido dinamico para dejar el
 * portal listo antes de una demo, sin esperar la traduccion al vuelo.
 *
 *   php spark traducir:precargar            -> todos los idiomas (en, pt)
 *   php spark traducir:precargar zh         -> solo un idioma
 *
 * Solo traduce lo que falta (es incremental y rerunnable) y nunca toca el
 * español. Si no hay proveedor de traduccion, avisa y no hace nada.
 */
class PrecargarTraducciones extends BaseCommand
{
    protected $group       = 'BioTour';
    protected $name        = 'traducir:precargar';
    protected $description = 'Cachea las traducciones del contenido (ofertas, categorias, comunas, contenido, planes).';
    protected $usage       = 'traducir:precargar [locale]';

    /** entidad => [tabla, [campos...]] */
    private const MAPA = [
        'oferta'           => ['oferta', ['nombre', 'descripcion']],
        'categoria'        => ['categoria', ['nombre']],
        'comuna'           => ['comuna', ['nombre']],
        'pagina_contenido' => ['pagina_contenido', ['titulo', 'resumen', 'cuerpo']],
        'plan'             => ['plan', ['nombre', 'descripcion']],
    ];

    public function run(array $params): void
    {
        $servicio = new ServicioTraduccion();
        if (! $servicio->disponible()) {
            CLI::error('No hay proveedor de traduccion configurado (traduccion.proveedor=off). Nada que hacer.');

            return;
        }

        $idiomas = isset($params[0]) ? [$params[0]] : ['en', 'pt'];
        $db      = Database::connect();
        $modelo  = new ContenidoTraduccionModel();
        $total   = 0;

        foreach ($idiomas as $locale) {
            CLI::write("Idioma: {$locale}", 'yellow');
            foreach (self::MAPA as $entidad => [$tabla, $campos]) {
                $filas = $db->table($tabla)->select(array_merge(['id'], $campos))->get()->getResultArray();
                foreach ($filas as $fila) {
                    $id = (int) $fila['id'];
                    foreach ($campos as $campo) {
                        $base = trim((string) ($fila[$campo] ?? ''));
                        if ($base === '' || $modelo->obtener($entidad, $id, $campo, $locale) !== null) {
                            continue; // vacio o ya cacheado
                        }
                        $trad = $servicio->traducir($base, $locale);
                        if ($trad !== null && trim($trad) !== '') {
                            $modelo->guardar($entidad, $id, $campo, $locale, $trad, 'auto');
                            $total++;
                            CLI::print('.', 'green');
                            usleep(120000); // ser amable con el endpoint
                        } else {
                            CLI::print('x', 'red');
                        }
                    }
                }
            }
            CLI::newLine();
        }

        CLI::write("Listo. {$total} traducciones nuevas cacheadas.", 'green');
    }
}
