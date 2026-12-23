// BioTour · panel de gestion (JS vanilla)
if (window.lucide) { window.lucide.createIcons(); }

// --- Menu lateral movil ---
document.getElementById('btnMenu')?.addEventListener('click', () => {
  document.getElementById('lateral')?.classList.toggle('abierto');
});
document.addEventListener('click', (e) => {
  const lat = document.getElementById('lateral');
  if (lat?.classList.contains('abierto') && !lat.contains(e.target) && e.target.id !== 'btnMenu' && !e.target.closest('#btnMenu')) {
    lat.classList.remove('abierto');
  }
});

// --- Confirmacion de acciones criticas ---
// El dialogo propio (confirmar.js) engancha los form[data-confirmar] de forma global.

// ============== PWA (solo /admin) ==============
const esStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;

// 1) Registro del service worker (scope /admin/)
if ('serviceWorker' in navigator) {
  const base = window.BT_BASE || '/';
  navigator.serviceWorker.register(base + 'admin/sw.js', { scope: base + 'admin/' }).then((reg) => {
    // Aviso de nueva version
    reg.addEventListener('updatefound', () => {
      const nuevo = reg.installing;
      nuevo?.addEventListener('statechange', () => {
        if (nuevo.state === 'installed' && navigator.serviceWorker.controller) {
          const aviso = document.getElementById('swAviso');
          aviso?.classList.add('visible');
          document.getElementById('swActualizar')?.addEventListener('click', () => {
            nuevo.postMessage({ tipo: 'skip-waiting' });
            window.location.reload();
          });
        }
      });
    });
  }).catch((e) => console.warn('SW no registrado:', e.message));
}

// 2) Boton "Instalar app" (Chrome/Edge/Android: beforeinstallprompt)
let promptInstalar = null;
const botones = [document.getElementById('btnInstalar'), document.getElementById('btnInstalar2')].filter(Boolean);

function mostrarBotones(mostrar) {
  botones.forEach((b) => b.classList.toggle('d-none', !mostrar));
}

function descartado() {
  try { return Date.now() < parseInt(localStorage.getItem('bt_pwa_descartada') || '0', 10); } catch (_) { return false; }
}

const esIOS = /iphone|ipad|ipod/i.test(navigator.userAgent) && !window.MSStream;

if (!esStandalone && !descartado()) {
  window.addEventListener('beforeinstallprompt', (e) => {
    e.preventDefault();
    promptInstalar = e;
    mostrarBotones(true);
  });

  // iOS/Safari no dispara beforeinstallprompt: mostrar guia
  if (esIOS) mostrarBotones(true);
}

botones.forEach((b) => b.addEventListener('click', async () => {
  if (promptInstalar) {
    promptInstalar.prompt();
    const { outcome } = await promptInstalar.userChoice;
    if (outcome !== 'accepted') {
      try { localStorage.setItem('bt_pwa_descartada', String(Date.now() + 30 * 864e5)); } catch (_) {}
    }
    promptInstalar = null;
    mostrarBotones(false);
  } else if (esIOS) {
    const guia = document.getElementById('guiaIos');
    if (guia && window.bootstrap) new window.bootstrap.Offcanvas(guia).show();
  }
}));

window.addEventListener('appinstalled', () => {
  mostrarBotones(false);
  try { localStorage.removeItem('bt_pwa_descartada'); } catch (_) {}
});
