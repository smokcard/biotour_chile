/*
 * csp-ui.js — Manejadores de UI por delegacion, para no usar atributos inline
 * (onclick/onchange/onerror) y poder quitar 'unsafe-inline' de script-src en la CSP.
 *
 * Se activa por data-attributes:
 *   data-autosubmit      -> al cambiar, envia su formulario
 *   data-print           -> al hacer clic, imprime la pagina
 *   data-reload          -> al hacer clic, recarga la pagina
 *   data-back            -> al hacer clic, vuelve atras
 *   data-copy="idDestino"-> copia el value del elemento con ese id y confirma
 *   data-img-fallback="hide|dim|hide-eee|hide-grad|avatar" -> fallback si la imagen falla
 */
(function () {
  'use strict';

  // change: autosubmit
  document.addEventListener('change', function (e) {
    var el = e.target.closest('[data-autosubmit]');
    if (el && el.form) { el.form.submit(); }
  });

  // click: print / reload / back / copy / mes (calendario)
  document.addEventListener('click', function (e) {
    var t = e.target.closest('[data-print],[data-reload],[data-back],[data-copy],[data-mes]');
    if (!t) { return; }

    if (t.hasAttribute('data-print')) { e.preventDefault(); window.print(); return; }
    if (t.hasAttribute('data-reload')) { e.preventDefault(); location.reload(); return; }
    if (t.hasAttribute('data-back')) { e.preventDefault(); history.back(); return; }

    if (t.hasAttribute('data-mes')) {
      // El calendario define cambiarMes() como funcion global en su propia vista.
      if (typeof window.cambiarMes === 'function') {
        e.preventDefault();
        window.cambiarMes(parseInt(t.getAttribute('data-mes'), 10));
      }
      return;
    }

    if (t.hasAttribute('data-copy')) {
      e.preventDefault();
      var dest = document.getElementById(t.getAttribute('data-copy'));
      if (!dest) { return; }
      var valor = ('value' in dest) ? dest.value : dest.textContent;
      if (navigator.clipboard) { navigator.clipboard.writeText(valor); }
      var original = t.getAttribute('data-copy-label') || t.textContent;
      t.textContent = '¡Copiado!';
      setTimeout(function () { t.textContent = original; }, 1500);
    }
  });

  // error (fase de captura: los errores de recursos no burbujean)
  document.addEventListener('error', function (e) {
    var el = e.target;
    if (!el || !el.getAttribute || !el.hasAttribute('data-img-fallback')) { return; }
    switch (el.getAttribute('data-img-fallback')) {
      case 'dim':
        el.style.opacity = '.4';
        break;
      case 'hide-eee':
        el.style.display = 'none';
        if (el.parentNode) { el.parentNode.style.background = '#eee'; }
        break;
      case 'hide-grad':
        el.style.display = 'none';
        var cont = el.closest('.bt-oferta__media');
        if (cont) { cont.style.background = 'linear-gradient(135deg,#2f4a2b,#6b7a3a)'; }
        break;
      case 'avatar':
        el.outerHTML = '<span class="panel-avatar panel-avatar--ph"><i data-lucide="user-round" style="width:18px"></i></span>';
        break;
      default: // 'hide'
        el.style.display = 'none';
    }
  }, true);
})();
