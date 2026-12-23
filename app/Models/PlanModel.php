<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Planes de beneficios (membresias) - PROVISIONAL (en revision con BioTour).
 */
class PlanModel extends Model
{
    protected $table         = 'plan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'slug', 'nombre', 'descripcion', 'precio_mensual', 'a_medida',
        'destacado', 'activo', 'orden', 'creado_en',
    ];

    /** Textos de beneficio de un plan, en orden. */
    public function beneficiosDe(int $planId): array
    {
        return array_column(
            $this->db->table('plan_beneficio')->select('texto')->where('plan_id', $planId)->orderBy('orden')->get()->getResultArray(),
            'texto'
        );
    }

    /** Catalogo de beneficios: todos los textos distintos usados en cualquier plan. */
    public function poolBeneficios(): array
    {
        $rows = $this->db->table('plan_beneficio')->select('texto')->distinct()->orderBy('texto')->get()->getResultArray();

        return array_column($rows, 'texto');
    }

    /** Reemplaza los beneficios de un plan por la lista dada (en orden). */
    public function guardarBeneficios(int $planId, array $textos): void
    {
        $this->db->table('plan_beneficio')->where('plan_id', $planId)->delete();
        $orden = 0;
        foreach ($textos as $t) {
            $t = trim((string) $t);
            if ($t === '') {
                continue;
            }
            $this->db->table('plan_beneficio')->insert(['plan_id' => $planId, 'texto' => $t, 'orden' => $orden++]);
        }
    }

    /** Planes activos con sus beneficios, ordenados. */
    public function activosConBeneficios(): array
    {
        $planes = $this->where('activo', 1)->orderBy('orden', 'ASC')->findAll();
        if ($planes === []) {
            return [];
        }
        $beneficios = $this->db->table('plan_beneficio')->orderBy('orden', 'ASC')->get()->getResultArray();
        $porPlan = [];
        foreach ($beneficios as $b) {
            $porPlan[(int) $b['plan_id']][] = $b['texto'];
        }
        foreach ($planes as &$p) {
            $p['beneficios'] = $porPlan[(int) $p['id']] ?? [];
        }

        return $planes;
    }
}
