<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Models\CategoriaModel;
use App\Models\ComunaModel;
use App\Models\EtiquetaModel;
use App\Models\OfertaModel;

class Busqueda extends BaseController
{
    public function index()
    {
        $req = $this->request;
        $filtros = [
            'categoria'  => $req->getGet('categoria'),
            'comuna'     => $req->getGet('comuna'),
            'precio_min' => $req->getGet('precio_min'),
            'precio_max' => $req->getGet('precio_max'),
            'personas'   => $req->getGet('personas'),
            'etiqueta'   => $req->getGet('etiqueta'),
            'texto'      => $req->getGet('q'),
            'orden'      => $req->getGet('orden') ?: 'relevancia',
        ];

        // Filtro por fechas/personas via gateway (fake: todo disponible)
        $fi = $req->getGet('fecha_inicio');
        $ff = $req->getGet('fecha_fin');
        if ($fi && $ff) {
            $filtros['ids'] = service('reservaGateway')->ofertasDisponibles($fi, $ff, (int) ($filtros['personas'] ?: 1));
        }

        $pagina = max(1, (int) ($req->getGet('pagina') ?: 1));
        [$ofertas, $total] = (new OfertaModel())->buscar(array_filter($filtros, static fn ($v) => $v !== null && $v !== ''), $pagina, 9);

        return $this->render('portal/buscar', [
            'titulo'     => 'Buscar experiencias · BioTour',
            'ofertas'    => $ofertas,
            'total'      => $total,
            'pagina'     => $pagina,
            'porPagina'  => 9,
            'filtros'    => $filtros,
            'categorias' => (new CategoriaModel())->chips(),
            'comunas'    => (new ComunaModel())->todas(),
            'etiquetas'  => (new EtiquetaModel())->todas(),
            'vista'      => $req->getGet('vista') === 'mapa' ? 'mapa' : 'lista',
        ]);
    }

    /** "Cerca de mi": ordena por distancia (la ubicacion NO se almacena). */
    public function cerca()
    {
        $lat = (float) $this->request->getGet('lat');
        $lng = (float) $this->request->getGet('lng');
        $ofertas = [];
        if ($lat && $lng) {
            $ofertas = (new OfertaModel())->cercaDe($lat, $lng, 18);
        }
        return $this->render('portal/cerca', [
            'titulo'    => 'Cerca de mi · BioTour',
            'ofertas'   => $ofertas,
            'tieneCoord'=> (bool) ($lat && $lng),
        ]);
    }
}
