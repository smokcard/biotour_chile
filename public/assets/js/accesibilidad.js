// BioTour · Widget de accesibilidad (vanilla, local, sin librerias externas)
// Agrandar/achicar letra, alto contraste, fuente legible, resaltar enlaces,
// reducir movimiento y LECTOR POR VOZ (Web Speech API nativa del navegador).
(function () {
  'use strict';

  var LS = 'bt_accesibilidad';
  var estado = { escala: 1, contraste: false, legible: false, enlaces: false, sinmov: false, lector: false };
  try { Object.assign(estado, JSON.parse(localStorage.getItem(LS) || '{}')); } catch (_) {}

  function guardar() { try { localStorage.setItem(LS, JSON.stringify(estado)); } catch (_) {} }

  // --- Lector por voz ---
  var soportaVoz = 'speechSynthesis' in window;
  var vozES = null;
  function elegirVoz() {
    if (!soportaVoz) return;
    var v = speechSynthesis.getVoices();
    vozES = v.find(function (x) { return /es[-_]CL/i.test(x.lang); })
         || v.find(function (x) { return /^es/i.test(x.lang); }) || null;
  }
  if (soportaVoz) { elegirVoz(); speechSynthesis.onvoiceschanged = elegirVoz; }

  function hablar(texto, interrumpir) {
    if (!estado.lector || !soportaVoz || !texto) return;
    texto = texto.trim().replace(/\s+/g, ' ').slice(0, 220);
    if (!texto) return;
    if (interrumpir !== false) speechSynthesis.cancel();
    var u = new SpeechSynthesisUtterance(texto);
    u.lang = 'es-CL'; if (vozES) u.voice = vozES; u.rate = 1; u.pitch = 1;
    speechSynthesis.speak(u);
  }

  function textoDe(el) {
    if (!el) return '';
    var rol = el.getAttribute('aria-label') || el.getAttribute('title') || el.alt || el.innerText || el.textContent || '';
    var tag = el.tagName.toLowerCase();
    var prefijo = '';
    if (tag === 'a') prefijo = 'Enlace: ';
    else if (tag === 'button' || el.getAttribute('role') === 'button') prefijo = 'Boton: ';
    else if (/^h[1-6]$/.test(tag)) prefijo = 'Titulo: ';
    else if (tag === 'img') prefijo = 'Imagen: ';
    return prefijo + rol;
  }

  var ultimo = null, temporiz = null;
  function marcarLeyendo(el) {
    if (ultimo) ultimo.classList.remove('ac-leyendo');
    ultimo = el; if (el) el.classList.add('ac-leyendo');
  }
  function alEnfocar(e) {
    if (!estado.lector) return;
    var el = e.target.closest('a,button,[role="button"],h1,h2,h3,h4,h5,h6,label,input,select,textarea,summary');
    if (!el) return;
    marcarLeyendo(el); hablar(textoDe(el));
  }
  function alPasar(e) {
    if (!estado.lector) return;
    var el = e.target.closest('a,button,[role="button"],h1,h2,h3,p,.bt-oferta__titulo');
    if (!el || el === ultimo) return;
    clearTimeout(temporiz);
    temporiz = setTimeout(function () { marcarLeyendo(el); hablar(textoDe(el)); }, 350);
  }

  // --- Aplicar estado al DOM ---
  function aplicar() {
    document.documentElement.style.setProperty('--bt-escala', estado.escala);
    document.body.classList.toggle('ac-contraste', estado.contraste);
    document.body.classList.toggle('ac-legible', estado.legible);
    document.body.classList.toggle('ac-enlaces', estado.enlaces);
    document.body.classList.toggle('ac-sinmov', estado.sinmov);
    sincronizarBotones();
  }

  // --- Construir la interfaz ---
  var ICO = {
    acc: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="4" r="2"/><path d="M4 8h16M12 8v6m0 0l-3 6m3-6l3 6"/></svg>'
  };

  function boton(id, etq, aria, contenido) {
    return '<button class="ac-btn" data-ac="' + id + '" aria-label="' + aria + '" ' +
      (['contraste','legible','enlaces','sinmov','lector'].indexOf(id) >= 0 ? 'aria-pressed="false"' : '') +
      '>' + contenido + '</button>';
  }

  function construir() {
    var fab = document.createElement('button');
    fab.className = 'ac-fab';
    fab.id = 'acFab';
    fab.setAttribute('aria-label', 'Opciones de accesibilidad');
    fab.setAttribute('aria-expanded', 'false');
    fab.setAttribute('aria-controls', 'acPanel');
    fab.innerHTML = ICO.acc;

    var panel = document.createElement('div');
    panel.className = 'ac-panel';
    panel.id = 'acPanel';
    panel.setAttribute('role', 'dialog');
    panel.setAttribute('aria-label', 'Accesibilidad');
    panel.innerHTML =
      '<h2>Accesibilidad</h2>' +
      '<p class="small text-muted mb-0">Ajusta la pagina a tu gusto.</p>' +
      '<div class="ac-grupo">' +
        boton('menos', 'A-', 'Achicar letra', '<strong>A-</strong>') +
        boton('reset-letra', 'A', 'Tamano normal', '<strong>A</strong>') +
        boton('mas', 'A+', 'Agrandar letra', '<strong>A+</strong>') +
      '</div>' +
      '<div class="ac-grupo" style="grid-template-columns:repeat(2,1fr)">' +
        boton('contraste', 'Contraste', 'Alto contraste', '◑ Contraste') +
        boton('legible', 'Legible', 'Fuente legible', 'Aa Legible') +
        boton('enlaces', 'Enlaces', 'Resaltar enlaces', '🔗 Enlaces') +
        boton('sinmov', 'Sin animacion', 'Reducir movimiento', '❙❙ Sin animacion') +
        (soportaVoz ? boton('lector', 'Lector', 'Lector por voz', '🔊 Lector de voz') : '') +
      '</div>' +
      '<button class="ac-btn ac-reset" data-ac="reset" aria-label="Restablecer accesibilidad">Restablecer todo</button>';

    document.body.appendChild(fab);
    document.body.appendChild(panel);

    fab.addEventListener('click', function () {
      var abierto = panel.classList.toggle('abierto');
      fab.setAttribute('aria-expanded', String(abierto));
      if (abierto) hablar('Panel de accesibilidad abierto', true);
    });

    panel.addEventListener('click', function (e) {
      var b = e.target.closest('[data-ac]'); if (!b) return;
      accion(b.dataset.ac);
    });

    // Cerrar con Escape
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && panel.classList.contains('abierto')) {
        panel.classList.remove('abierto'); fab.setAttribute('aria-expanded', 'false'); fab.focus();
      }
    });
  }

  function anunciar(msg) { hablar(msg, true); }

  function accion(id) {
    switch (id) {
      case 'mas': estado.escala = Math.min(1.5, +(estado.escala + 0.1).toFixed(2)); anunciar('Letra mas grande'); break;
      case 'menos': estado.escala = Math.max(0.8, +(estado.escala - 0.1).toFixed(2)); anunciar('Letra mas pequena'); break;
      case 'reset-letra': estado.escala = 1; anunciar('Tamano normal'); break;
      case 'contraste': estado.contraste = !estado.contraste; anunciar(estado.contraste ? 'Alto contraste activado' : 'Alto contraste desactivado'); break;
      case 'legible': estado.legible = !estado.legible; anunciar(estado.legible ? 'Fuente legible activada' : 'Fuente legible desactivada'); break;
      case 'enlaces': estado.enlaces = !estado.enlaces; anunciar(estado.enlaces ? 'Enlaces resaltados' : 'Enlaces normales'); break;
      case 'sinmov': estado.sinmov = !estado.sinmov; anunciar(estado.sinmov ? 'Animaciones reducidas' : 'Animaciones activas'); break;
      case 'lector':
        estado.lector = !estado.lector;
        if (!estado.lector && soportaVoz) speechSynthesis.cancel();
        // Forzar anuncio aunque acabe de activarse
        if (estado.lector) { setTimeout(function () { hablar('Lector por voz activado. Mueve el mouse o usa el teclado para escuchar.', true); }, 50); }
        break;
      case 'reset':
        estado = { escala: 1, contraste: false, legible: false, enlaces: false, sinmov: false, lector: false };
        if (soportaVoz) speechSynthesis.cancel();
        break;
    }
    guardar(); aplicar();
  }

  function sincronizarBotones() {
    ['contraste', 'legible', 'enlaces', 'sinmov', 'lector'].forEach(function (k) {
      var b = document.querySelector('[data-ac="' + k + '"]');
      if (b) b.setAttribute('aria-pressed', String(estado[k]));
    });
  }

  function iniciar() {
    construir();
    aplicar();
    document.addEventListener('focusin', alEnfocar, true);
    document.addEventListener('mouseover', alPasar, true);
  }

  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', iniciar);
  else iniciar();
})();
