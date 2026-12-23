<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Traducciones cacheadas del contenido dinamico (tabla contenido_traduccion).
 * El español es la base en cada tabla original; aqui viven las otras lenguas.
 */
class ContenidoTraduccionModel extends Model
{
    protected $table         = 'contenido_traduccion';
    protected $primaryKey    = 'id';
    protected $allowedFields  = ['entidad', 'entidad_id', 'campo', 'locale', 'texto', 'origen', 'creado_en', 'actualizado_en'];
    protected $returnType    = 'array';
    protected $useTimestamps = false;

    /** Devuelve el texto traducido de un campo, o null si no esta cacheado. */
    public function obtener(string $entidad, int $id, string $campo, string $locale): ?string
    {
        $row = $this->select('texto')
            ->where(['entidad' => $entidad, 'entidad_id' => $id, 'campo' => $campo, 'locale' => $locale])
            ->first();

        return $row['texto'] ?? null;
    }

    /**
     * Carga de una vez todas las traducciones de una entidad/locale para varios ids,
     * indexadas como [id][campo] => texto. Util para listados (evita N consultas).
     *
     * @param list<int> $ids
     * @return array<int,array<string,string>>
     */
    public function mapaDe(string $entidad, array $ids, string $locale): array
    {
        if ($ids === []) {
            return [];
        }
        $filas = $this->select('entidad_id, campo, texto')
            ->where('entidad', $entidad)->where('locale', $locale)
            ->whereIn('entidad_id', $ids)->findAll();

        $mapa = [];
        foreach ($filas as $f) {
            $mapa[(int) $f['entidad_id']][$f['campo']] = $f['texto'];
        }

        return $mapa;
    }

    /** Guarda (o actualiza) una traduccion. */
    public function guardar(string $entidad, int $id, string $campo, string $locale, string $texto, string $origen = 'auto'): void
    {
        $ahora = date('Y-m-d H:i:s');
        $existe = $this->select('id')
            ->where(['entidad' => $entidad, 'entidad_id' => $id, 'campo' => $campo, 'locale' => $locale])
            ->first();

        if ($existe) {
            $this->update($existe['id'], ['texto' => $texto, 'origen' => $origen, 'actualizado_en' => $ahora]);
        } else {
            $this->insert([
                'entidad'    => $entidad, 'entidad_id' => $id, 'campo' => $campo, 'locale' => $locale,
                'texto'      => $texto, 'origen' => $origen, 'creado_en' => $ahora, 'actualizado_en' => $ahora,
            ]);
        }
    }
}
