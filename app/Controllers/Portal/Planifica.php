<?php

declare(strict_types=1);

namespace App\Controllers\Portal;

use App\Controllers\BaseController;
use App\Models\CategoriaModel;
use App\Models\ComunaModel;
use App\Models\OfertaModel;

/**
 * "Planifica tu viaje" SIN IA: cuestionario guiado de maximo 5 preguntas que
 * devuelve resultados por REGLAS (filtros + orden). Ver seccion 4.1 del encargo.
 */
class Planifica extends BaseController
{
    public function index()
    {
        return $this->render('portal/planifica', [
            'titulo'     => 'Planifica tu viaje · BioTour',
            'categorias' => (new CategoriaModel())->chips(),
            'comunas'    => (new ComunaModel())->habilitadas(),
        ]);
    }

    public function resultado()
    {
        $r = $this->request;
        // 5 preguntas: que, donde, cuando, cuantos, presupuesto
        $avisos = [];
        // Personas: solo valores con sentido (1 a 30, el tope de capacidad). Texto o
        // numeros fuera de rango se ajustan y se avisa (en vez de 0 resultados sin motivo).
        $cuantosRaw = trim((string) $r->getPost('cuantos'));
        $personas   = (int) $cuantosRaw;
        if ($cuantosRaw !== '' && ! is_numeric($cuantosRaw)) {
            $avisos[] = 'Indica el número de personas con un número; ignoramos ese dato.';
            $personas = null;
        } elseif ($personas < 1 && $cuantosRaw !== '') {
            $avisos[] = 'El número de personas debe ser al menos 1; ignoramos ese dato.';
            $personas = null;
        } elseif ($personas > 30) {
            $avisos[] = 'Limitamos la búsqueda a 30 personas, el máximo por experiencia.';
            $personas = 30;
        } elseif ($personas < 1) {
            $personas = null;
        }
        // Fecha: si viene y es pasada, se avisa (no filtra, es solo referencia del viaje).
        $cuando = trim((string) $r->getPost('cuando'));
        if ($cuando !== '' && strtotime($cuando) !== false && strtotime($cuando) < strtotime(date('Y-m-d'))) {
            $avisos[] = 'La fecha elegida ya pasó; te mostramos opciones igualmente.';
        }
        $filtros = [
            'categoria' => $r->getPost('que'),
            'comuna'    => $r->getPost('donde'),
            'personas'  => $personas,
        ];
        $presupuesto = $r->getPost('presupuesto');
        if ($presupuesto === 'bajo') {
            $filtros['precio_max'] = 20000;
            $filtros['orden'] = 'precio_asc';
        } elseif ($presupuesto === 'medio') {
            $filtros['precio_max'] = 40000;
        } elseif ($presupuesto === 'alto') {
            $filtros['orden'] = 'precio_desc';
        }

        [$ofertas] = (new OfertaModel())->buscar(array_filter($filtros, static fn ($v) => $v !== null && $v !== ''), 1, 12);

        return $this->render('portal/planifica_resultado', [
            'titulo'    => 'Tu plan de viaje · BioTour',
            'ofertas'   => $ofertas,
            'respuestas'=> $r->getPost(),
            'avisos'    => $avisos,
        ]);
    }
}
