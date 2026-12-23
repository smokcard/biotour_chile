<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Models\BannerModel;
use App\Models\CategoriaModel;
use App\Models\ComunaModel;
use App\Models\OfertaModel;
use App\Models\ViajeroModel;

class Home extends BaseController
{
    public function index()
    {
        $cfg         = config('Biotour');
        $ofertaModel = new OfertaModel();
        $logueado    = autenticado();

        // Sugerencias de lugares (sin IA): segun intereses del viajero si esta logueado.
        $intereses = ($logueado && es_rol('viajero')) ? (new ViajeroModel())->intereses((int) usuario_id()) : [];
        $sugeridas = $ofertaModel->sugeridas($intereses, 6);

        return $this->render('portal/home', [
            'titulo'          => 'BioTour · Turismo de la Región del Biobío',
            'descripcion'     => 'Descubre experiencias, alojamientos y gastronomía en la Provincia del Biobío. Reserva directo con BioTour.',
            // Slider del hero: hasta 5 fotos activas (ver Config\Biotour).
            'banners'         => $cfg->bannersActivos ? (new BannerModel())->activos($cfg->bannerMaxActivos) : [],
            'categorias'      => (new CategoriaModel())->chips(),
            // Comunas: ocultar las deshabilitadas si el admin lo activo (si no, se ven como "Proximamente").
            'comunas'         => ajuste('comunas_ocultar_deshabilitadas', '0') === '1'
                ? (new ComunaModel())->habilitadas()
                : (new ComunaModel())->todas(),
            'destacadas'      => $ofertaModel->destacadas(8),
            'sugeridas'       => $sugeridas,
            'sugerenciasPersonalizadas' => $intereses !== [],
        ]);
    }
}
