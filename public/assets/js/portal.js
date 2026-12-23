// BioTour · portal publico (JS vanilla, modulos ES)

// Iconos Lucide
if (window.lucide) { window.lucide.createIcons(); }

// --- Pestañas del hero ---
document.querySelectorAll('.bt-tabs-hero .bt-tab').forEach((tab) => {
  tab.addEventListener('click', () => {
    const grupo = tab.closest('.bt-tabs-hero');
    grupo.querySelectorAll('.bt-tab').forEach((t) => t.setAttribute('aria-selected', 'false'));
    tab.setAttribute('aria-selected', 'true');
    const destino = tab.dataset.tab;
    document.querySelectorAll('[data-panel]').forEach((p) => {
      p.hidden = p.dataset.panel !== destino;
    });
  });
});

// --- Flechas de carrusel ---
document.querySelectorAll('.bt-carrusel').forEach((car) => {
  const pista = car.querySelector('.bt-carrusel__pista');
  if (!pista) return;
  const avanzar = (dir) => pista.scrollBy({ left: dir * Math.min(pista.clientWidth * 0.8, 600), behavior: 'smooth' });
  car.querySelector('.bt-carrusel__flecha--prev')?.addEventListener('click', () => avanzar(-1));
  car.querySelector('.bt-carrusel__flecha--next')?.addEventListener('click', () => avanzar(1));
  // Navegacion con teclado (TV / control remoto)
  pista.setAttribute('tabindex', '0');
  pista.addEventListener('keydown', (e) => {
    if (e.key === 'ArrowRight') { avanzar(1); e.preventDefault(); }
    if (e.key === 'ArrowLeft') { avanzar(-1); e.preventDefault(); }
  });
  autoDesplazar(pista, 3800);
});

// --- Autodesplazamiento reutilizable de una pista horizontal ---
// Solo actua si hay desborde. Respeta "reducir animaciones" y se pausa al
// pasar el mouse, tocar o enfocar (vuelve solo tras unos segundos en tactil).
function autoDesplazar(pista, pausaMs) {
  if (!pista) return;
  const reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduce) return;
  let pausado = false;
  let reanudar = null;
  const hayDesborde = () => pista.scrollWidth - pista.clientWidth > 8;
  const paso = () => {
    if (pausado || document.hidden || !hayDesborde()) return;
    const alFin = pista.scrollLeft + pista.clientWidth >= pista.scrollWidth - 8;
    if (alFin) {
      pista.scrollTo({ left: 0, behavior: 'smooth' });
    } else {
      pista.scrollBy({ left: Math.min(pista.clientWidth * 0.8, 340), behavior: 'smooth' });
    }
  };
  setInterval(paso, Math.max(2500, pausaMs || 3800));
  const pausar = () => { pausado = true; if (reanudar) { clearTimeout(reanudar); reanudar = null; } };
  const seguir = () => { pausado = false; };
  pista.addEventListener('mouseenter', pausar);
  pista.addEventListener('mouseleave', seguir);
  pista.addEventListener('focusin', pausar);
  pista.addEventListener('focusout', seguir);
  pista.addEventListener('touchstart', pausar, { passive: true });
  pista.addEventListener('touchend', () => { reanudar = setTimeout(seguir, 4000); }, { passive: true });
}

// --- Carrusel de comunas: flechas a los lados + autodesplazamiento ---
(function comunas() {
  const car = document.getElementById('comunasCarrusel');
  const pista = document.getElementById('comunasPista');
  if (!car || !pista) return;
  const prev = car.querySelector('.bt-comunas-flecha--prev');
  const next = car.querySelector('.bt-comunas-flecha--next');
  const avanzar = (dir) => pista.scrollBy({ left: dir * Math.min(pista.clientWidth * 0.8, 360), behavior: 'smooth' });
  prev?.addEventListener('click', () => avanzar(-1));
  next?.addEventListener('click', () => avanzar(1));
  const actualizar = () => {
    const desborde = pista.scrollWidth - pista.clientWidth > 8;
    if (prev) prev.hidden = !desborde;
    if (next) next.hidden = !desborde;
    if (desborde) {
      if (prev) prev.disabled = pista.scrollLeft <= 4;
      if (next) next.disabled = pista.scrollLeft + pista.clientWidth >= pista.scrollWidth - 4;
    }
  };
  actualizar();
  pista.addEventListener('scroll', actualizar, { passive: true });
  window.addEventListener('resize', actualizar);
  autoDesplazar(pista, 4200);
})();

// --- Hero a sangre: la imagen sube al alto EXACTO del header flotante ---
// Si hay un aviso destacado visible entre el header y el hero, el hero NO sube
// (si no, lo taparia); queda debajo del aviso. Reacciona si el aviso se cierra.
(function heroAlTope() {
  const header = document.querySelector('.bt-header');
  const hero = document.querySelector('.bt-hero');
  if (!header || !hero) return;
  const aviso = document.getElementById('bt-aviso');
  const avisoVisible = () => !!aviso && !aviso.hidden && aviso.offsetParent !== null;
  const ajustar = () => hero.style.setProperty('--bt-hero-sube', avisoVisible() ? '0px' : header.offsetHeight + 'px');
  ajustar();
  window.addEventListener('resize', ajustar);
  window.addEventListener('load', ajustar);
  if (aviso) {
    new MutationObserver(ajustar).observe(aviso, { attributes: true, attributeFilter: ['hidden'] });
  }
})();

// --- Banner de cookies (consentimiento minimo) ---
(function cookies() {
  const banner = document.getElementById('bannerCookies');
  if (!banner) return;
  let aceptado = false;
  try { aceptado = localStorage.getItem('bt_cookies') === '1'; } catch (_) {}
  if (!aceptado) banner.hidden = false;
  banner.querySelector('[data-cookies="aceptar"]')?.addEventListener('click', () => {
    try { localStorage.setItem('bt_cookies', '1'); } catch (_) {}
    banner.hidden = true;
  });
})();
