<?php

declare(strict_types=1);

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Datos de DEMO para las paginas editoriales del portal (blog, rutas, eventos)
 * y para la API de contenido (/api/v1/contenido). Sin esto el portal muestra
 * "Proximamente". Es rerunnable: borra sus propias filas (slug demo-*) y las
 * vuelve a crear como publicadas.
 *
 *   php spark db:seed ContenidoDemoSeeder
 */
class ContenidoDemoSeeder extends Seeder
{
    public function run(): void
    {
        $db = $this->db;

        $publicada = (int) ($db->table('estado')->select('id')
            ->where('entidad', 'pagina_contenido')->where('codigo', 'publicada')
            ->get()->getRow()->id ?? 31);

        // Limpieza de corridas anteriores de este seeder.
        $db->table('pagina_contenido')->like('slug', 'demo-', 'after')->delete();

        $ahora = date('Y-m-d H:i:s');
        $filas = [];
        foreach ($this->piezas() as $p) {
            $filas[] = [
                'tipo'         => $p['tipo'],
                'slug'         => 'demo-' . $p['slug'],
                'titulo'       => $p['titulo'],
                'resumen'      => $p['resumen'],
                'cuerpo'       => $p['cuerpo'],
                'imagen_ruta'  => $p['imagen'] ?? null,
                'estado_id'    => $publicada,
                'publicado_en' => $p['publicado_en'] ?? $ahora,
                'creado_en'    => $ahora,
            ];
        }
        $db->table('pagina_contenido')->insertBatch($filas);

        if (is_cli()) {
            echo 'ContenidoDemoSeeder: ' . count($filas) . " piezas publicadas (blog/rutas/eventos).\n";
        }
    }

    /** @return list<array<string,string>> */
    private function piezas(): array
    {
        return [
            // ---- Blog ----
            [
                'tipo'    => 'blog',
                'slug'    => 'que-llevar-trekking-biobio',
                'titulo'  => 'Qué llevar a un trekking por el Biobío',
                'resumen' => 'Una lista corta y honesta para que la primera salida a la cordillera no te pille desprevenido.',
                'cuerpo'  => "El Biobío cambia de clima en cuestión de horas, así que la regla de oro es ir por capas.\n\nLleva siempre agua de sobra, un cortaviento, protector solar y algo de comer con azúcar. El calzado importa más que la ropa: unas zapatillas con buena suela te salvan de la mayoría de los resbalones.\n\nY lo más importante: avisa a alguien por dónde vas a andar y a qué hora piensas volver.",
                'publicado_en' => '2026-11-20 10:00:00',
            ],
            [
                'tipo'    => 'blog',
                'slug'    => 'temporada-alta-reservar-antes',
                'titulo'  => 'Temporada alta: por qué conviene reservar con tiempo',
                'resumen' => 'Entre enero y febrero las cabañas del sur vuelan. Te contamos cómo asegurar tu cupo.',
                'cuerpo'  => "Cada verano pasa lo mismo: las mejores experiencias se agotan semanas antes.\n\nEn BioTour reservas directo con el emprendedor, sin comisiones de por medio, así que el precio que ves es el que pagas. Si ya tienes fechas, deja tu solicitud y el anfitrión te confirmará la disponibilidad.",
                'publicado_en' => '2026-11-28 09:30:00',
            ],
            // ---- Rutas ----
            [
                'tipo'    => 'ruta',
                'slug'    => 'salto-del-laja-fin-de-semana',
                'titulo'  => 'Salto del Laja en un fin de semana',
                'resumen' => 'Dos días para conocer uno de los saltos de agua más famosos de la región, sin apuro.',
                'cuerpo'  => "Día 1: llegada, mirador principal y una caminata suave por la ribera.\n\nDía 2: desayuno con vista, bajada a las pozas y regreso. Ideal para ir en familia; hay cabañas y camping a pocos minutos del salto.\n\nLleva ropa que se pueda mojar: la neblina del salto no perdona.",
                'publicado_en' => '2026-11-15 12:00:00',
            ],
            [
                'tipo'    => 'ruta',
                'slug'    => 'alto-biobio-rafting-y-termas',
                'titulo'  => 'Alto Biobío: rafting y termas en tres días',
                'resumen' => 'Adrenalina en el río y descanso en las termas escondidas de la cordillera.',
                'cuerpo'  => "Una ruta pensada para quienes quieren un poco de todo.\n\nPrimer día de rafting guiado por el río Biobío, segundo día de cabalgata cordillerana y cierre en las termas. Se recomienda nivel físico medio y reservar el rafting con anticipación.",
                'publicado_en' => '2026-12-01 15:00:00',
            ],
            // ---- Eventos ----
            [
                'tipo'    => 'evento',
                'slug'    => 'fiesta-de-la-vendimia-2027',
                'titulo'  => 'Fiesta de la Vendimia 2027',
                'resumen' => 'Marzo en el valle: cosecha, gastronomía local y música en vivo.',
                'cuerpo'  => "La vendimia marca el fin del verano en el valle del Biobío.\n\nDurante el fin de semana hay degustaciones, cocina de campo y actividades para toda la familia. Varias pymes de BioTour arman paquetes de alojamiento para esos días.",
                'publicado_en' => '2026-12-05 11:00:00',
            ],
            [
                'tipo'    => 'evento',
                'slug'    => 'muestra-artesania-pewenche',
                'titulo'  => 'Muestra de artesanía pewenche',
                'resumen' => 'Un encuentro para conocer el trabajo en madera, lana y plata de la zona cordillerana.',
                'cuerpo'  => "Artesanas y artesanos de la cordillera muestran y venden su trabajo durante una semana.\n\nEs una buena oportunidad para llevar un recuerdo hecho a mano y conversar con quienes mantienen vivas estas técnicas.",
                'publicado_en' => '2026-12-07 16:00:00',
            ],
        ];
    }
}
