<?php
/**
 * Mensajeria estilo "WhatsApp Web": lista de conversaciones a la izquierda y el
 * hilo activo a la derecha. Compartida por el panel del viajero y el del
 * emprendedor. El contacto SIEMPRE ocurre dentro de BioTour.
 *
 * Variables esperadas:
 *   $conversaciones  array de la bandeja (id, *_nombre, oferta_nombre, ultimo, ultimo_en, no_leidos)
 *   $lado            'viajero' (muestra la pyme) | 'pyme' (muestra al viajero)
 *   $base            ruta base: 'cuenta/mensajes' | 'emprendedor/mensajes'
 *   $activaId        id de la conversacion abierta (0 si ninguna)
 *   $activa          null o ['titular','contraparte','hilo','yo','accionEnviar']
 */
$conversaciones = $conversaciones ?? [];
$lado    = $lado ?? 'viajero';
$base    = $base ?? 'cuenta/mensajes';
$activa  = $activa ?? null;
$activaId = (int) ($activaId ?? 0);
$nombreDe = static function (array $c) use ($lado): string {
    return $lado === 'viajero'
        ? (string) ($c['pyme_nombre'] ?? 'Emprendedor')
        : (string) ($c['viajero_nombre'] ?? 'Viajero');
};
$inicial = static fn (string $s): string => mb_strtoupper(mb_substr(trim($s) !== '' ? trim($s) : '?', 0, 1));
?>
<div class="wa d-flex bt-glass overflow-hidden" data-activa="<?= $activaId ?>">

  <!-- Columna izquierda: lista de chats -->
  <aside class="wa-lista d-flex flex-column">
    <div class="wa-lista-top d-flex align-items-center gap-2 px-3">
      <i data-lucide="message-circle" style="width:20px"></i>
      <strong><?= tt('Mensajes') ?></strong>
    </div>
    <div class="flex-grow-1 overflow-auto">
      <?php if (empty($conversaciones)): ?>
        <div class="p-4 text-center text-muted small"><?= tt('Todavía no tienes conversaciones.') ?></div>
      <?php else: ?>
        <?php foreach ($conversaciones as $c):
            $nom = $nombreDe($c);
            $act = (int) $c['id'] === $activaId; ?>
          <a href="<?= site_url($base . '/' . (int) $c['id']) ?>"
             class="wa-item d-flex align-items-center gap-2 px-3 <?= $act ? 'wa-item--activo' : '' ?>">
            <span class="wa-avatar flex-shrink-0"><?= esc($inicial($nom)) ?></span>
            <span class="flex-grow-1 min-w-0">
              <span class="d-flex justify-content-between align-items-center gap-2">
                <strong class="text-truncate"><?= esc($nom) ?></strong>
                <small class="text-muted flex-shrink-0" style="font-size:.7rem"><?= $c['ultimo_en'] ? date('d/m H:i', strtotime((string) $c['ultimo_en'])) : '' ?></small>
              </span>
              <span class="d-flex justify-content-between align-items-center gap-2">
                <small class="text-muted text-truncate"><?= esc(mb_strimwidth((string) ($c['ultimo'] ?? ''), 0, 42, '…')) ?: '…' ?></small>
                <?php if ((int) $c['no_leidos'] > 0): ?>
                  <span class="wa-badge flex-shrink-0"><?= (int) $c['no_leidos'] ?></span>
                <?php endif; ?>
              </span>
            </span>
          </a>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </aside>

  <!-- Columna derecha: hilo activo -->
  <section class="wa-chat flex-grow-1 d-flex flex-column">
    <?php if (! $activa): ?>
      <div class="flex-grow-1 d-flex flex-column align-items-center justify-content-center text-center text-muted p-4">
        <i data-lucide="messages-square" style="width:54px;height:54px;opacity:.4"></i>
        <p class="mt-3 mb-0"><?= tt('Selecciona una conversación para ver los mensajes.') ?></p>
        <p class="small mb-0"><?= tt('El contacto es siempre dentro de BioTour.') ?></p>
      </div>
    <?php else: ?>
      <header class="wa-chat-top d-flex align-items-center gap-2 px-3">
        <a href="<?= site_url($base) ?>" class="wa-volver d-md-none btn btn-sm p-1" aria-label="Volver">
          <i data-lucide="arrow-left" style="width:20px"></i>
        </a>
        <span class="wa-avatar wa-avatar--chat flex-shrink-0"><?= esc($inicial((string) $activa['titular'])) ?></span>
        <div class="min-w-0">
          <strong class="d-block text-truncate"><?= esc($activa['titular']) ?></strong>
          <small class="text-muted text-truncate d-block"><?= esc($activa['contraparte']) ?></small>
        </div>
      </header>

      <div class="wa-mensajes flex-grow-1 overflow-auto px-3 py-3" id="waHilo">
        <?php if (empty($activa['hilo'])): ?>
          <p class="text-muted text-center my-4"><?= tt('Aún no hay mensajes. ¡Escribe el primero!') ?></p>
        <?php else: ?>
          <?php foreach ($activa['hilo'] as $m): $mio = (int) $m['autor_id'] === (int) $activa['yo'];
              // El adjunto NUNCA se sirve desde una URL publica: pasa por un
              // controlador que verifica que el usuario en sesion participa
              // de esta conversacion (ver App\Controllers\Portal\MensajeAdjunto).
              $img = ! empty($m['adjunto_ruta']) ? site_url('mensajes/adjunto/' . $m['id']) : null;
              $txt = trim((string) ($m['cuerpo'] ?? '')); ?>
            <div class="d-flex mb-2 <?= $mio ? 'justify-content-end' : 'justify-content-start' ?>">
              <div class="wa-burbuja <?= $mio ? 'wa-burbuja--mia' : 'wa-burbuja--suya' ?>">
                <?php if (! $mio): ?>
                  <div class="wa-autor"><?= esc($m['autor_nombre'] ?? '') ?></div>
                <?php endif; ?>
                <?php if ($img): ?>
                  <a href="<?= esc($img, 'attr') ?>" target="_blank" rel="noopener">
                    <img src="<?= esc($img, 'attr') ?>" alt="Adjunto" class="wa-img">
                  </a>
                <?php endif; ?>
                <?php if ($txt !== ''): ?>
                  <div class="wa-texto"><?= nl2br(esc($txt)) ?></div>
                <?php endif; ?>
                <div class="wa-hora"><?= date('d/m H:i', strtotime((string) $m['creado_en'])) ?></div>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <form method="post" action="<?= esc($activa['accionEnviar'], 'attr') ?>" enctype="multipart/form-data" class="wa-composer px-3 py-2" id="waForm">
        <?= csrf_field() ?>
        <!-- Previsualizacion del adjunto -->
        <div class="wa-preview d-none align-items-center gap-2 mb-2" id="waPreview">
          <img src="" alt="" id="waPreviewImg" class="wa-preview-img">
          <span class="small text-muted flex-grow-1" id="waPreviewNom"></span>
          <button type="button" class="btn btn-sm btn-outline-secondary" id="waQuitar" aria-label="Quitar adjunto">
            <i data-lucide="x" style="width:16px"></i>
          </button>
        </div>

        <div class="d-flex align-items-end gap-1">
          <!-- Emoji -->
          <div class="position-relative">
            <button type="button" class="wa-icono" id="waEmojiBtn" aria-label="Emoji" title="Emoji">
              <i data-lucide="smile" style="width:22px"></i>
            </button>
            <div class="wa-emojis d-none" id="waEmojis"></div>
          </div>
          <!-- Adjuntar imagen -->
          <button type="button" class="wa-icono" id="waAdjBtn" aria-label="Adjuntar imagen" title="Adjuntar imagen">
            <i data-lucide="paperclip" style="width:22px"></i>
          </button>
          <!-- Sacar foto -->
          <button type="button" class="wa-icono" id="waFotoBtn" aria-label="Sacar foto" title="Sacar foto">
            <i data-lucide="camera" style="width:22px"></i>
          </button>
          <input type="file" name="adjunto" id="waAdjunto" accept="image/*" class="d-none">

          <textarea name="cuerpo" id="waTexto" class="form-control wa-textarea" rows="1"
                    placeholder="<?= esc(tt('Escribe un mensaje…  (Enter envía · Shift+Enter salto de línea)'), 'attr') ?>" maxlength="1000"></textarea>

          <button type="submit" class="wa-enviar" aria-label="Enviar" title="Enviar">
            <i data-lucide="send" style="width:20px"></i>
          </button>
        </div>
        <p class="wa-aviso small text-muted mt-1 mb-0">
          <i data-lucide="shield-check" style="width:13px;vertical-align:-2px"></i>
          Conversación dentro de BioTour. Por tu seguridad, el contacto es solo por la plataforma.
        </p>
      </form>
    <?php endif; ?>
  </section>
</div>

<style>
  .wa { height: 74vh; border-radius: 1rem; }
  .wa-lista { width: 340px; max-width: 42%; border-right: 1px solid rgba(0,0,0,.08); background:#fff; border-radius: 1rem 0 0 1rem; }
  .wa-lista-top { height: 56px; border-bottom: 1px solid rgba(0,0,0,.06); color: var(--bt-verde); }
  .wa-item { min-height: 64px; text-decoration: none; color: inherit; border-bottom: 1px solid rgba(0,0,0,.05); }
  .wa-item:hover { background: #f6f7f3; }
  .wa-item--activo { background: #eef2ea; }
  .wa-avatar { width: 42px; height: 42px; border-radius: 50%; background: var(--bt-verde); color:#fff; font-weight:700; display:inline-flex; align-items:center; justify-content:center; }
  .wa-avatar--chat { width: 38px; height: 38px; font-size:.95rem; }
  .wa-badge { background: var(--bt-naranjo); color:#fff; font-size:.72rem; font-weight:700; min-width: 20px; height: 20px; padding: 0 6px; border-radius: 999px; display:inline-flex; align-items:center; justify-content:center; }
  .wa-chat { background: #efeae1; border-radius: 0 1rem 1rem 0; min-width: 0; }
  .wa-chat-top { height: 56px; background:#fff; border-bottom: 1px solid rgba(0,0,0,.06); }
  .wa-mensajes { background-color: #efeae1; background-image: radial-gradient(rgba(0,0,0,.035) 1px, transparent 1px); background-size: 18px 18px; }
  .wa-burbuja { max-width: 75%; padding: .45rem .65rem .3rem; border-radius: .8rem; box-shadow: 0 1px 1px rgba(0,0,0,.08); position: relative; }
  .wa-burbuja--mia { background: #d9fdd3; border-top-right-radius: .2rem; }
  .wa-burbuja--suya { background: #fff; border-top-left-radius: .2rem; }
  .wa-autor { font-size:.72rem; font-weight:700; color: var(--bt-verde); margin-bottom:.1rem; }
  .wa-texto { white-space: pre-wrap; word-break: break-word; font-size:.92rem; }
  .wa-img { max-width: 220px; max-height: 240px; border-radius: .5rem; display:block; margin-bottom:.25rem; cursor: zoom-in; }
  .wa-hora { font-size:.66rem; color: rgba(0,0,0,.45); text-align: right; margin-top:.1rem; }
  .wa-composer { background:#f6f7f3; border-top: 1px solid rgba(0,0,0,.06); }
  .wa-textarea { resize: none; max-height: 120px; border-radius: 1.2rem; }
  .wa-icono { border: 0; background: transparent; color:#54656f; padding:.3rem; border-radius:50%; line-height:0; }
  .wa-icono:hover { background: rgba(0,0,0,.06); color: var(--bt-verde); }
  .wa-enviar { border:0; background: var(--bt-verde); color:#fff; width:42px; height:42px; border-radius:50%; flex-shrink:0; display:inline-flex; align-items:center; justify-content:center; }
  .wa-enviar:hover { background:#3d5939; }
  .wa-preview-img { width:46px; height:46px; object-fit:cover; border-radius:.4rem; }
  .wa-emojis { position:absolute; bottom:46px; left:0; width:260px; max-height:200px; overflow:auto; background:#fff; border:1px solid rgba(0,0,0,.12); border-radius:.6rem; box-shadow:0 8px 26px rgba(0,0,0,.15); padding:.4rem; display:grid; grid-template-columns: repeat(7,1fr); gap:2px; z-index: 20; }
  .wa-emojis button { border:0; background:transparent; font-size:1.25rem; line-height:1; padding:.25rem; border-radius:.4rem; cursor:pointer; }
  .wa-emojis button:hover { background: rgba(0,0,0,.06); }
  @media (max-width: 767.98px) {
    .wa { height: 78vh; }
    .wa-lista { width: 100%; max-width: 100%; border-radius: 1rem; }
    .wa-chat { border-radius: 1rem; }
    /* Con conversacion activa: se ve el chat; sin ella: se ve la lista */
    .wa[data-activa="0"] .wa-chat { display: none !important; }
    .wa:not([data-activa="0"]) .wa-lista { display: none !important; }
  }
</style>

<?php if ($activa): ?>
<script nonce="<?= csp_nonce() ?>">
(function () {
  var hilo = document.getElementById('waHilo');
  if (hilo) hilo.scrollTop = hilo.scrollHeight;

  var ta = document.getElementById('waTexto');
  var form = document.getElementById('waForm');

  // Auto-crecer el textarea
  function autoGrow() { ta.style.height = 'auto'; ta.style.height = Math.min(ta.scrollHeight, 120) + 'px'; }
  if (ta) { ta.addEventListener('input', autoGrow); ta.focus(); }

  // Enter envía, Shift+Enter salto de línea
  if (ta) ta.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      if (ta.value.trim() !== '' || document.getElementById('waAdjunto').files.length > 0) {
        form.requestSubmit ? form.requestSubmit() : form.submit();
      }
    }
  });

  // Adjuntar / foto
  var input = document.getElementById('waAdjunto');
  document.getElementById('waAdjBtn').addEventListener('click', function () { input.removeAttribute('capture'); input.click(); });
  document.getElementById('waFotoBtn').addEventListener('click', function () { input.setAttribute('capture', 'environment'); input.click(); });

  var prev = document.getElementById('waPreview');
  var prevImg = document.getElementById('waPreviewImg');
  var prevNom = document.getElementById('waPreviewNom');
  input.addEventListener('change', function () {
    if (input.files && input.files[0]) {
      var f = input.files[0];
      prevNom.textContent = f.name;
      prevImg.src = URL.createObjectURL(f);
      prev.classList.remove('d-none'); prev.classList.add('d-flex');
    }
  });
  document.getElementById('waQuitar').addEventListener('click', function () {
    input.value = '';
    prev.classList.add('d-none'); prev.classList.remove('d-flex');
  });

  // Emojis
  var EMOJIS = ['😀','😁','😂','🤣','😊','😍','😘','😎','🤔','😅','😉','🙂','😇','🥳','😮','😢','😭','😴','🤗','🙏','👍','👎','👏','🙌','💪','👌','✌️','🤝','❤️','🔥','✨','🎉','⭐','🌟','💯','✅','📍','📅','📸','🏕️','⛺','🏞️','🌄','🌿','🐟','🚣','☀️','🌧️','🐶','🐾','🍽️','☕','🏡','💬'];
  var panel = document.getElementById('waEmojis');
  EMOJIS.forEach(function (em) {
    var b = document.createElement('button');
    b.type = 'button'; b.textContent = em;
    b.addEventListener('click', function () {
      var s = ta.selectionStart || ta.value.length, e = ta.selectionEnd || ta.value.length;
      ta.value = ta.value.slice(0, s) + em + ta.value.slice(e);
      ta.focus(); ta.selectionStart = ta.selectionEnd = s + em.length; autoGrow();
    });
    panel.appendChild(b);
  });
  var emojiBtn = document.getElementById('waEmojiBtn');
  emojiBtn.addEventListener('click', function (e) { e.stopPropagation(); panel.classList.toggle('d-none'); });
  document.addEventListener('click', function (e) {
    if (!panel.contains(e.target) && e.target !== emojiBtn && !emojiBtn.contains(e.target)) panel.classList.add('d-none');
  });
})();
</script>
<?php endif; ?>
