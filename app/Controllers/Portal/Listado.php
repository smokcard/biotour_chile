<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Models\CategoriaModel;
use App\Models\ComunaModel;
use App\Models\OfertaModel;

class Listado extends BaseController
{
    public function destinos()
    {
        // Mismo criterio que el Home: ocultar comunas deshabilitadas solo si el
        // admin lo activo; si no, se muestran como "Proximamente".
        $comunas = ajuste('comunas_ocultar_deshabilitadas', '0') === '1'
            ? (new ComunaModel())->habilitadas()
            : (new ComunaModel())->todas();

        return $this->render('portal/destinos', [
            'titulo'      => 'Destinos · BioTour',
            'descripcion' => 'Explora las comunas de la Provincia del Biobío donde BioTour tiene experiencias, alojamientos y gastronomía. Elige un destino para descubrir lo que ofrece.',
            'comunas'     => $comunas,
        ]);
    }

    public function categoria(string $slug)
    {
        $cat = (new CategoriaModel())->porSlug($slug);
        if (! $cat) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        $pagina = max(1, (int) ($this->request->getGet('pagina') ?: 1));
        [$ofertas, $total] = (new OfertaModel())->buscar(['categoria' => $slug], $pagina, 9);

        return $this->render('portal/listado', [
            'titulo'    => $cat['nombre'] . ' · BioTour',
            'cabecera'  => $cat['nombre'],
            'subtitulo' => 'Experiencias de la categoria ' . $cat['nombre'],
            'icono'     => $cat['icono'] ?? 'compass',
            'ofertas'   => $ofertas,
            'total'     => $total,
            'pagina'    => $pagina,
            'base'      => 'categorias/' . $slug,
        ]);
    }

    public function comuna(string $slug)
    {
        $comuna = (new ComunaModel())->porSlug($slug);
        if (! $comuna) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        if (empty($comuna['habilitada'])) {
            return $this->render('portal/proximamente', [
                'titulo'   => $comuna['nombre'] . ' · Próximamente',
                'cabecera' => $comuna['nombre'],
            ]);
        }
        $pagina = max(1, (int) ($this->request->getGet('pagina') ?: 1));
        [$ofertas, $total] = (new OfertaModel())->buscar(['comuna' => $slug], $pagina, 9);

        $imagenFondo = (! empty($comuna['imagen_ruta']) && is_file(FCPATH . 'assets/' . $comuna['imagen_ruta']))
            ? base_url('assets/' . $comuna['imagen_ruta']) : null;

        return $this->render('portal/listado', [
            'titulo'      => $comuna['nombre'] . ' · BioTour',
            'cabecera'    => $comuna['nombre'],
            'subtitulo'   => 'Experiencias en la comuna de ' . $comuna['nombre'],
            'icono'       => 'map-pin',
            'imagenFondo' => $imagenFondo,
            'ofertas'   => $ofertas,
            'total'     => $total,
            'pagina'    => $pagina,
            'base'      => 'comunas/' . $slug,
        ]);
    }
}
