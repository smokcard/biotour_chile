<?php

declare(strict_types=1);

namespace App\Controllers\Api\V1\Emprendedor;

use App\Libraries\ApiTransform;
use App\Models\PymeModel;
use App\Models\ReporteModel;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Tablero, catalogos de apoyo y perfil del emprendimiento (API v1, rol pyme).
 */
class Panel extends BaseEmprendedor
{
    /** Resumen para el inicio de la app del emprendedor. */
    public function resumen(): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }
        $pymeId = (int) $pyme['id'];
        $db     = \Config\Database::connect();

        $kpis = (new ReporteModel())->kpis($pymeId);

        $pendientes = (int) $db->table('reserva r')
            ->join('oferta o', 'o.id = r.oferta_id')
            ->where('o.pyme_id', $pymeId)
            ->whereIn('r.estado_id', [9, 10])
            ->countAllResults();

        $publicadas = (int) $db->table('oferta')
            ->where('pyme_id', $pymeId)->where('estado_id', 7)->countAllResults();

        $calif = (new PymeModel())->calificacion($pymeId);

        return $this->exito([
            'emprendimiento'        => $pyme['nombre_fantasia'] ?? '',
            'plan'                  => $pyme['plan'] ?? null,
            'reservas_pendientes'   => $pendientes,
            'ofertas_publicadas'    => $publicadas,
            'ventas_concretadas'    => (int) ($kpis['ventas_n'] ?? 0),
            'monto_vendido'         => (int) ($kpis['ventas_monto'] ?? 0),
            'ticket_promedio'       => (int) ($kpis['ticket'] ?? 0),
            'calificacion'          => $calif,
        ]);
    }

    /** Resenas publicadas que han recibido las ofertas de la pyme. */
    public function resenas(): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }
        $pymeId = (int) $pyme['id'];

        $filas = \Config\Database::connect()->table('resena r')
            ->select('r.id, r.estrellas, r.comentario, r.creada_en, u.nombre AS autor, o.nombre AS oferta')
            ->join('estado e', 'e.id = r.estado_id')
            ->join('usuario u', 'u.id = r.autor_id')
            ->join('reserva rv', 'rv.id = r.reserva_id')
            ->join('oferta o', 'o.id = rv.oferta_id')
            ->where('o.pyme_id', $pymeId)
            ->where('r.tipo', 'viajero_a_oferta')
            ->where('e.codigo', 'publicada')
            ->where('rv.estado_id !=', 14) // excluir resenas de reservas canceladas
            ->orderBy('r.creada_en', 'DESC')
            ->get()->getResultArray();

        $items = array_map(static fn ($r) => [
            'id'         => (int) $r['id'],
            'estrellas'  => (int) $r['estrellas'],
            'comentario' => $r['comentario'] !== null && $r['comentario'] !== '' ? $r['comentario'] : null,
            'autor'      => $r['autor'],
            'oferta'     => $r['oferta'],
            'creada_en'  => $r['creada_en'],
        ], $filas);

        return $this->exito([
            'calificacion' => (new PymeModel())->calificacion($pymeId),
            'items'        => $items,
        ], 200, ['meta' => ['total' => count($items)]]);
    }

    /** Catalogos para armar/editar publicaciones en la app. */
    public function catalogos(): ResponseInterface
    {
        $db = \Config\Database::connect();

        return $this->exito([
            'comunas'    => $db->table('comuna')->select('id, nombre')->orderBy('nombre')->get()->getResultArray(),
            'categorias' => $db->table('categoria')->select('id, nombre, slug, icono')->orderBy('orden')->get()->getResultArray(),
            'etiquetas'  => $db->table('etiqueta')->select('id, nombre')->orderBy('nombre')->get()->getResultArray(),
            'unidades'   => ['noche', 'persona', 'dia', 'actividad'],
        ]);
    }

    /** Perfil del emprendimiento. */
    public function perfil(): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }

        $salida = ApiTransform::pymePerfil($pyme);
        $salida['calificacion'] = (new PymeModel())->calificacion((int) $pyme['id']);

        return $this->exito($salida);
    }

    /** Actualiza datos del emprendimiento (no toca rut, plan ni estado). */
    public function actualizarPerfil(): ResponseInterface
    {
        $pyme = $this->pyme();
        if (! is_array($pyme)) {
            return $pyme;
        }

        $mapa = [
            'nombre_fantasia'   => 'nombre_fantasia',
            'razon_social'      => 'razon_social',
            'descripcion'       => 'descripcion',
            'direccion'         => 'direccion',
            'telefono_contacto' => 'telefono_contacto',
            'web'               => 'web',
        ];
        $cambios = [];
        foreach ($mapa as $campo => $col) {
            $v = $this->dato($campo);
            if ($v !== null) {
                $cambios[$col] = trim((string) $v);
            }
        }
        if (($v = $this->dato('comuna_id')) !== null && (int) $v > 0) {
            $cambios['comuna_id'] = (int) $v;
        }
        if (isset($cambios['nombre_fantasia']) && $cambios['nombre_fantasia'] === '') {
            return $this->validacion(['nombre_fantasia' => 'El nombre del emprendimiento no puede quedar vacio.']);
        }
        if ($cambios === []) {
            return $this->validacion(['cuerpo' => 'No enviaste ningun campo para actualizar.']);
        }

        \Config\Database::connect()->table('pyme')->where('id', (int) $pyme['id'])->update($cambios);

        $actualizada = (new PymeModel())->porUsuario((int) $this->usuarioId());

        return $this->exito(['perfil' => ApiTransform::pymePerfil($actualizada ?? $pyme), 'mensaje' => 'Perfil actualizado.']);
    }
}
