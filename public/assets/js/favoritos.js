/**
 * Favoritos del viajero: marca y alterna el corazon en las tarjetas de oferta.
 * Solo actua si hay corazones en la pagina (se renderizan solo para viajeros).
 * Usa el meta csrf-token y actualiza el token con el que devuelve el servidor.
 */
(function () {
  'use strict';
  var hearts = document.querySelectorAll('.bt-fav');
  if (!hearts.length) return;

  var BASE = (window.BT_BASE || '/');
  var meta = document.querySelector('meta[name="csrf-token"]');
  var csrfName = meta ? meta.getAttribute('data-name') : null;
  var csrfHash = meta ? meta.getAttribute('content') : null;

  // Pone el texto (tooltip + aria) segun si la oferta esta guardada o no.
  function marcar(btn, favorito) {
    btn.classList.toggle('is-fav', !!favorito);
    btn.setAttribute('aria-pressed', favorito ? 'true' : 'false');
    var txt = favorito ? btn.dataset.favRemove : btn.dataset.favAdd;
    if (txt) { btn.setAttribute('aria-label', txt); btn.setAttribute('title', txt); }
  }

  // Marca como favoritas las ofertas que ya lo son.
  fetch(BASE + 'cuenta/favoritos/ids', { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
    .then(function (r) { return r.ok ? r.json() : null; })
    .then(function (d) {
      if (!d || !d.ids) return;
      var set = {};
      d.ids.forEach(function (id) { set[String(id)] = true; });
      hearts.forEach(function (b) {
        if (set[String(b.dataset.oferta)]) {
          marcar(b, true);
        }
      });
    })
    .catch(function () {});

  // Alterna al hacer clic (sin navegar a la ficha).
  document.addEventListener('click', function (e) {
    var btn = e.target.closest ? e.target.closest('.bt-fav') : null;
    if (!btn) return;
    e.preventDefault();
    e.stopPropagation();
    if (btn.dataset.busy) return;
    btn.dataset.busy = '1';

    var fd = new FormData();
    fd.append('oferta_id', btn.dataset.oferta);
    if (csrfName) fd.append(csrfName, csrfHash);

    fetch(BASE + 'cuenta/favoritos/alternar', {
      method: 'POST',
      body: fd,
      headers: { Accept: 'application/json' },
      credentials: 'same-origin',
    })
      .then(function (r) { return r.json(); })
      .then(function (d) {
        if (d && d.csrf) { csrfHash = d.csrf; if (meta) meta.setAttribute('content', d.csrf); }
        if (d && d.ok) {
          marcar(btn, !!d.favorito);
        }
      })
      .catch(function () {})
      .then(function () { delete btn.dataset.busy; });
  });
})();
