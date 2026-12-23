/**
 * Animaciones de entrada del portal con Motion (motion.dev), servido local.
 * - Revela las tarjetas (.bt-oferta) y cualquier [data-reveal] al entrar en pantalla.
 * - Una sola vez por elemento; al terminar limpia los estilos inline para que el
 *   hover (CSS) tome el control del transform.
 * - Respeta prefers-reduced-motion (la clase .bt-anim solo la pone el layout si
 *   el usuario no pidio menos movimiento) y degrada sin romper si Motion no carga.
 */
(function () {
    'use strict';

    var M = window.Motion;
    if (!M || typeof M.inView !== 'function' || typeof M.animate !== 'function') {
        return; // sin Motion: las cards quedan visibles con su fade CSS de siempre
    }
    if (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return; // el usuario pidio menos movimiento
    }

    function revelar(el) {
        if (el.classList.contains('bt-revelada')) {
            return;
        }
        var ctrl = M.animate(
            el,
            { opacity: [0, 1], transform: ['translateY(16px)', 'translateY(0px)'] },
            { duration: 0.5, easing: [0.22, 1, 0.36, 1] }
        );
        var listo = function () {
            el.classList.add('bt-revelada');
            el.style.opacity = '';
            el.style.transform = '';
        };
        if (ctrl && ctrl.finished && typeof ctrl.finished.then === 'function') {
            ctrl.finished.then(listo).catch(listo);
        } else {
            setTimeout(listo, 520);
        }
    }

    var nodos = document.querySelectorAll('.bt-oferta, [data-reveal]');
    nodos.forEach(function (el) {
        M.inView(el, function () { revelar(el); }, { amount: 0.15 });
    });
})();
