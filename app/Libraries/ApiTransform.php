<?php

declare(strict_types=1);

namespace App\Libraries;

/**
 * Da forma uniforme a los datos que devuelve la API v1. Mantiene un contrato
 * estable para la app movil y OMITE datos sensibles (p. ej. direccion_exacta de
 * la oferta y SIEMPRE el telefono del emprendedor: el contacto ocurre dentro de
 * la plataforma).
 */
class ApiTransform
{
    /** URL absoluta de una imagen de oferta a partir de su ruta en media. */
    public static function imagenUrl(?string $ruta): ?string
    {
        $ruta = trim((string) $ruta);
        if ($ruta === '') {
            return null;
        }

        return site_url('media/ofertas/' . basename($ruta));
    }

    /** URL absoluta de un archivo en media conservando su subcarpeta (dir/archivo). */
    public static function mediaUrl(?string $ruta): ?string
    {
        $ruta = trim((string) str_replace('\\', '/', (string) $ruta));
        if ($ruta === '') {
            return null;
        }
        $partes = array_values(array_filter(explode('/', $ruta), static fn ($s) => $s !== ''));
        $cola   = implode('/', array_slice($partes, -2));

        return site_url('media/' . $cola);
    }

    /**
     * URL absoluta de un asset publico guardado en public/assets (ej. imagenes de
     * contenido editorial, banners y comunas, que subir_imagen() deja en
     * public/assets/img/<subdir> y la web sirve con base_url('assets/'.$ruta)).
     * Acepta tambien una URL absoluta (http...) y la devuelve tal cual.
     */
    public static function assetUrl(?string $ruta): ?string
    {
        $ruta = trim((string) str_replace('\\', '/', (string) $ruta));
        if ($ruta === '') {
            return null;
        }
        if (str_starts_with($ruta, 'http://') || str_starts_with($ruta, 'https://')) {
            return $ruta;
        }

        return base_url('assets/' . ltrim($ruta, '/'));
    }

    /**
     * Da forma a una oferta. $detalle=true agrega galeria y servicios (ficha).
     *
     * @param array $o fila de OfertaModel (buscar/destacadas/porSlug/cercaDe)
     */
    public static function oferta(array $o, bool $detalle = false): array
    {
        $principal = $o['media_principal']['ruta']
            ?? ($o['media'][0]['ruta'] ?? null);

        $salida = [
            'id'            => (int) $o['id'],
            'slug'          => $o['slug'] ?? null,
            'nombre'        => $o['nombre'] ?? '',
            'descripcion'   => $detalle
                ? ($o['descripcion'] ?? '')
                : recorta($o['descripcion'] ?? '', 160),
            'precio'        => (int) ($o['precio_base'] ?? 0),
            'unidad_precio' => $o['unidad_precio'] ?? 'noche',
            'capacidad'     => (int) ($o['capacidad'] ?? 1),
            'comuna'        => $o['comuna'] ?? null,
            'categoria'     => [
                'nombre' => $o['categoria'] ?? null,
                'slug'   => $o['categoria_slug'] ?? null,
                'icono'  => $o['categoria_icono'] ?? null,
            ],
            'ubicacion'     => [
                'lat' => isset($o['latitud']) && $o['latitud'] !== null ? (float) $o['latitud'] : null,
                'lng' => isset($o['longitud']) && $o['longitud'] !== null ? (float) $o['longitud'] : null,
            ],
            'rating'        => $o['rating'] ?? null,
            'imagen'        => self::imagenUrl($principal),
            'politica_cancelacion' => $o['politica_cancelacion'] ?? null,
        ];

        if (isset($o['distancia_km'])) {
            $salida['distancia_km'] = round((float) $o['distancia_km'], 1);
        }

        if ($detalle) {
            $salida['imagenes'] = array_values(array_filter(array_map(
                static fn ($m) => self::imagenUrl($m['ruta'] ?? null),
                $o['media'] ?? []
            )));
            $salida['servicios'] = array_values(array_map(
                static fn ($e) => $e['nombre'],
                $o['etiquetas'] ?? []
            ));
            // Operador: SOLO el nombre de fantasia; nunca el telefono.
            $salida['operador'] = $o['pyme_nombre'] ?? null;
        }

        return $salida;
    }

    /** Lista de ofertas. */
    public static function ofertas(array $filas): array
    {
        return array_map(static fn ($o) => self::oferta($o), $filas);
    }

    /** Da forma a una resena publicada para la ficha (sin datos sensibles del autor). */
    public static function resena(array $r): array
    {
        return [
            'estrellas'  => (int) ($r['estrellas'] ?? 0),
            'comentario' => $r['comentario'] ?? '',
            'autor'      => $r['autor'] ?? null,
            'creada_en'  => $r['creada_en'] ?? null,
        ];
    }

    public static function resenas(array $filas): array
    {
        return array_map(static fn ($r) => self::resena($r), $filas);
    }

    /** Da forma a una pieza de contenido (blog, ruta, evento). $detalle agrega el cuerpo. */
    public static function contenido(array $c, bool $detalle = false): array
    {
        $salida = [
            'tipo'         => $c['tipo'] ?? null,
            'slug'         => $c['slug'] ?? null,
            'titulo'       => $c['titulo'] ?? '',
            'resumen'      => $c['resumen'] ?? null,
            'imagen'       => self::assetUrl($c['imagen_ruta'] ?? null),
            'publicado_en' => $c['publicado_en'] ?? null,
        ];
        if ($detalle) {
            $salida['cuerpo'] = $c['cuerpo'] ?? '';
        }

        return $salida;
    }

    public static function contenidos(array $filas): array
    {
        return array_map(static fn ($c) => self::contenido($c), $filas);
    }

    /** Da forma a una reserva (fila de ReservaModel::apiLista/apiDetalle). */
    public static function reserva(array $r): array
    {
        return [
            'codigo'              => $r['codigo'],
            'estado'              => $r['estado_cod'] ?? null,
            'estado_nombre'       => $r['estado'] ?? null,
            'fecha_inicio'        => $r['fecha_inicio'] ?? null,
            'fecha_fin'           => $r['fecha_fin'] ?? null,
            'personas'            => (int) ($r['personas'] ?? 1),
            'monto_total'         => (int) ($r['monto_total'] ?? 0),
            'codigo_confirmacion' => $r['codigo_confirmacion'] ?? null,
            'expira_en'           => $r['expira_en'] ?? null,
            'creado_en'           => $r['creado_en'] ?? null,
            'oferta'              => [
                'id'            => isset($r['oferta_id']) ? (int) $r['oferta_id'] : null,
                'nombre'        => $r['oferta'] ?? null,
                'slug'          => $r['oferta_slug'] ?? null,
                'comuna'        => $r['comuna'] ?? null,
                'unidad_precio' => $r['unidad_precio'] ?? null,
                'imagen'        => self::imagenUrl($r['imagen_ruta'] ?? null),
            ],
        ];
    }

    public static function reservas(array $filas): array
    {
        return array_map(static fn ($r) => self::reserva($r), $filas);
    }

    // ==================================================================
    // Lado EMPRENDEDOR (rol pyme). El anfitrion SI ve el contacto del
    // viajero de sus reservas (lo necesita para coordinar). La regla de
    // ocultar contacto es solo del lado viajero hacia la pyme.
    // ==================================================================

    /** Reserva vista por la pyme: incluye datos del viajero. */
    public static function reservaPyme(array $r): array
    {
        return [
            'codigo'              => $r['codigo'],
            'estado'              => $r['estado_cod'] ?? null,
            'estado_nombre'       => $r['estado_nombre'] ?? ($r['estado'] ?? null),
            'fecha_inicio'        => $r['fecha_inicio'] ?? null,
            'fecha_fin'           => $r['fecha_fin'] ?? null,
            'personas'            => (int) ($r['personas'] ?? 1),
            'monto_total'         => (int) ($r['monto_total'] ?? 0),
            'codigo_confirmacion' => $r['codigo_confirmacion'] ?? null,
            'expira_en'           => $r['expira_en'] ?? null,
            'creado_en'           => $r['creado_en'] ?? null,
            'oferta'              => [
                'id'     => isset($r['oferta_id']) ? (int) $r['oferta_id'] : null,
                'nombre' => $r['alojamiento'] ?? ($r['oferta'] ?? null),
            ],
            'viajero'             => [
                'nombre'    => trim((string) (($r['cli_nombre'] ?? '') . ' ' . ($r['cli_apellidos'] ?? ''))) ?: null,
                'email'     => $r['cli_email'] ?? null,
                'telefono'  => $r['cli_telefono'] ?? null,
            ],
        ];
    }

    public static function reservasPyme(array $filas): array
    {
        return array_map(static fn ($r) => self::reservaPyme($r), $filas);
    }

    /** Oferta propia de la pyme: incluye el estado (publicada, pausada, etc.). */
    public static function ofertaMia(array $o): array
    {
        $principal = $o['media_principal']['ruta'] ?? ($o['media'][0]['ruta'] ?? ($o['imagen_ruta'] ?? null));

        return [
            'id'            => (int) $o['id'],
            'slug'          => $o['slug'] ?? null,
            'nombre'        => $o['nombre'] ?? '',
            'descripcion'   => $o['descripcion'] ?? '',
            'precio'        => (int) ($o['precio_base'] ?? 0),
            'unidad_precio' => $o['unidad_precio'] ?? 'noche',
            'capacidad'     => (int) ($o['capacidad'] ?? 1),
            'disponible'    => (int) ($o['disponible'] ?? 1) === 1,
            'comuna'        => $o['comuna'] ?? null,
            'comuna_id'     => isset($o['comuna_id']) ? (int) $o['comuna_id'] : null,
            'categoria'     => $o['categoria'] ?? null,
            'categoria_id'  => isset($o['categoria_id']) ? (int) $o['categoria_id'] : null,
            'estado'        => [
                'codigo' => $o['estado_cod'] ?? ($o['estado_codigo'] ?? null),
                'nombre' => $o['estado_nombre'] ?? null,
            ],
            'imagen'        => self::imagenUrl($principal),
            'creado_en'     => $o['creado_en'] ?? null,
        ];
    }

    public static function ofertasMias(array $filas): array
    {
        return array_map(static fn ($o) => self::ofertaMia($o), $filas);
    }

    /** Perfil del emprendimiento (pyme). */
    public static function pymePerfil(array $p): array
    {
        return [
            'id'             => (int) $p['id'],
            'nombre_fantasia' => $p['nombre_fantasia'] ?? '',
            'razon_social'   => $p['razon_social'] ?? null,
            'descripcion'    => $p['descripcion'] ?? '',
            'comuna'         => $p['comuna'] ?? null,
            'comuna_id'      => isset($p['comuna_id']) ? (int) $p['comuna_id'] : null,
            'region'         => $p['region'] ?? null,
            'direccion'      => $p['direccion'] ?? null,
            'telefono_contacto' => $p['telefono_contacto'] ?? null,
            'web'            => $p['web'] ?? null,
            'logo'           => self::mediaUrl($p['logo_ruta'] ?? null),
            'plan'           => $p['plan'] ?? null,
            'plan_slug'      => $p['plan_slug'] ?? null,
        ];
    }
}
