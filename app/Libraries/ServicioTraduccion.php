<?php

declare(strict_types=1);

namespace App\Libraries;

use Throwable;

/**
 * Traduce texto a otro idioma usando un proveedor configurable en .env:
 *
 *   traduccion.proveedor = mymemory | libretranslate | deepl | google_gratis | off
 *   traduccion.clave     = <API key>              (solo deepl)
 *   traduccion.email     = correo generico        (opcional; sube la cuota de mymemory)
 *   traduccion.libreUrl  = http://localhost:5000  (solo libretranslate)
 *   traduccion.libreClave= <api_key>              (opcional, solo libretranslate)
 *
 * REGLA DE ORO: nunca rompe el flujo que lo llama. Si el proveedor falla, no hay
 * red o no esta configurado, devuelve null y el llamador usa el texto en español.
 *
 * Proveedores:
 *  - mymemory: API gratis sin clave (con limite diario ~1.000 palabras; con
 *    traduccion.email sube a ~50.000). Default para demo/dev.
 *  - libretranslate: open source; autohospedado es gratis y sin limite diario.
 *  - deepl:    recomendado para produccion (mejor calidad y maneja HTML); requiere clave.
 *  - google_gratis: endpoint no oficial de Google (puede dar 429 desde servidores).
 * Solo se le manda contenido PUBLICO (nombres/descripciones de ofertas, etc.),
 * nunca datos personales de usuarios.
 */
class ServicioTraduccion
{
    /** Mapa de locale interno -> codigo del proveedor Google / MyMemory. */
    private const GOOGLE = ['en' => 'en', 'pt' => 'pt'];

    /** Mapa de locale interno -> codigo DeepL. */
    private const DEEPL = ['en' => 'EN', 'pt' => 'PT'];

    public function disponible(): bool
    {
        return $this->proveedor() !== 'off';
    }

    /** Traduce $texto de $origen a $destino. Devuelve null si no se pudo. */
    public function traducir(string $texto, string $destino, string $origen = 'es'): ?string
    {
        $texto = trim($texto);
        if ($texto === '' || $destino === $origen) {
            return $texto === '' ? null : $texto;
        }

        try {
            return match ($this->proveedor()) {
                'deepl'          => $this->deepl($texto, $destino, $origen),
                'libretranslate' => $this->libreTranslate($texto, $destino, $origen),
                'google_gratis'  => $this->googleGratis($texto, $destino, $origen),
                'mymemory'       => $this->myMemory($texto, $destino, $origen),
                default          => null,
            };
        } catch (Throwable $e) {
            log_message('error', '[traduccion] fallo ({prov}): {msg}', ['prov' => $this->proveedor(), 'msg' => $e->getMessage()]);

            return null;
        }
    }

    private function proveedor(): string
    {
        return (string) (env('traduccion.proveedor') ?: 'mymemory');
    }

    private function myMemory(string $texto, string $destino, string $origen): ?string
    {
        // MyMemory limita el largo por request; recortamos para no fallar en textos largos.
        $texto = mb_substr($texto, 0, 490);
        $tl    = self::GOOGLE[$destino] ?? $destino;
        $params = ['q' => $texto, 'langpair' => $origen . '|' . $tl];
        // Un correo (opcional, en .env como traduccion.email) sube el limite gratis
        // de MyMemory de ~1.000 a ~50.000 palabras/dia. Usa uno generico, no personal.
        $correo = trim((string) env('traduccion.email'));
        if ($correo !== '') {
            $params['de'] = $correo;
        }
        $url = 'https://api.mymemory.translated.net/get?' . http_build_query($params);
        $resp = service('curlrequest')->get($url, ['http_errors' => false, 'timeout' => 8]);
        $json = json_decode((string) $resp->getBody(), true);
        if (! is_array($json) || (int) ($json['responseStatus'] ?? 0) !== 200) {
            return null;
        }
        $out = trim((string) ($json['responseData']['translatedText'] ?? ''));

        // MyMemory a veces responde avisos de cuota en el propio texto: lo descartamos.
        if ($out === '' || stripos($out, 'MYMEMORY WARNING') !== false || stripos($out, 'QUERY LENGTH LIMIT') !== false) {
            return null;
        }

        return $out;
    }

    private function googleGratis(string $texto, string $destino, string $origen): ?string
    {
        $tl  = self::GOOGLE[$destino] ?? $destino;
        $url = 'https://translate.googleapis.com/translate_a/single?' . http_build_query([
            'client' => 'gtx', 'sl' => $origen, 'tl' => $tl, 'dt' => 't', 'q' => $texto,
        ]);
        $resp = service('curlrequest')->get($url, ['http_errors' => false, 'timeout' => 8]);
        $json = json_decode((string) $resp->getBody(), true);
        if (! is_array($json) || ! isset($json[0]) || ! is_array($json[0])) {
            return null;
        }
        // json[0] = lista de segmentos; cada uno [traducido, original, ...].
        $out = '';
        foreach ($json[0] as $seg) {
            if (is_array($seg) && isset($seg[0])) {
                $out .= $seg[0];
            }
        }
        $out = trim($out);

        return $out !== '' ? $out : null;
    }

    private function deepl(string $texto, string $destino, string $origen): ?string
    {
        $clave = (string) env('traduccion.clave');
        if ($clave === '') {
            return null;
        }
        $base = str_ends_with($clave, ':fx') ? 'https://api-free.deepl.com' : 'https://api.deepl.com';
        $resp = service('curlrequest')->post($base . '/v2/translate', [
            'headers'     => ['Authorization' => 'DeepL-Auth-Key ' . $clave],
            'form_params' => [
                'text'        => $texto,
                'source_lang' => strtoupper($origen),
                'target_lang' => self::DEEPL[$destino] ?? strtoupper($destino),
            ],
            'http_errors' => false,
            'timeout'     => 8,
        ]);
        $json = json_decode((string) $resp->getBody(), true);
        $out  = $json['translations'][0]['text'] ?? null;

        return is_string($out) && trim($out) !== '' ? $out : null;
    }

    /**
     * LibreTranslate (open source). Lo mejor es autohospedarlo (Docker o
     * `pip install libretranslate`): gratis y sin limite diario. Config en .env:
     *   traduccion.libreUrl = http://localhost:5000  (endpoint /translate)
     *   traduccion.libreClave = <api_key>            (opcional, segun el server)
     */
    private function libreTranslate(string $texto, string $destino, string $origen): ?string
    {
        $base = rtrim((string) (env('traduccion.libreUrl') ?: 'http://localhost:5000'), '/');
        $params = [
            'q'      => $texto,
            'source' => $origen,
            'target' => $destino,
            'format' => 'text',
        ];
        $clave = trim((string) env('traduccion.libreClave'));
        if ($clave !== '') {
            $params['api_key'] = $clave;
        }
        // Se envia como JSON (UTF-8): con form-encoded LibreTranslate maltrata los
        // acentos (los interpreta como latin-1) y devuelve texto corrupto.
        $resp = service('curlrequest')->post($base . '/translate', [
            'json'        => $params,
            'http_errors' => false,
            'timeout'     => 8,
        ]);
        $json = json_decode((string) $resp->getBody(), true);
        $out  = $json['translatedText'] ?? null;

        return is_string($out) && trim($out) !== '' ? $out : null;
    }
}
