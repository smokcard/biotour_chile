<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;

/**
 * SEO tecnico: sitemap.xml dinamico y robots.txt. Ayuda a que Google indexe las
 * fichas de oferta y los listados tematicos. Pensado para usarse junto con
 * Search Console (ver docs). No requiere credenciales.
 */
class Seo extends BaseController
{
    /** Sitemap XML con home, listados, categorias, comunas y ofertas publicadas. */
    public function sitemap()
    {
        $db   = db_connect();
        $urls = [];

        $add = static function (string $loc, ?string $lastmod = null, string $freq = 'weekly', string $prio = '0.6') use (&$urls): void {
            $urls[] = ['loc' => $loc, 'lastmod' => $lastmod, 'freq' => $freq, 'prio' => $prio];
        };

        // Paginas principales
        $add(site_url('/'), null, 'daily', '1.0');
        foreach (['buscar', 'destinos', 'cerca-de-mi', 'planifica', 'planes', 'quienes-somos', 'contacto', 'blog', 'rutas', 'eventos'] as $p) {
            $add(site_url($p), null, 'weekly', '0.5');
        }

        // Ofertas publicadas
        try {
            $ofertas = $db->table('oferta o')
                ->select('o.slug, o.creado_en')
                ->join('estado e', 'e.id = o.estado_id')
                ->where('e.codigo', 'publicada')
                ->orderBy('o.creado_en', 'DESC')
                ->get()->getResultArray();
            foreach ($ofertas as $o) {
                $add(site_url('ofertas/' . $o['slug']), $this->fecha($o['creado_en']), 'weekly', '0.8');
            }
        } catch (\Throwable $e) {
            log_message('warning', 'sitemap ofertas: ' . $e->getMessage());
        }

        // Categorias
        try {
            foreach ($db->table('categoria')->select('slug')->get()->getResultArray() as $c) {
                $add(site_url('categorias/' . $c['slug']), null, 'weekly', '0.5');
            }
        } catch (\Throwable $e) {
            log_message('warning', 'sitemap categorias: ' . $e->getMessage());
        }

        // Comunas
        try {
            foreach ($db->table('comuna')->select('slug')->get()->getResultArray() as $c) {
                $add(site_url('comunas/' . $c['slug']), null, 'monthly', '0.4');
            }
        } catch (\Throwable $e) {
            log_message('warning', 'sitemap comunas: ' . $e->getMessage());
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
            . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $u) {
            $xml .= '  <url>' . "\n";
            $xml .= '    <loc>' . esc($u['loc']) . '</loc>' . "\n";
            if ($u['lastmod']) {
                $xml .= '    <lastmod>' . $u['lastmod'] . '</lastmod>' . "\n";
            }
            $xml .= '    <changefreq>' . $u['freq'] . '</changefreq>' . "\n";
            $xml .= '    <priority>' . $u['prio'] . '</priority>' . "\n";
            $xml .= '  </url>' . "\n";
        }
        $xml .= '</urlset>';

        return $this->response
            ->setHeader('Content-Type', 'application/xml; charset=UTF-8')
            ->setBody($xml);
    }

    private function fecha(?string $fecha): ?string
    {
        if (! $fecha) {
            return null;
        }
        $ts = strtotime($fecha);

        return $ts ? date('Y-m-d', $ts) : null;
    }
}
