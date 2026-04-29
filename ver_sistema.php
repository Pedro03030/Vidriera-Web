<?php
ini_set('session.cookie_path', '/');

session_start();
include("back/conexion.php");

$id = intval($_GET['id'] ?? 0);
if (!$id) { header("Location: principal.php"); exit(); }

$stmt = mysqli_prepare($conexion,
    "SELECT p.*, u.nombre AS autor FROM paginas p JOIN usuarios u ON p.user_id = u.id WHERE p.id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$p = mysqli_fetch_assoc($result);

if (!$p) { header("Location: principal.php"); exit(); }

// Determinar src del iframe
$tiene_url  = !empty(trim($p['url']));
// Si es local (sistemas/ID/archivo) construir URL completa relativa al sitio
if ($tiene_url && strpos($p['url'], 'sistemas/') === 0) {
    $iframe_src = '../' . $p['url']; // desde /back/ no, ver_sistema está en raíz
    $iframe_src = $p['url']; // ver_sistema.php está en raíz, igual que sistemas/
} else {
    $iframe_src = $tiene_url ? $p['url'] : '';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($p['titulo']) ?> — VidreiraWeb</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <style>
    :root {
      --ink:#0f0f0f; --paper:#f5f2ec; --cream:#faf8f3;
      --accent:#c8a96e; --muted:#7a7065; --border:rgba(15,15,15,.10);
      --ff-display:'Playfair Display',Georgia,serif;
      --ff-body:'DM Sans',sans-serif;
      --transition:.28s cubic-bezier(.4,0,.2,1);
    }
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
    body{font-family:var(--ff-body);font-weight:300;background:#0f0f0f;color:var(--paper);height:100vh;display:flex;flex-direction:column;overflow:hidden;}
    /* BARRA SUPERIOR */
    .topbar{background:rgba(15,15,15,.98);border-bottom:1px solid rgba(255,255,255,.08);padding:.6rem 1.2rem;display:flex;align-items:center;gap:1rem;flex-shrink:0;z-index:100;}
    .topbar-brand{font-family:var(--ff-display);font-size:1.1rem;font-weight:900;color:var(--paper);text-decoration:none;white-space:nowrap;}
    .topbar-brand span{color:var(--accent);}
    .topbar-sep{width:1px;height:20px;background:rgba(255,255,255,.12);flex-shrink:0;}
    .topbar-title{font-family:var(--ff-display);font-size:1rem;font-weight:700;color:var(--paper);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;flex:1;min-width:0;}
    .topbar-meta{font-size:.75rem;color:rgba(245,242,236,.45);white-space:nowrap;flex-shrink:0;}
    .badge-cat{font-size:.65rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;background:rgba(200,169,110,.15);color:var(--accent);border-radius:100px;padding:.15rem .6rem;white-space:nowrap;}
    .btn-top{font-size:.78rem;font-weight:500;border-radius:100px;padding:.3rem .9rem;text-decoration:none;transition:all var(--transition);white-space:nowrap;flex-shrink:0;cursor:pointer;border:none;font-family:var(--ff-body);}
    .btn-back{border:1px solid rgba(255,255,255,.2);color:rgba(245,242,236,.7);background:transparent;}
    .btn-back:hover{border-color:var(--accent);color:var(--accent);}
    .btn-fullscreen{border:1px solid rgba(255,255,255,.15);color:rgba(245,242,236,.5);background:transparent;}
    .btn-fullscreen:hover{border-color:rgba(255,255,255,.4);color:var(--paper);}
    /* IFRAME */
    .iframe-wrap{flex:1;position:relative;overflow:hidden;}
    iframe{width:100%;height:100%;border:none;display:block;}
    .iframe-loading{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;background:#0f0f0f;gap:1rem;transition:opacity .4s;}
    .iframe-loading.hidden{opacity:0;pointer-events:none;}
    .loader{width:32px;height:32px;border:2px solid rgba(200,169,110,.2);border-top-color:var(--accent);border-radius:50%;animation:spin .8s linear infinite;}
    @keyframes spin{to{transform:rotate(360deg)}}
    .loader-text{font-size:.82rem;color:rgba(245,242,236,.4);}
    /* No soportado */
    .no-iframe{position:absolute;inset:0;display:none;flex-direction:column;align-items:center;justify-content:center;gap:1rem;padding:2rem;text-align:center;}
    .no-iframe.show{display:flex;}
    .no-iframe p{font-size:.88rem;color:rgba(245,242,236,.5);max-width:400px;}
    .btn-open-ext{background:var(--accent);color:var(--ink);border:none;border-radius:8px;padding:.7rem 1.8rem;font-family:var(--ff-body);font-size:.9rem;font-weight:500;cursor:pointer;text-decoration:none;transition:all var(--transition);}
    .btn-open-ext:hover{background:#b8953e;}
  </style>
</head>
<body>

<!-- BARRA SUPERIOR -->
<div class="topbar">
  <a href="javascript:history.back()" class="btn-top btn-back">← Volver</a>
  <div class="topbar-sep"></div>
  <div class="topbar-title"><?= htmlspecialchars($p['titulo']) ?></div>
  <div class="topbar-meta d-none d-sm-block">por <?= htmlspecialchars($p['autor']) ?></div>
  <span class="badge-cat"><?= htmlspecialchars($p['categoria']) ?></span>
  <a href="<?= htmlspecialchars($p['url']) ?>" target="_blank" class="btn-top btn-fullscreen">↗ Abrir</a>
  <button class="btn-top btn-fullscreen" onclick="toggleFS()" title="Pantalla completa">⛶</button>
</div>

<!-- IFRAME -->
<div class="iframe-wrap" id="iframeWrap">
  <div class="iframe-loading" id="iframeLoading">
    <div class="loader"></div>
    <span class="loader-text">Cargando sistema…</span>
  </div>
  <div class="no-iframe" id="noIframe">
    <p id="noIframeMsg">Este sitio no permite mostrarse en un iframe (X-Frame-Options). Podés abrirlo directamente.</p>
    <?php if ($tiene_url): ?>
    <a href="<?= htmlspecialchars($p['url']) ?>" target="_blank" class="btn-open-ext">Abrir en nueva pestaña</a>
    <?php endif; ?>
  </div>
  <?php if ($tiene_url): ?>
  <iframe
    id="sysFrame"
    src="<?= htmlspecialchars($iframe_src) ?>"
    sandbox="allow-scripts allow-same-origin allow-forms allow-popups allow-modals"
    onload="frameLoaded()"
    onerror="frameError()"
  ></iframe>
  <?php else: ?>
  <script>
    document.getElementById('iframeLoading').classList.add('hidden');
    document.getElementById('noIframe').classList.add('show');
    document.getElementById('noIframeMsg').textContent = 'Este sistema todavía no tiene una URL cargada.';
  </script>
  <?php endif; ?>
</div>

<script>
function frameLoaded() {
  setTimeout(function(){
    document.getElementById('iframeLoading').classList.add('hidden');
  }, 300);
}
function frameError() {
  document.getElementById('iframeLoading').classList.add('hidden');
  document.getElementById('noIframe').classList.add('show');
}
// Timeout por si el iframe no dispara onload (X-Frame-Options)
setTimeout(function(){
  var loading = document.getElementById('iframeLoading');
  if (!loading.classList.contains('hidden')) {
    loading.classList.add('hidden');
  }
}, 8000);
// Fullscreen
function toggleFS() {
  var wrap = document.getElementById('iframeWrap');
  if (!document.fullscreenElement) {
    wrap.requestFullscreen && wrap.requestFullscreen();
  } else {
    document.exitFullscreen && document.exitFullscreen();
  }
}
</script>
</body>
</html>
