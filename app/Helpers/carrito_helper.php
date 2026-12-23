<?php

declare(strict_types=1);

/**
 * Carrito de experiencias en SESION (no toca la base de datos). Guarda un mapa
 * [oferta_id => cantidad]. El detalle y los precios se resuelven al mostrar el
 * carrito, leyendo las ofertas publicadas.
 */

if (! function_exists('carrito_items')) {
    /** @return array<int,int> mapa oferta_id => cantidad */
    function carrito_items(): array
    {
        $c = session('carrito');

        return is_array($c) ? $c : [];
    }
}

if (! function_exists('carrito_agregar')) {
    /** $maximo: tope de cantidad (p. ej. la capacidad de la oferta); se acota a [1,99]. */
    function carrito_agregar(int $ofertaId, int $cantidad = 1, int $maximo = 99): void
    {
        if ($ofertaId <= 0) {
            return;
        }
        $maximo = max(1, min(99, $maximo));
        $c = carrito_items();
        $c[$ofertaId] = min($maximo, max(1, (int) ($c[$ofertaId] ?? 0) + max(1, $cantidad)));
        session()->set('carrito', $c);
    }
}

if (! function_exists('carrito_actualizar')) {
    /** $maximo: tope de cantidad (p. ej. la capacidad de la oferta); se acota a [1,99]. */
    function carrito_actualizar(int $ofertaId, int $cantidad, int $maximo = 99): void
    {
        $c = carrito_items();
        if (! isset($c[$ofertaId])) {
            return;
        }
        // Una cantidad invalida (0, negativa o no numerica -> 0) NO vacia el item:
        // se acota a 1. Para quitar del carrito esta el boton "quitar".
        $maximo = max(1, min(99, $maximo));
        $c[$ofertaId] = min($maximo, max(1, $cantidad));
        session()->set('carrito', $c);
    }
}

if (! function_exists('carrito_quitar')) {
    function carrito_quitar(int $ofertaId): void
    {
        $c = carrito_items();
        unset($c[$ofertaId]);
        session()->set('carrito', $c);
    }
}

if (! function_exists('carrito_vaciar')) {
    function carrito_vaciar(): void
    {
        session()->remove('carrito');
    }
}

if (! function_exists('carrito_cantidad')) {
    /** Numero de experiencias distintas en el carrito (para el contador del header). */
    function carrito_cantidad(): int
    {
        return count(carrito_items());
    }
}
