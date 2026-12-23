<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Models\PymeModel;
use Tests\Support\BaseBiotourTestCase;

/**
 * @internal
 */
final class PymeModelTest extends BaseBiotourTestCase
{
    private int $pymeId;
    private int $ofertaId;
    private int $autorId;
    private int $estadoPub;
    private int $estadoReserva;
    private int $seq = 0;

    protected function setUp(): void
    {
        parent::setUp();

        $oferta = $this->db->table('oferta')->select('id, pyme_id')->orderBy('id', 'ASC')->get()->getRowArray();
        $this->ofertaId = (int) $oferta['id'];
        $this->pymeId   = (int) $oferta['pyme_id'];
        $this->autorId  = (int) $this->db->table('usuario')->select('id')->orderBy('id')->get()->getRow()->id;
        $this->estadoPub = (int) $this->db->table('estado')->select('id')
            ->where('entidad', 'resena')->where('codigo', 'publicada')->get()->getRow()->id;
        $this->estadoReserva = (int) $this->db->table('estado')->select('id')
            ->where('entidad', 'reserva')->where('codigo', 'completada')->get()->getRow()->id;

        // Parte de un escenario limpio: sin reseñas ni sanción para la pyme en prueba.
        if ($this->db->tableExists('resena_evidencia')) {
            $this->db->table('resena_evidencia')->where('id >', 0)->delete();
        }
        $this->db->table('resena')->where('id >', 0)->delete();
        (new PymeModel())->update($this->pymeId, ['sancion' => 'ninguna', 'sancion_motivo' => null, 'sancion_hasta' => null]);
    }

    /** Crea $n reservas de la oferta y una reseña publicada de $estrellas por cada una. */
    private function sembrarResenas(int $n, int $estrellas): void
    {
        for ($i = 0; $i < $n; $i++) {
            $this->seq++;
            $this->db->table('reserva')->insert([
                'codigo'       => 'TST' . str_pad((string) $this->seq, 6, '0', STR_PAD_LEFT),
                'oferta_id'    => $this->ofertaId,
                'viajero_id'   => $this->autorId,
                'estado_id'    => $this->estadoReserva,
                'fecha_inicio' => date('Y-m-d'),
                'fecha_fin'    => date('Y-m-d'),
                'personas'     => 2,
                'monto_total'  => 10000,
                'creado_en'    => date('Y-m-d H:i:s'),
            ]);
            $reservaId = (int) $this->db->insertID();
            $this->db->table('resena')->insert([
                'reserva_id' => $reservaId,
                'autor_id'   => $this->autorId,
                'tipo'       => 'viajero_a_oferta',
                'estado_id'  => $this->estadoPub,
                'estrellas'  => $estrellas,
                'comentario' => 'Reseña de prueba ' . $this->seq,
                'creada_en'  => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function testSuspendeConPromedioBajoYCincoEvaluaciones(): void
    {
        $this->sembrarResenas(5, 2); // 5 reseñas de 2 estrellas (promedio 2,0 < 3,0)

        $model  = new PymeModel();
        $aplico = $model->evaluarPermanencia($this->pymeId);

        $this->assertTrue($aplico);
        $this->assertSame('suspendida', $model->find($this->pymeId)['sancion']);
    }

    public function testNoSuspendeConMenosDeCincoEvaluaciones(): void
    {
        $this->sembrarResenas(4, 1); // solo 4 evaluaciones, aunque sean bajas

        $model = new PymeModel();
        $this->assertFalse($model->evaluarPermanencia($this->pymeId));
        $this->assertNotSame('suspendida', $model->find($this->pymeId)['sancion']);
    }

    public function testNoSuspendeConBuenPromedio(): void
    {
        $this->sembrarResenas(6, 5); // 6 reseñas de 5 estrellas

        $model = new PymeModel();
        $this->assertFalse($model->evaluarPermanencia($this->pymeId));
        $this->assertNotSame('suspendida', $model->find($this->pymeId)['sancion']);
    }
}
