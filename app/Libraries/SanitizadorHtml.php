<?php

declare(strict_types=1);

namespace App\Libraries;

use DOMDocument;
use DOMElement;
use DOMNode;

/**
 * Limpia el HTML que produce el editor de contenido del panel admin antes de
 * guardarlo. El cuerpo se muestra al publico tal cual (sin escapar), asi que
 * aqui se aplica una lista blanca de etiquetas y atributos para evitar XSS
 * almacenado (scripts, on*, javascript:, iframes de dominios no permitidos).
 */
class SanitizadorHtml
{
    /** Etiquetas permitidas. */
    private const TAGS = [
        'p', 'br', 'h2', 'h3', 'h4', 'strong', 'b', 'em', 'i', 'u', 's',
        'ul', 'ol', 'li', 'a', 'blockquote', 'img', 'figure', 'figcaption',
        'span', 'div', 'hr',
    ];

    /** Atributos permitidos por etiqueta. */
    private const ATTRS = [
        'a'      => ['href', 'title', 'target', 'rel'],
        'img'    => ['src', 'alt'],
        'iframe' => ['src', 'allow', 'allowfullscreen', 'width', 'height', 'frameborder', 'title'],
    ];

    /** Dominios de video permitidos en iframes. */
    private const IFRAME_HOSTS = ['www.youtube.com', 'youtube.com', 'www.youtube-nocookie.com', 'player.vimeo.com'];

    public function limpiar(string $html): string
    {
        $html = trim($html);
        if ($html === '') {
            return '';
        }

        $doc = new DOMDocument('1.0', 'UTF-8');
        libxml_use_internal_errors(true);
        // El wrapper fuerza UTF-8 y da una raiz unica.
        $doc->loadHTML(
            '<?xml encoding="UTF-8"><div id="bt-raiz">' . $html . '</div>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();

        $raiz = $doc->getElementById('bt-raiz');
        if (! $raiz) {
            return '';
        }

        $this->limpiarNodo($raiz);

        $salida = '';
        foreach (iterator_to_array($raiz->childNodes) as $hijo) {
            $salida .= $doc->saveHTML($hijo);
        }

        return trim($salida);
    }

    private function limpiarNodo(DOMNode $nodo): void
    {
        // Recorremos una copia: vamos a mover/eliminar hijos.
        foreach (iterator_to_array($nodo->childNodes) as $hijo) {
            if (! $hijo instanceof DOMElement) {
                continue; // nodos de texto: se quedan
            }
            $tag = strtolower($hijo->nodeName);

            if ($tag === 'iframe') {
                if (! $this->iframeValido($hijo)) {
                    $hijo->parentNode?->removeChild($hijo);
                    continue;
                }
                $this->filtrarAtributos($hijo, self::ATTRS['iframe']);
                continue;
            }

            if (! in_array($tag, self::TAGS, true)) {
                // Etiqueta no permitida: la quitamos pero conservamos su contenido.
                $this->limpiarNodo($hijo);
                while ($hijo->firstChild) {
                    $nodo->insertBefore($hijo->firstChild, $hijo);
                }
                $hijo->parentNode?->removeChild($hijo);
                continue;
            }

            $this->filtrarAtributos($hijo, self::ATTRS[$tag] ?? []);
            $this->limpiarNodo($hijo);
        }
    }

    /** @param list<string> $permitidos */
    private function filtrarAtributos(DOMElement $el, array $permitidos): void
    {
        foreach (iterator_to_array($el->attributes ?? []) as $attr) {
            $nombre = strtolower($attr->nodeName);
            $valor  = (string) $attr->nodeValue;

            if (! in_array($nombre, $permitidos, true)) {
                $el->removeAttribute($attr->nodeName);
                continue;
            }
            // Nunca permitir javascript:, data: (salvo imagenes inline no) ni vbscript.
            if (in_array($nombre, ['href', 'src'], true) && preg_match('/^\s*(javascript|vbscript|data):/i', $valor)) {
                $el->removeAttribute($attr->nodeName);
            }
        }

        // A los enlaces externos les forzamos rel seguro.
        if (strtolower($el->nodeName) === 'a' && $el->getAttribute('target') === '_blank') {
            $el->setAttribute('rel', 'noopener noreferrer');
        }
    }

    private function iframeValido(DOMElement $el): bool
    {
        $src  = $el->getAttribute('src');
        $host = strtolower((string) parse_url($src, PHP_URL_HOST));

        return $host !== '' && in_array($host, self::IFRAME_HOSTS, true)
            && str_starts_with($src, 'https://');
    }
}
