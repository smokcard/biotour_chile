<?php

declare(strict_types=1);

namespace App\Libraries;

use App\Models\ContenidoTraduccionModel;

/**
 * Fachada para traducir contenido dinamico al idioma activo de la sesion.
 * - Español ('es') es la base: devuelve el texto tal cual.
 * - Para otros idiomas busca en cache (tabla contenido_traduccion); si falta,
 *   lo traduce al vuelo con ServicioTraduccion, lo guarda y lo devuelve.
 * - Si no se puede traducir (sin proveedor, error, tope alcanzado), cae al
 *   texto en español: la pagina nunca queda a medias ni se cuelga.
 *
 * Usar via los helpers t_contenido() y t_precargar().
 */
class Traductor
{
    /** @var array<string,string> cache por request: "entidad|id|campo|locale" => texto */
    private static array $cache = [];

    /** Traducciones nuevas (miss) resueltas en este request; con tope para no colgar la pagina. */
    private static int $nuevas = 0;

    /**
     * Tope de traducciones NUEVAS (que llaman a la API) por request.
     *
     * Por defecto 0: el RENDER NO llama nunca a la API, solo lee de cache y cae a
     * español. Asi la pagina es siempre instantanea, pase lo que pase con la red o
     * la cuota del proveedor. El contenido se traduce aparte, con el comando
     * `php spark traducir:precargar` (idealmente con DeepL, que tiene cuota amplia).
     *
     * Si se quiere traduccion "al vuelo" para contenido nuevo, subir este valor en
     * .env con traduccion.tope_request (cada unidad es una llamada de red en serie,
     * asi que un valor alto puede volver lenta la primera visita de cada idioma).
     */
    private static function tope(): int
    {
        return max(0, (int) (env('traduccion.tope_request') ?? 0));
    }

    private static ?ContenidoTraduccionModel $modelo = null;

    public static function locale(): string
    {
        return (string) (session('locale') ?: 'es');
    }

    private static function modelo(): ContenidoTraduccionModel
    {
        return self::$modelo ??= new ContenidoTraduccionModel();
    }

    /** Precarga en cache las traducciones de varios ids de una entidad (para listados). */
    public static function precargar(string $entidad, array $ids, string $locale = ''): void
    {
        $locale = $locale ?: self::locale();
        if ($locale === 'es') {
            return;
        }
        $ids = array_values(array_unique(array_map('intval', $ids)));
        $mapa = self::modelo()->mapaDe($entidad, $ids, $locale);
        foreach ($mapa as $id => $campos) {
            foreach ($campos as $campo => $texto) {
                self::$cache[$entidad . '|' . $id . '|' . $campo . '|' . $locale] = $texto;
            }
        }
    }

    /**
     * Texto FIJO de interfaz traducido al idioma activo, cacheado por el hash del
     * texto base (se guarda en la misma tabla con entidad='ui'). Pensado para los
     * literales en español de las vistas: tt('Explora por categoria'). En español
     * devuelve el mismo texto; en otro idioma usa cache y cae al español si falta.
     */
    public static function ui(?string $base): string
    {
        $base   = (string) $base;
        $locale = self::locale();
        if ($locale === 'es' || trim($base) === '') {
            return $base;
        }

        $hash  = md5($base);
        $clave = 'ui|0|' . $hash . '|' . $locale;
        if (array_key_exists($clave, self::$cache)) {
            return self::$cache[$clave];
        }

        $t = self::modelo()->obtener('ui', 0, $hash, $locale);
        if ($t !== null) {
            return self::$cache[$clave] = $t;
        }

        if (self::$nuevas >= self::tope()) {
            return self::$cache[$clave] = $base;
        }
        $trad = (new ServicioTraduccion())->traducir($base, $locale);
        if ($trad === null || trim($trad) === '') {
            return self::$cache[$clave] = $base;
        }
        self::$nuevas++;
        self::modelo()->guardar('ui', 0, $hash, $locale, $trad, 'auto');

        return self::$cache[$clave] = $trad;
    }

    /** Texto traducido de un campo, con fallback al español ($base). */
    public static function texto(string $entidad, int $id, string $campo, ?string $base): string
    {
        $base   = (string) $base;
        $locale = self::locale();
        if ($locale === 'es' || $id <= 0 || trim($base) === '') {
            return $base;
        }

        $clave = $entidad . '|' . $id . '|' . $campo . '|' . $locale;
        if (array_key_exists($clave, self::$cache)) {
            return self::$cache[$clave];
        }

        // ¿Ya cacheada en BD?
        $t = self::modelo()->obtener($entidad, $id, $campo, $locale);
        if ($t !== null) {
            return self::$cache[$clave] = $t;
        }

        // Miss: traducir al vuelo con tope. Si se pasa el tope, se usa español ahora
        // y se traducira en una proxima visita (la cache se va llenando sola).
        if (self::$nuevas >= self::tope()) {
            return self::$cache[$clave] = $base;
        }
        $trad = (new ServicioTraduccion())->traducir($base, $locale);
        if ($trad === null || trim($trad) === '') {
            return self::$cache[$clave] = $base;
        }
        self::$nuevas++;
        self::modelo()->guardar($entidad, $id, $campo, $locale, $trad, 'auto');

        return self::$cache[$clave] = $trad;
    }
}
