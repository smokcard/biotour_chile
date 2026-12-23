// BioTour · dialogo de confirmacion propio (reemplaza window.confirm)
// Uso declarativo:  <form data-confirmar="¿Seguro?"> ... </form>
//   data-confirmar            -> mensaje (obligatorio para enganchar el form)
//   data-confirmar-titulo     -> titulo (por defecto "Confirmar accion")
//   data-confirmar-ok         -> texto del boton de confirmar
//   data-confirmar-cancelar   -> texto del boton de cancelar
//   data-confirmar-peligro    -> presente = accion destructiva (boton rojo)
// Tambien en enlaces:  <a href="..." data-confirmar="...">
// Uso por codigo:  btConfirmar({ mensaje, titulo, ok, cancelar, peligro }).then(ok => { ... })
(function () {
  'use strict';

  var abierto = null; // { overlay, resolver, previo }

  function cerrar(valor) {
    if (!abierto) return;
    var ref = abierto;
    abierto = null;
    ref.overlay.classList.remove('visible');
    document.removeEventListener('keydown', ref.onTecla, true);
    window.setTimeout(function () {
      if (ref.overlay.parentNode) ref.overlay.parentNode.removeChild(ref.overlay);
      if (ref.previo && typeof ref.previo.focus === 'function') {
        try { ref.previo.focus(); } catch (e) {}
      }
    }, 180);
    ref.resolver(valor);
  }

  function iconoSVG(peligro) {
    if (peligro) {
      // triangulo de alerta
      return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
        + '<path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>'
        + '<line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>';
    }
    // interrogacion en circulo
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'
      + '<circle cx="12" cy="12" r="10"/>'
      + '<path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>';
  }

  function btConfirmar(opts) {
    opts = opts || {};
    // Si ya hay uno abierto, lo cerramos como cancelado.
    if (abierto) cerrar(false);

    var peligro = !!opts.peligro;
    var titulo = opts.titulo || (peligro ? 'Confirmar accion' : 'Confirmar');
    var mensaje = opts.mensaje || '¿Confirmas esta accion?';
    var txtOk = opts.ok || (peligro ? 'Si, continuar' : 'Confirmar');
    var txtCancelar = opts.cancelar || 'Cancelar';

    var overlay = document.createElement('div');
    overlay.className = 'bt-dialogo-fondo';

    var caja = document.createElement('div');
    caja.className = 'bt-dialogo' + (peligro ? ' bt-dialogo--peligro' : '');
    caja.setAttribute('role', 'alertdialog');
    caja.setAttribute('aria-modal', 'true');
    caja.setAttribute('aria-labelledby', 'bt-dlg-tit');
    caja.setAttribute('aria-describedby', 'bt-dlg-msg');

    var ico = document.createElement('div');
    ico.className = 'bt-dialogo__icono';
    ico.innerHTML = iconoSVG(peligro);

    var tit = document.createElement('h2');
    tit.className = 'bt-dialogo__titulo';
    tit.id = 'bt-dlg-tit';
    tit.textContent = titulo;

    var msg = document.createElement('p');
    msg.className = 'bt-dialogo__mensaje';
    msg.id = 'bt-dlg-msg';
    msg.textContent = mensaje;

    var acciones = document.createElement('div');
    acciones.className = 'bt-dialogo__acciones';

    var bCancelar = document.createElement('button');
    bCancelar.type = 'button';
    bCancelar.className = 'bt-dialogo__btn bt-dialogo__btn--cancelar';
    bCancelar.textContent = txtCancelar;

    var bOk = document.createElement('button');
    bOk.type = 'button';
    bOk.className = 'bt-dialogo__btn bt-dialogo__btn--ok';
    bOk.textContent = txtOk;

    acciones.appendChild(bCancelar);
    acciones.appendChild(bOk);
    caja.appendChild(ico);
    caja.appendChild(tit);
    caja.appendChild(msg);
    caja.appendChild(acciones);
    overlay.appendChild(caja);
    document.body.appendChild(overlay);

    var previo = document.activeElement;

    return new Promise(function (resolver) {
      function onTecla(e) {
        if (e.key === 'Escape') { e.preventDefault(); cerrar(false); }
        else if (e.key === 'Tab') {
          // foco atrapado entre los dos botones
          var foco = document.activeElement;
          if (e.shiftKey && foco === bCancelar) { e.preventDefault(); bOk.focus(); }
          else if (!e.shiftKey && foco === bOk) { e.preventDefault(); bCancelar.focus(); }
        }
      }
      abierto = { overlay: overlay, resolver: resolver, previo: previo, onTecla: onTecla };

      bCancelar.addEventListener('click', function () { cerrar(false); });
      bOk.addEventListener('click', function () { cerrar(true); });
      overlay.addEventListener('mousedown', function (e) { if (e.target === overlay) cerrar(false); });
      document.addEventListener('keydown', onTecla, true);

      // mostrar + enfocar
      window.requestAnimationFrame(function () {
        overlay.classList.add('visible');
        (peligro ? bCancelar : bOk).focus();
      });
    });
  }

  window.btConfirmar = btConfirmar;

  function opcionesDesde(el) {
    return {
      mensaje: el.getAttribute('data-confirmar'),
      titulo: el.getAttribute('data-confirmar-titulo'),
      ok: el.getAttribute('data-confirmar-ok'),
      cancelar: el.getAttribute('data-confirmar-cancelar'),
      peligro: el.hasAttribute('data-confirmar-peligro')
    };
  }

  // Formularios: <form data-confirmar="...">
  document.addEventListener('submit', function (e) {
    var form = e.target;
    if (!form || form.nodeName !== 'FORM' || !form.hasAttribute('data-confirmar')) return;
    e.preventDefault();
    e.stopPropagation();
    btConfirmar(opcionesDesde(form)).then(function (ok) {
      if (ok) { form.submit(); } // submit() nativo no re-dispara este listener
    });
  }, true);

  // Enlaces: <a href="..." data-confirmar="...">
  document.addEventListener('click', function (e) {
    var a = e.target.closest ? e.target.closest('a[data-confirmar]') : null;
    if (!a) return;
    e.preventDefault();
    e.stopPropagation();
    btConfirmar(opcionesDesde(a)).then(function (ok) {
      if (ok && a.href) window.location.href = a.href;
    });
  }, true);
})();
