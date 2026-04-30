<?php include("back/conexion.php"); ?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>VidreiraWeb — Diseños Modernos y Profesionales</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    /* ─── TOKENS ─── */
    :root {
      --ink:     #0f0f0f;
      --paper:   #f5f2ec;
      --cream:   #faf8f3;
      --accent:  #c8a96e;
      --accent2: #2d6a4f;
      --muted:   #7a7065;
      --border:  rgba(15,15,15,.10);
      --ff-display: 'Playfair Display', Georgia, serif;
      --ff-body:    'DM Sans', sans-serif;
      --r-sm: 6px; --r-md: 12px; --r-lg: 20px;
      --shadow-card: 0 2px 16px rgba(0,0,0,.07), 0 1px 4px rgba(0,0,0,.04);
      --shadow-hover: 0 12px 40px rgba(0,0,0,.13), 0 2px 8px rgba(0,0,0,.06);
      --transition: .28s cubic-bezier(.4,0,.2,1);
    }
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    html { scroll-behavior: smooth; }
    body { font-family: var(--ff-body); font-weight: 300; background: var(--cream); color: var(--ink); line-height: 1.65; -webkit-font-smoothing: antialiased; }
    h1, h2, h3 { font-family: var(--ff-display); line-height: 1.15; }

    /* ─── NAVBAR ─── */
    .navbar { background: rgba(15,15,15,.96) !important; backdrop-filter: blur(12px); border-bottom: 1px solid rgba(255,255,255,.06); padding: 0.4rem 0; position: sticky; top: 0; z-index: 1000; }
    .navbar-brand { font-family: var(--ff-display); font-size: 1.45rem; font-weight: 900; letter-spacing: -.01em; color: var(--paper) !important; }
    .navbar-brand span { color: var(--accent); }
    .nav-link { font-family: var(--ff-body); font-weight: 400; font-size: .88rem; letter-spacing: .06em; text-transform: uppercase; color: rgba(245,242,236,.7) !important; transition: color var(--transition); padding: .4rem .8rem !important; }
    .nav-link:hover, .nav-link.active { color: var(--accent) !important; }
    .nav-search input { background: rgba(255,255,255,.08); border: 1px solid rgba(255,255,255,.12); border-radius: 100px; color: var(--paper); font-family: var(--ff-body); font-size: .85rem; padding: .4rem 1.1rem; width: 200px; transition: all var(--transition); }
    .nav-search input::placeholder { color: rgba(255,255,255,.35); }
    .nav-search input:focus { outline: none; background: rgba(255,255,255,.13); border-color: var(--accent); box-shadow: 0 0 0 3px rgba(200,169,110,.15); width: 240px; }
    .btn-nav-login { font-family: var(--ff-body); font-size: .84rem; font-weight: 500; letter-spacing: .04em; border: 1px solid rgba(255,255,255,.25); border-radius: 100px; color: var(--paper); padding: .38rem 1.1rem; text-decoration: none; transition: all var(--transition); }
    .btn-nav-login:hover { border-color: var(--accent); color: var(--accent); background: rgba(200,169,110,.08); }
    .btn-nav-register { font-family: var(--ff-body); font-size: .84rem; font-weight: 500; letter-spacing: .04em; background: var(--accent); border: 1px solid var(--accent); border-radius: 100px; color: var(--ink); padding: .38rem 1.2rem; text-decoration: none; transition: all var(--transition); }
    .btn-nav-register:hover { background: #b8953e; border-color: #b8953e; transform: translateY(-1px); box-shadow: 0 4px 14px rgba(200,169,110,.35); }

    /* ─── HERO ─── */
    #inicio { background: var(--ink); color: var(--paper); padding: 7rem 0 6rem; position: relative; overflow: hidden; }
    #inicio::before { content: ''; position: absolute; inset: 0; background: radial-gradient(ellipse 70% 60% at 80% 50%, rgba(200,169,110,.12) 0%, transparent 70%), radial-gradient(ellipse 40% 50% at 10% 80%, rgba(45,106,79,.1) 0%, transparent 60%); pointer-events: none; }
    #inicio::after { content: ''; position: absolute; inset: 0; background-image: linear-gradient(rgba(245,242,236,.03) 1px, transparent 1px), linear-gradient(90deg, rgba(245,242,236,.03) 1px, transparent 1px); background-size: 60px 60px; pointer-events: none; }
    .hero-eyebrow { display: inline-block; font-size: .78rem; font-weight: 500; letter-spacing: .16em; text-transform: uppercase; color: var(--accent); border: 1px solid rgba(200,169,110,.3); border-radius: 100px; padding: .3rem .9rem; margin-bottom: 1.5rem; }
    .hero-title { font-size: clamp(2.8rem, 6vw, 4.5rem); font-weight: 900; line-height: 1.08; margin-bottom: 1.25rem; }
    .hero-title em { font-style: italic; color: var(--accent); }
    .hero-sub { font-size: 1.1rem; color: rgba(245,242,236,.65); margin-bottom: 2.5rem; max-width: 440px; }
    .btn-hero-primary { display: inline-flex; align-items: center; gap: .5rem; font-family: var(--ff-body); font-size: .9rem; font-weight: 500; letter-spacing: .04em; background: var(--accent); color: var(--ink); border: none; border-radius: 100px; padding: .8rem 2rem; text-decoration: none; transition: all var(--transition); }
    .btn-hero-primary:hover { background: #b8953e; transform: translateY(-2px); box-shadow: 0 8px 28px rgba(200,169,110,.35); color: var(--ink); }
    .btn-hero-primary svg { transition: transform var(--transition); }
    .btn-hero-primary:hover svg { transform: translateX(3px); }
    .hero-img-wrap { position: relative; display: flex; justify-content: center; }
    .hero-img-wrap img { border-radius: var(--r-lg); box-shadow: 0 24px 80px rgba(0,0,0,.5); max-width: 100%; }
    .hero-badge { position: absolute; bottom: -18px; left: 10%; background: var(--paper); color: var(--ink); border-radius: var(--r-md); padding: .7rem 1.1rem; box-shadow: var(--shadow-hover); font-size: .82rem; font-weight: 500; display: flex; align-items: center; gap: .5rem; white-space: nowrap; }
    .hero-stats { display: flex; gap: 2.5rem; margin-top: 3rem; padding-top: 2rem; border-top: 1px solid rgba(245,242,236,.1); }
    .stat-item strong { display: block; font-family: var(--ff-display); font-size: 1.9rem; font-weight: 700; color: var(--accent); }
    .stat-item small { font-size: .8rem; color: rgba(245,242,236,.5); letter-spacing: .04em; text-transform: uppercase; }

    /* ─── SECTION TITLE ─── */
    .section-label { display: inline-block; font-size: .75rem; font-weight: 500; letter-spacing: .18em; text-transform: uppercase; color: var(--accent); margin-bottom: .6rem; }
    .section-title { font-size: clamp(1.9rem, 4vw, 2.8rem); font-weight: 900; }
    .section-divider { width: 48px; height: 3px; background: var(--accent); border-radius: 2px; margin: 1.1rem auto; }

    /* ─── FILTROS ─── */
    #plantillas { padding: 5rem 0; }
    .filter-bar { display: flex; flex-wrap: wrap; gap: .5rem; justify-content: center; margin-bottom: 2.5rem; }
    .filtro { font-family: var(--ff-body); font-size: .82rem; font-weight: 500; letter-spacing: .06em; text-transform: uppercase; border-radius: 100px; padding: .42rem 1.4rem; border: 1px solid var(--border); background: transparent; color: var(--muted); cursor: pointer; transition: all var(--transition); }
    .filtro:hover { border-color: var(--ink); color: var(--ink); background: rgba(15,15,15,.04); }
    .filtro.active { background: var(--ink); border-color: var(--ink); color: var(--paper); }

    /* ─── CARDS ─── */
    .plantilla-card { background: #fff; border-radius: var(--r-lg); overflow: hidden; box-shadow: var(--shadow-card); transition: all var(--transition); height: 100%; }
    .plantilla-card:hover { transform: translateY(-6px); box-shadow: var(--shadow-hover); }
    .plantilla-card img { width: 100%; aspect-ratio: 16/10; object-fit: cover; display: block; }
    .plantilla-card-body { padding: 1.2rem 1.4rem 1.4rem; }
    .plantilla-tag { display: inline-block; font-size: .7rem; font-weight: 500; letter-spacing: .1em; text-transform: uppercase; background: rgba(200,169,110,.12); color: #8a6a2e; border-radius: 100px; padding: .18rem .7rem; margin-bottom: .6rem; }
    .plantilla-card-body h5 { font-family: var(--ff-display); font-size: 1.1rem; margin-bottom: .35rem; }
    .plantilla-card-body p { font-size: .85rem; color: var(--muted); margin-bottom: 1rem; }
    .btn-card { display: inline-flex; align-items: center; gap: .35rem; font-family: var(--ff-body); font-size: .82rem; font-weight: 500; letter-spacing: .04em; border: 1px solid var(--ink); border-radius: 100px; color: var(--ink); background: transparent; padding: .38rem 1rem; text-decoration: none; transition: all var(--transition); cursor: pointer; }
    .btn-card:hover { background: var(--ink); color: var(--paper); }

    /* ─── SERVICIOS ─── */
    #servicios { background: var(--ink); color: var(--paper); padding: 5rem 0; }
    .service-card { background: rgba(255,255,255,.04); border: 1px solid rgba(255,255,255,.08); border-radius: var(--r-lg); padding: 2rem 1.5rem; text-align: center; transition: all var(--transition); }
    .service-card:hover { background: rgba(200,169,110,.08); border-color: rgba(200,169,110,.25); transform: translateY(-4px); }
    .service-icon { font-size: 2.2rem; margin-bottom: .9rem; display: block; }
    .service-card strong { font-family: var(--ff-body); font-size: .9rem; font-weight: 500; letter-spacing: .04em; color: var(--paper); }
    .service-card p { font-size: .8rem; color: rgba(245,242,236,.45); margin-top: .35rem; margin-bottom: 0; }

    /* ─── CONTACTO ─── */
    #contacto { padding: 5rem 0; }
    .contact-left h2 { font-size: clamp(2rem, 4vw, 3rem); margin-bottom: 1rem; }
    .contact-left p { color: var(--muted); margin-bottom: 2rem; max-width: 380px; }
    .contact-info-item { display: flex; align-items: center; gap: .8rem; margin-bottom: .9rem; font-size: .9rem; color: var(--muted); }
    .contact-info-icon { width: 36px; height: 36px; background: rgba(200,169,110,.12); border-radius: 8px; display: grid; place-items: center; font-size: 1rem; flex-shrink: 0; }
    .contact-form-wrap { background: #fff; border-radius: var(--r-lg); padding: 2.5rem; box-shadow: var(--shadow-card); }
    .form-label-custom { display: block; font-size: .78rem; font-weight: 500; letter-spacing: .08em; text-transform: uppercase; color: var(--muted); margin-bottom: .4rem; }
    .form-control-custom { width: 100%; background: var(--paper); border: 1px solid var(--border); border-radius: var(--r-sm); color: var(--ink); font-family: var(--ff-body); font-size: .9rem; padding: .7rem 1rem; transition: all var(--transition); margin-bottom: 1.1rem; }
    .form-control-custom::placeholder { color: rgba(15,15,15,.35); }
    .form-control-custom:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(200,169,110,.15); background: #fff; }
    textarea.form-control-custom { resize: vertical; min-height: 120px; }
    .btn-submit { width: 100%; font-family: var(--ff-body); font-size: .9rem; font-weight: 500; letter-spacing: .06em; text-transform: uppercase; background: var(--ink); color: var(--paper); border: none; border-radius: var(--r-sm); padding: .85rem; cursor: pointer; transition: all var(--transition); }
    .btn-submit:hover { background: #222; transform: translateY(-1px); box-shadow: 0 6px 20px rgba(0,0,0,.18); }
    .alert-custom { border-radius: var(--r-sm); padding: .7rem 1rem; font-size: .85rem; margin-top: .8rem; }
    .alert-custom.success { background: rgba(45,106,79,.08); border: 1px solid rgba(45,106,79,.2); color: var(--accent2); }
    .alert-custom.danger { background: rgba(185,28,28,.07); border: 1px solid rgba(185,28,28,.18); color: #b91c1c; }

    /* ─── FOOTER ─── */
    footer { background: #080808; color: rgba(245,242,236,.55); padding: 2.5rem 0 1.8rem; border-top: 1px solid rgba(255,255,255,.06); }
    .footer-brand { font-family: var(--ff-display); font-size: 1.1rem; font-weight: 700; color: var(--paper); display:block; }
    .footer-brand span { color: var(--accent); }
    footer p { font-size: .82rem; margin: 0; }
    .footer-school-name { font-family: var(--ff-display); font-size: 1rem; font-weight: 700; color: var(--paper); margin-bottom: .15rem; }
    .footer-school-sub { font-size: .78rem; color: var(--accent); letter-spacing: .08em; text-transform: uppercase; margin-bottom: .7rem; }
    .footer-info-grid { display: flex; flex-direction: column; gap: .25rem; font-size: .82rem; }
    .footer-info-grid a { color: rgba(245,242,236,.55); text-decoration: none; transition: color .25s; }
    .footer-info-grid a:hover { color: var(--accent); }
    .footer-links a { color: rgba(245,242,236,.45); text-decoration: none; font-size: .83rem; transition: color var(--transition); }
    .footer-links a:hover { color: var(--accent); }

    /* ─── SPINNER ─── */
    .spinner-wrap { display: flex; justify-content: center; padding: 3rem 0; }
    .spinner { width: 32px; height: 32px; border: 2px solid var(--border); border-top-color: var(--accent); border-radius: 50%; animation: spin .7s linear infinite; }
    @keyframes spin { to { transform: rotate(360deg); } }

    /* ─── ANIMATIONS ─── */
    @keyframes fadeUp { from { opacity: 0; transform: translateY(24px); } to { opacity: 1; transform: translateY(0); } }
    .anim { animation: fadeUp .6s ease both; }
    .anim-d1 { animation-delay: .1s; } .anim-d2 { animation-delay: .22s; }
    .anim-d3 { animation-delay: .34s; } .anim-d4 { animation-delay: .46s; }

    /* ─── EMPTY STATE ─── */
    .empty-state { text-align: center; padding: 3rem; color: var(--muted); }
    .empty-state p { font-size: .9rem; margin-top: .5rem; }

    @media (max-width: 768px) { .hero-stats { gap: 1.5rem; } .contact-form-wrap { padding: 1.6rem; } }
  </style>
</head>
<body>

<!-- ═══════════════════ NAVBAR ═══════════════════ -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="principal.php" style="display:flex;align-items:center;gap:10px;">
      <img src="assets/logos/logo_tecnica.png" alt="EST" style="height:70px;width:auto;object-fit:contain;filter:brightness(0) invert(1);">
      <img src="assets/logos/logo_prog.png" alt="Prog" style="height:70px;width:auto;object-fit:contain;">
      <span style="width:1px;height:50px;background:rgba(255,255,255,0.2);display:inline-block;margin:0 6px;"></span>
      Vidriera<span>Web</span>
    </a>
    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navContent">
      <ul class="navbar-nav me-auto gap-1">
        <li class="nav-item"><a class="nav-link active" href="#inicio">Inicio</a></li>
        <li class="nav-item"><a class="nav-link" href="#plantillas">Sistemas</a></li>
        <li class="nav-item"><a class="nav-link" href="#servicios">Servicios</a></li>
        <li class="nav-item"><a class="nav-link" href="#contacto">Contacto</a></li>
      </ul>
      <div class="d-flex align-items-center gap-3 flex-wrap">
        <div class="nav-search">
          <input type="text" id="inputBuscar" placeholder="Buscar sistemas…">
        </div>
        <a href="login.php" class="btn-nav-login">Ingresar</a>
        <a href="registro.php" class="btn-nav-register">Registrarse</a>
      </div>
    </div>
  </div>
</nav>

<!-- ═══════════════════ HERO ═══════════════════ -->
<section id="inicio">
  <div class="container position-relative">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <div class="hero-eyebrow anim">✦ Diseño & Desarrollo</div>
        <h1 class="hero-title anim anim-d1">
          Vidriera de<br><em>Páginas Web</em>
        </h1>
        <p class="hero-sub anim anim-d2">
          Sistemas y plantillas profesionales listas para usar. Rápidas, elegantes y completamente personalizables.
        </p>
        <div class="d-flex gap-3 flex-wrap anim anim-d3">
          <a href="#plantillas" class="btn-hero-primary">
            Ver Sistemas
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
          </a>
          <a href="solicitudes.php" class="btn-hero-primary" style="background:transparent;border:1px solid rgba(200,169,110,.4);color:var(--accent);">
            Pedir una página
          </a>
        </div>
        <div class="hero-stats anim anim-d4">
          <div class="stat-item"><strong>120+</strong><small>Sistemas</small></div>
          <div class="stat-item"><strong>3.4k</strong><small>Clientes</small></div>
          <div class="stat-item"><strong>98%</strong><small>Satisfacción</small></div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="hero-img-wrap anim anim-d2">
          <img src="https://images.unsplash.com/photo-1547658719-da2b51169166?w=600&q=80" alt="Web design preview">
          <div class="hero-badge"><span>🏆</span> Mejor valoradas del mercado</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ═══════════════════ PLANTILLAS / SISTEMAS ═══════════════════ -->
<section id="plantillas">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label">Trabajos</span>
      <h2 class="section-title">Nuestros Sistemas</h2>
      <div class="section-divider"></div>
    </div>

    <div class="filter-bar" id="filtros">
      <button class="filtro" data-cat="destacados">Destacados</button>
      <button class="filtro active" data-cat="alumnos">Todos los sistemas</button>
    </div>

    <div class="row g-4" id="gridPlantillas">
      <div class="spinner-wrap"><div class="spinner"></div></div>
    </div>
  </div>
</section>

<!-- ═══════════════════ SERVICIOS ═══════════════════ -->
<section id="servicios">
  <div class="container">
    <div class="text-center mb-5">
      <span class="section-label" style="color:var(--accent)">Lo que hacemos</span>
      <h2 class="section-title" style="color:var(--paper)">Nuestros Servicios</h2>
      <div class="section-divider" style="margin:1rem auto 0"></div>
    </div>
    <div class="row g-4">
      <div class="col-md-3 col-6"><div class="service-card"><span class="service-icon">🖥️</span><strong>Diseño Web</strong><p>Interfaces atractivas y funcionales</p></div></div>
      <div class="col-md-3 col-6"><div class="service-card"><span class="service-icon">💻</span><strong>Desarrollo</strong><p>Código limpio y escalable</p></div></div>
      <div class="col-md-3 col-6"><div class="service-card"><span class="service-icon">🌐</span><strong>Hosting</strong><p>Servidores rápidos y seguros</p></div></div>
      <div class="col-md-3 col-6"><div class="service-card"><span class="service-icon">💬</span><strong>Soporte</strong><p>Asistencia cuando la necesitás</p></div></div>
      <div class="col-md-3 col-6"><div class="service-card"><span class="service-icon">🎨</span><strong>Branding</strong><p>Identidad visual que impacta</p></div></div>
    </div>
  </div>
</section>

<!-- ═══════════════════ CONTACTO ═══════════════════ -->
<section id="contacto">
  <div class="container">
    <div class="row g-5 align-items-center">
      <div class="col-lg-5 contact-left">
        <span class="section-label">Escribinos</span>
        <h2>Hablemos de<br>tu proyecto</h2>
        <div class="section-divider" style="margin:1rem 0"></div>
        <p>Completá el formulario y te respondemos dentro de las 24 hs.</p>
        <div class="contact-info-item"><div class="contact-info-icon">📧</div> hola@vidreiraweb.com</div>
        <div class="contact-info-item"><div class="contact-info-icon">📍</div> Buenos Aires, Argentina</div>
        <div class="contact-info-item"><div class="contact-info-icon">🕐</div> Lun – Vie, 9:00 – 18:00</div>
      </div>
      <div class="col-lg-7">
        <div class="contact-form-wrap">
          <label class="form-label-custom">Nombre</label>
          <input type="text" id="contactoNombre" class="form-control-custom" placeholder="Tu nombre completo">
          <label class="form-label-custom">Email</label>
          <input type="email" id="contactoEmail" class="form-control-custom" placeholder="tu@email.com">
          <label class="form-label-custom">Mensaje</label>
          <textarea id="contactoMensaje" class="form-control-custom" placeholder="Contanos sobre tu proyecto…"></textarea>
          <button class="btn-submit" id="btnContacto">Enviar mensaje</button>
          <div id="mensajeContacto"></div>
        </div>
      </div>
    </div>
  </div>
</section>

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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
let catActiva = "alumnos";

// Datos de ejemplo hasta que exista el backend real
const sistemasEjemplo = {
  destacados: [
    { titulo: "Sistema de Turnos", desc: "Gestión de turnos online con panel admin.", tag: "Destacado", img: "https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=400&q=70" },
    { titulo: "E-Commerce", desc: "Tienda online completa con carrito y pagos.", tag: "Destacado", img: "https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?w=400&q=70" },
    { titulo: "Portfolio Profesional", desc: "Vidriera personal para mostrar tus trabajos.", tag: "Destacado", img: "https://images.unsplash.com/photo-1559028012-481c04fa702d?w=400&q=70" },
  ],
  alumnos: [
    { titulo: "Blog Personal", desc: "Sistema de publicación de artículos.", tag: "Sistema", img: "https://images.unsplash.com/photo-1499750310107-5fef28a66643?w=400&q=70" },
    { titulo: "Gestor de Recetas", desc: "Cargá y administrá recetas fácilmente.", tag: "Sistema", img: "https://images.unsplash.com/photo-1466637574441-749b8f19452f?w=400&q=70" },
    { titulo: "Landing Page", desc: "Página de presentación para tu negocio.", tag: "Sistema", img: "https://images.unsplash.com/photo-1558655146-9f40138edfeb?w=400&q=70" },
  ]
};

function renderCards(items) {
  if (!items || items.length === 0) {
    return '<div class="col-12"><div class="empty-state"><strong>Sin resultados</strong><p>No se encontraron sistemas para mostrar.</p></div></div>';
  }
  return items.map(item => `
    <div class="col-md-4">
      <div class="plantilla-card">
        <img src="${item.img}" alt="${item.titulo}">
        <div class="plantilla-card-body">
          <span class="plantilla-tag">${item.tag}</span>
          <h5>${item.titulo}</h5>
          <p>${item.desc}</p>
          <a href="login.php" class="btn-card">Ver sistema →</a>
        </div>
      </div>
    </div>
  `).join('');
}

function cargarPlantillas(query) {
  $("#gridPlantillas").html('<div class="spinner-wrap"><div class="spinner"></div></div>');
  // Intentar backend, fallback a datos locales
  $.post("back/filtrar_plantillas.php", { categoria: catActiva, q: query || "" }, function(data) {
    $("#gridPlantillas").html(data || renderCards(sistemasEjemplo[catActiva]));
  }).fail(function() {
    // Backend no disponible: usar datos de ejemplo
    let items = sistemasEjemplo[catActiva];
    if (query) {
      items = [...sistemasEjemplo.destacados, ...sistemasEjemplo.alumnos]
        .filter(i => i.titulo.toLowerCase().includes(query.toLowerCase()));
    }
    setTimeout(() => $("#gridPlantillas").html(renderCards(items)), 400);
  });
}

$(".filtro").click(function() {
  $(".filtro").removeClass("active");
  $(this).addClass("active");
  catActiva = $(this).data("cat");
  cargarPlantillas();
});

let buscarTimer;
$("#inputBuscar").on("keyup", function() {
  let q = $(this).val().trim();
  clearTimeout(buscarTimer);
  buscarTimer = setTimeout(() => cargarPlantillas(q), 300);
});

$("#btnContacto").click(function() {
  let nombre  = $("#contactoNombre").val().trim();
  let email   = $("#contactoEmail").val().trim();
  let mensaje = $("#contactoMensaje").val().trim();
  if (!nombre || !email || !mensaje) {
    $("#mensajeContacto").html("<div class='alert-custom danger'>Completá todos los campos.</div>");
    return;
  }
  $.post("back/contacto.php", { nombre, email, mensaje }, function(res) {
    try {
      res = JSON.parse(res);
      if (res.error) {
        $("#mensajeContacto").html("<div class='alert-custom danger'>" + res.error + "</div>");
      } else {
        $("#mensajeContacto").html("<div class='alert-custom success'>✔ Mensaje enviado. Te respondemos pronto.</div>");
        $("#contactoNombre, #contactoEmail, #contactoMensaje").val("");
      }
    } catch(e) {
      $("#mensajeContacto").html("<div class='alert-custom success'>✔ Mensaje enviado. Te respondemos pronto.</div>");
    }
  }).fail(function() {
    $("#mensajeContacto").html("<div class='alert-custom danger'>Error al enviar. Intentá de nuevo.</div>");
  });
});

cargarPlantillas();
</script>
</body>
</html>