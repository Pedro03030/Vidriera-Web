<?php
ini_set('session.cookie_path', '/');

session_start();
include("back/conexion.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
// Solo alumnos
if ($_SESSION['rol'] !== 'alumno') {
    header("Location: login.php");
    exit();
}
$nombre = htmlspecialchars($_SESSION['nombre']);
$email  = htmlspecialchars($_SESSION['email'] ?? '');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Panel Alumno — VidreiraWeb</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --ink:#0f0f0f; --paper:#f5f2ec; --cream:#faf8f3;
      --accent:#c8a96e; --accent2:#2d6a4f; --muted:#7a7065;
      --danger:#b91c1c; --border:rgba(15,15,15,.10);
      --ff-display:'Playfair Display',Georgia,serif;
      --ff-body:'DM Sans',sans-serif;
      --r-sm:6px; --r-lg:20px;
      --shadow-card:0 2px 16px rgba(0,0,0,.07);
      --shadow-hover:0 12px 40px rgba(0,0,0,.13);
      --transition:.28s cubic-bezier(.4,0,.2,1);
    }
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
    html{scroll-behavior:smooth;}
    body{font-family:var(--ff-body);font-weight:300;background:var(--cream);color:var(--ink);line-height:1.65;min-height:100vh;-webkit-font-smoothing:antialiased;}
    h1,h2,h3,h4,h5,h6{font-family:var(--ff-display);line-height:1.15;}

    .navbar{background:rgba(15,15,15,.96)!important;backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,.06);padding:1rem 0;position:sticky;top:0;z-index:1000;}
    .navbar-brand{font-family:var(--ff-display);font-size:1.45rem;font-weight:900;color:var(--paper)!important;text-decoration:none;}
    .navbar-brand span{color:var(--accent);}
    .btn-nav{font-size:.84rem;font-weight:500;border-radius:100px;padding:.38rem 1.1rem;text-decoration:none;transition:all var(--transition);display:inline-flex;align-items:center;gap:.4rem;}
    .btn-nav-outline{border:1px solid rgba(255,255,255,.25);color:var(--paper);}
    .btn-nav-outline:hover{border-color:var(--accent);color:var(--accent);background:rgba(200,169,110,.08);}
    .btn-nav-danger{border:1px solid rgba(255,80,80,.3);color:rgba(255,160,160,.8);}
    .btn-nav-danger:hover{border-color:#ff6060;color:#ff9090;background:rgba(255,80,80,.08);}
    .user-badge{font-size:.82rem;color:rgba(245,242,236,.55);display:flex;align-items:center;gap:.4rem;}
    .user-badge strong{color:var(--accent);}

    .panel-hero{background:linear-gradient(135deg,#0f0f0f 0%,#1a1a1a 60%,#0f1f16 100%);padding:3.5rem 0 3rem;position:relative;overflow:hidden;}
    .panel-hero::before{content:'';position:absolute;inset:0;background:radial-gradient(ellipse 60% 80% at 80% 50%,rgba(200,169,110,.10) 0%,transparent 70%);}
    .panel-hero::after{content:'';position:absolute;inset:0;background-image:linear-gradient(rgba(245,242,236,.025) 1px,transparent 1px),linear-gradient(90deg,rgba(245,242,236,.025) 1px,transparent 1px);background-size:50px 50px;}
    .hero-inner{position:relative;z-index:1;}
    .hero-greeting{font-size:.78rem;font-weight:500;letter-spacing:.18em;text-transform:uppercase;color:var(--accent);margin-bottom:.5rem;}
    .hero-name{font-family:var(--ff-display);font-size:clamp(2rem,5vw,3.2rem);font-weight:900;color:var(--paper);margin-bottom:.4rem;}
    .hero-sub{font-size:.9rem;color:rgba(245,242,236,.5);}
    .hero-divider{width:40px;height:3px;background:var(--accent);border-radius:2px;margin:.9rem 0;}
    .stats-row{display:flex;gap:1.2rem;flex-wrap:wrap;margin-top:2rem;}
    .stat-pill{background:rgba(245,242,236,.06);border:1px solid rgba(245,242,236,.1);border-radius:100px;padding:.45rem 1.1rem;display:flex;align-items:center;gap:.5rem;font-size:.82rem;color:rgba(245,242,236,.7);}
    .stat-pill strong{color:var(--accent);font-weight:500;}

    .actions-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(240px,1fr));gap:1.2rem;max-width:700px;margin:0 auto;}
    .action-card{background:#fff;border-radius:var(--r-lg);padding:1.8rem 1.6rem;box-shadow:var(--shadow-card);cursor:pointer;transition:all var(--transition);text-decoration:none;display:block;border:1.5px solid transparent;position:relative;overflow:hidden;}
    .action-card::before{content:'';position:absolute;inset:0;background:linear-gradient(135deg,rgba(200,169,110,.04) 0%,transparent 60%);opacity:0;transition:opacity var(--transition);}
    .action-card:hover{box-shadow:var(--shadow-hover);transform:translateY(-4px);border-color:rgba(200,169,110,.25);}
    .action-card:hover::before{opacity:1;}
    .action-card.highlight{background:linear-gradient(135deg,#0f0f0f,#1c1c1c);border-color:rgba(200,169,110,.3);}
    .action-card.highlight .card-title-ac{color:var(--paper);}
    .action-card.highlight .card-desc-ac{color:rgba(245,242,236,.5);}
    .card-icon{width:44px;height:44px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:1.3rem;margin-bottom:1.1rem;}
    .icon-gold{background:rgba(200,169,110,.15);}
    .icon-dark{background:rgba(255,255,255,.08);}
    .card-title-ac{font-family:var(--ff-display);font-size:1.08rem;font-weight:700;color:var(--ink);margin-bottom:.35rem;}
    .card-desc-ac{font-size:.82rem;color:var(--muted);line-height:1.55;}
    .card-arrow{position:absolute;top:1.4rem;right:1.4rem;font-size:.9rem;color:var(--accent);opacity:0;transform:translateX(-4px);transition:all var(--transition);}
    .action-card:hover .card-arrow{opacity:1;transform:translateX(0);}

    .section-label{font-size:.73rem;font-weight:500;letter-spacing:.18em;text-transform:uppercase;color:var(--accent);}
    .section-title-sm{font-family:var(--ff-display);font-size:1.4rem;font-weight:900;}

    .pagina-row{background:#fff;border-radius:12px;padding:.9rem 1.3rem;margin-bottom:.6rem;box-shadow:var(--shadow-card);display:flex;align-items:center;justify-content:space-between;gap:1rem;transition:all var(--transition);border:1px solid transparent;}
    .pagina-row:hover{box-shadow:var(--shadow-hover);border-color:rgba(200,169,110,.15);}
    .pagina-title{font-family:var(--ff-display);font-size:.95rem;margin:0 0 .15rem;}
    .pagina-meta{font-size:.78rem;color:var(--muted);}
    .badge-estado{display:inline-flex;align-items:center;gap:.3rem;font-size:.7rem;font-weight:500;letter-spacing:.06em;text-transform:uppercase;border-radius:100px;padding:.22rem .7rem;white-space:nowrap;}
    .estado-pendiente{background:rgba(200,169,110,.15);color:#8a6a2e;}
    .estado-aprobado{background:rgba(45,106,79,.12);color:var(--accent2);}
    .estado-rechazado{background:rgba(185,28,28,.08);color:var(--danger);}

    .empty-state{text-align:center;padding:2rem 1rem;color:var(--muted);font-size:.87rem;}
    .empty-icon{font-size:2rem;opacity:.35;margin-bottom:.6rem;}

    footer{background:#080808;color:rgba(245,242,236,.5);padding:1.8rem 0;border-top:1px solid rgba(255,255,255,.06);margin-top:4rem;}
    .footer-brand{font-family:var(--ff-display);font-size:1rem;font-weight:700;color:var(--paper);}
    .footer-brand span{color:var(--accent);}
    footer p{font-size:.8rem;margin:0;}

    @media(max-width:576px){.actions-grid{grid-template-columns:1fr;}}
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container d-flex justify-content-between align-items-center gap-3">
    <a class="navbar-brand" href="principal.php" style="display:flex;align-items:center;gap:10px;">
      <img src="assets/logos/logo_tecnica.png" alt="EST" style="height:70px;width:auto;object-fit:contain;filter:brightness(0) invert(1);">
      <img src="assets/logos/logo_prog.png" alt="Prog" style="height:70px;width:auto;object-fit:contain;">
      <span style="width:1px;height:50px;background:rgba(255,255,255,0.2);display:inline-block;margin:0 6px;"></span>
      Vidriera<span>Web</span>
    </a>
    <div class="d-flex align-items-center gap-2 flex-wrap">
      <div class="user-badge d-none d-sm-flex">👤 <strong><?= $nombre ?></strong></div>
      <a href="back/cerrar_sesion.php" class="btn-nav btn-nav-danger">Salir</a>
    </div>
  </div>
</nav>

<div class="panel-hero">
  <div class="container hero-inner">
    <p class="hero-greeting">✦ Bienvenido de vuelta</p>
    <h1 class="hero-name"><?= $nombre ?></h1>
    <p class="hero-sub"><?= $email ?></p>
    <div class="hero-divider"></div>
    <div class="stats-row">
      <div class="stat-pill">🖥 Sistemas cargados: <strong id="statPaginas">—</strong></div>
    </div>
  </div>
</div>

<div class="container py-5">

  <div class="text-center mb-4">
    <span class="section-label">¿Qué querés hacer?</span>
  </div>

  <div class="actions-grid mb-5">
    <a href="carga_paginas.php" class="action-card highlight">
      <span class="card-arrow">→</span>
      <div class="card-icon icon-dark">🚀</div>
      <div class="card-title-ac">Cargar mi sistema</div>
      <div class="card-desc-ac">Subí tu proyecto como ZIP o enlazá una URL externa.</div>
    </a>
    <a href="#mis-paginas" class="action-card">
      <span class="card-arrow">→</span>
      <div class="card-icon icon-gold">📋</div>
      <div class="card-title-ac">Estado de mis páginas</div>
      <div class="card-desc-ac">Revisá si el administrador aprobó o rechazó tus sistemas.</div>
    </a>
  </div>

  <!-- MIS PÁGINAS -->
  <div id="mis-paginas">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <div>
        <div class="section-label">Revisión</div>
        <div class="section-title-sm">Mis sistemas</div>
      </div>
      <a href="carga_paginas.php" style="font-size:.82rem;color:var(--accent);text-decoration:none;">Cargar nuevo →</a>
    </div>
    <div id="listaPaginas">
      <p style="color:var(--muted);font-size:.87rem;">Cargando…</p>
    </div>
  </div>

</div>

<!-- ═══════════════════ FOOTER ═══════════════════ -->
<footer>
  <div class="container">
    <div class="row gy-4 align-items-center">

      <!-- Logos -->
      <div class="col-12 col-md-3 text-center text-md-start d-flex align-items-center gap-3">
        <img src="assets/logos/logo_tecnica.png" alt="EST" style="height:60px;width:auto;filter:brightness(0) invert(1);opacity:.85;">
        <img src="assets/logos/logo_prog.png" alt="Prog" style="height:60px;width:auto;opacity:.85;">
      </div>

      <!-- Info escuela -->
      <div class="col-12 col-md-6 text-center">
        <p class="footer-school-name">Escuela de Educación Técnica N°1</p>
        <p class="footer-school-sub">E.E.S.T N°1 — Santa Teresita</p>
        <div class="footer-info-grid">
          <span>📍 Calle 104 y 124, Santa Teresita</span>
          <span>📞 02246 - 423-529</span>
          <span>✉️ <a href="mailto:tecnica1lacosta@abc.gob.ar">tecnica1lacosta@abc.gob.ar</a></span>
          <span>🌐 <a href="https://www.tecnica1lacosta.edu.ar/" target="_blank">tecnica1lacosta.edu.ar</a></span>
        </div>
      </div>

      <!-- Brand + copy -->
      <div class="col-12 col-md-3 text-center text-md-end">
        <span class="footer-brand">Vidriera<span>Web</span></span>
        <p style="margin-top:.4rem;">© 2025 — Todos los derechos reservados</p>
      </div>

    </div>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
function esc(s){ return s ? String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;') : ''; }

const badgeClass = { pendiente:'estado-pendiente', aprobado:'estado-aprobado', rechazado:'estado-rechazado' };
const badgeLabel = { pendiente:'⏳ Pendiente', aprobado:'✔ Aprobado', rechazado:'✖ Rechazado' };

$.post("back/mis_paginas.php", {}, function(resp){
  try {
    let items = JSON.parse(resp);
    $("#statPaginas").text(items.length);
    if (!items.length) {
      $("#listaPaginas").html('<div class="empty-state"><div class="empty-icon">📂</div>Todavía no cargaste ningún sistema. <a href="carga_paginas.php" style="color:var(--accent);">Publicar ahora →</a></div>');
      return;
    }
    let html = items.map(p => `
      <div class="pagina-row">
        <div>
          <div class="pagina-title">${esc(p.titulo)}</div>
          <div class="pagina-meta">${esc(p.categoria)}</div>
        </div>
        <span class="badge-estado ${badgeClass[p.estado] || 'estado-pendiente'}">${badgeLabel[p.estado] || p.estado}</span>
      </div>`).join('');
    $("#listaPaginas").html(html);
  } catch(e) {
    $("#listaPaginas").html('<p style="color:var(--muted);font-size:.87rem;">Error al cargar.</p>');
  }
});
</script>
</body>
</html>