<?php
ini_set('session.cookie_path', '/');
session_start();
include("back/conexion.php");

if (!isset($_SESSION['user_id'])) {
    // Preservar params para después del login
    $qs = $_SERVER['QUERY_STRING'] ? '?' . $_SERVER['QUERY_STRING'] : '';
    $redirect = urlencode('panel_usuario.php' . $qs);
    header("Location: login.php?redirect=" . $redirect);
    exit();
}
// Solo usuarios/compradores
if ($_SESSION['rol'] !== 'usuario') {
    header("Location: login.php");
    exit();
}
$nombre = htmlspecialchars($_SESSION['nombre']);
$email  = htmlspecialchars($_SESSION['email'] ?? '');
// Sistema preseleccionado desde la vidriera
$pre_sistema_id     = intval($_GET['sistema_id'] ?? 0);
$pre_sistema_nombre = htmlspecialchars($_GET['sistema_nombre'] ?? '');
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mis Solicitudes — VidreiraWeb</title>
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
      --r-sm:6px; --r-md:12px; --r-lg:20px;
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
    .btn-nav-danger{border:1px solid rgba(255,80,80,.3);color:rgba(255,160,160,.8);}
    .btn-nav-danger:hover{border-color:#ff6060;color:#ff9090;background:rgba(255,80,80,.08);}
    .user-badge{font-size:.82rem;color:rgba(245,242,236,.55);display:flex;align-items:center;gap:.4rem;}
    .user-badge strong{color:var(--accent);}

    .panel-hero{background:linear-gradient(135deg,#0f0f0f 0%,#1a1a1a 60%,#1a120f 100%);padding:3.5rem 0 3rem;position:relative;overflow:hidden;}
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

    /* FORM NUEVA SOLICITUD */
    .form-card{background:#fff;border-radius:var(--r-lg);padding:2.2rem;box-shadow:var(--shadow-card);margin-bottom:2rem;}
    .form-card-title{font-family:var(--ff-display);font-size:1.3rem;font-weight:900;margin-bottom:1.4rem;display:flex;align-items:center;gap:.5rem;}
    .form-label-custom{display:block;font-size:.75rem;font-weight:500;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:.38rem;}
    .form-control-custom{width:100%;background:var(--paper);border:1px solid var(--border);border-radius:var(--r-sm);color:var(--ink);font-family:var(--ff-body);font-size:.9rem;padding:.7rem 1rem;transition:all var(--transition);margin-bottom:1.1rem;}
    .form-control-custom::placeholder{color:rgba(15,15,15,.3);}
    .form-control-custom:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(200,169,110,.15);background:#fff;}
    .form-control-custom.is-invalid{border-color:var(--danger);box-shadow:0 0 0 3px rgba(185,28,28,.1);}
    textarea.form-control-custom{resize:vertical;min-height:90px;}
    .btn-submit{font-family:var(--ff-body);font-size:.88rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;background:var(--ink);color:var(--paper);border:none;border-radius:var(--r-sm);padding:.78rem 2rem;cursor:pointer;transition:all var(--transition);}
    .btn-submit:hover{background:#222;transform:translateY(-1px);box-shadow:0 6px 20px rgba(0,0,0,.18);}
    .btn-submit:disabled{opacity:.5;cursor:not-allowed;transform:none;}
    .alert-custom{border-radius:var(--r-sm);padding:.7rem 1rem;font-size:.85rem;margin-top:.8rem;display:flex;align-items:center;gap:.5rem;}
    .alert-custom.success{background:rgba(45,106,79,.08);border:1px solid rgba(45,106,79,.2);color:var(--accent2);}
    .alert-custom.danger{background:rgba(185,28,28,.07);border:1px solid rgba(185,28,28,.18);color:var(--danger);}

    /* TIPO CHIPS */
    .tipo-chips{display:flex;gap:.5rem;flex-wrap:wrap;margin-bottom:1.1rem;}
    .tipo-chip{padding:.35rem .9rem;border-radius:100px;border:1px solid var(--border);font-size:.8rem;cursor:pointer;transition:all var(--transition);background:transparent;color:var(--muted);font-family:var(--ff-body);}
    .tipo-chip:hover{border-color:var(--ink);color:var(--ink);}
    .tipo-chip.selected{background:var(--ink);border-color:var(--ink);color:var(--paper);}

    /* LISTA SOLICITUDES */
    .section-label{font-size:.73rem;font-weight:500;letter-spacing:.18em;text-transform:uppercase;color:var(--accent);}
    .section-title-sm{font-family:var(--ff-display);font-size:1.4rem;font-weight:900;}
    .sol-row{background:#fff;border-radius:12px;padding:1rem 1.3rem;margin-bottom:.7rem;box-shadow:var(--shadow-card);transition:all var(--transition);border:1px solid transparent;}
    .sol-row:hover{box-shadow:var(--shadow-hover);border-color:rgba(200,169,110,.15);}
    .sol-top{display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;}
    .sol-title{font-family:var(--ff-display);font-size:.98rem;margin:0 0 .2rem;}
    .sol-meta{font-size:.78rem;color:var(--muted);}
    .badge-estado{display:inline-flex;align-items:center;gap:.3rem;font-size:.7rem;font-weight:500;letter-spacing:.06em;text-transform:uppercase;border-radius:100px;padding:.22rem .7rem;white-space:nowrap;}
    .estado-pendiente{background:rgba(200,169,110,.15);color:#8a6a2e;}
    .estado-en_proceso{background:rgba(59,130,246,.1);color:#1d4ed8;}
    .estado-completado{background:rgba(45,106,79,.12);color:var(--accent2);}
    .estado-cancelado{background:rgba(185,28,28,.08);color:var(--danger);}
    .badge-tipo{display:inline-block;font-size:.68rem;font-weight:500;letter-spacing:.07em;text-transform:uppercase;background:rgba(200,169,110,.12);color:#8a6a2e;border-radius:100px;padding:.15rem .55rem;margin-right:.3rem;}

    .empty-state{text-align:center;padding:2rem 1rem;color:var(--muted);font-size:.87rem;}
    .empty-icon{font-size:2rem;opacity:.35;margin-bottom:.6rem;}

    footer{background:#080808;color:rgba(245,242,236,.5);padding:1.8rem 0;border-top:1px solid rgba(255,255,255,.06);margin-top:4rem;}
    .footer-brand{font-family:var(--ff-display);font-size:1rem;font-weight:700;color:var(--paper);}
    .footer-brand span{color:var(--accent);}
    footer p{font-size:.8rem;margin:0;}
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
    <p class="hero-greeting">✦ Panel de comprador</p>
    <h1 class="hero-name"><?= $nombre ?></h1>
    <p class="hero-sub"><?= $email ?></p>
    <div class="hero-divider"></div>
    <div class="stats-row">
      <div class="stat-pill">📋 Solicitudes: <strong id="statSolicitudes">—</strong></div>
    </div>
  </div>
</div>

<div class="container py-5">

  <!-- NUEVA SOLICITUD -->
  <div class="form-card" id="nueva-solicitud">
    <div class="form-card-title">✏️ Nueva solicitud</div>

    <label class="form-label-custom">Tipo de proyecto</label>
    <input type="hidden" id="tipo" value="landing">
    <div class="tipo-chips">
      <button class="tipo-chip selected" data-val="landing">Landing page</button>
      <button class="tipo-chip" data-val="ecommerce">E-commerce</button>
      <button class="tipo-chip" data-val="sistema">Sistema</button>
      <button class="tipo-chip" data-val="portfolio">Portfolio</button>
      <button class="tipo-chip" data-val="otro">Otro</button>
    </div>

    <label class="form-label-custom">Nombre del proyecto *</label>
    <input type="text" id="titulo" class="form-control-custom" placeholder="Ej: Tienda online de ropa deportiva">

    <label class="form-label-custom">Descripción *</label>
    <textarea id="descripcion" class="form-control-custom" placeholder="Describí qué querés que haga, a quién va dirigido, qué secciones necesitás…"></textarea>

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label-custom">Referencia (URL, opcional)</label>
        <input type="url" id="referencia" class="form-control-custom" placeholder="https://pagina-que-me-gusta.com">
      </div>
      <div class="col-md-6">
        <label class="form-label-custom">Plazo</label>
        <select id="plazo" class="form-control-custom">
          <option value="sin_urgencia">Sin urgencia</option>
          <option value="1_mes">≤ 1 mes</option>
          <option value="2_semanas">≤ 2 semanas</option>
          <option value="urgente">Urgente</option>
        </select>
      </div>
      <div class="col-md-6">
        <label class="form-label-custom">Notas adicionales</label>
        <input type="text" id="notas" class="form-control-custom" placeholder="Cualquier detalle extra…">
      </div>
    </div>

    <button type="button" id="btnEnviar" class="btn-submit">Enviar solicitud</button>
    <div id="alertaSolicitud"></div>
  </div>

  <!-- MIS SOLICITUDES -->
  <div class="d-flex justify-content-between align-items-center mb-3">
    <div>
      <div class="section-label">Historial</div>
      <div class="section-title-sm">Mis solicitudes</div>
    </div>
  </div>
  <div id="listaSolicitudes">
    <p style="color:var(--muted);font-size:.87rem;">Cargando…</p>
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

/* TIPO CHIPS */
$(".tipo-chip").click(function(){
  $(".tipo-chip").removeClass("selected");
  $(this).addClass("selected");
  $("#tipo").val($(this).data("val"));
});

/* ENVIAR SOLICITUD */
$("#btnEnviar").click(function(){
  let titulo      = $("#titulo").val().trim();
  let descripcion = $("#descripcion").val().trim();
  if (!titulo)      { $("#titulo").addClass("is-invalid");      showAlerta("El nombre del proyecto es obligatorio.", "danger"); return; }
  if (!descripcion) { $("#descripcion").addClass("is-invalid"); showAlerta("La descripción es obligatoria.", "danger"); return; }

  let btn = $(this);
  btn.prop("disabled", true).text("Enviando…");

  $.ajax({
    url: "back/nueva_solicitud.php",
    type: "POST",
    data: {
      tipo:        $("#tipo").val(),
      titulo:      titulo,
      descripcion: descripcion,
      referencia:  $("#referencia").val().trim(),
      plazo:       $("#plazo").val(),
      notas:       $("#notas").val().trim()
    },
    success: function(resp){
      try {
        let R = JSON.parse(resp);
        if (R.error) {
          showAlerta(R.error, "danger");
        } else {
          showAlerta("✔ Solicitud enviada correctamente.", "success");
          $("#titulo, #descripcion, #referencia, #notas").val("");
          $("#plazo").val("sin_urgencia");
          $(".tipo-chip").removeClass("selected");
          $(".tipo-chip[data-val='landing']").addClass("selected");
          $("#tipo").val("landing");
          cargarSolicitudes();

// Pre-rellenar si viene desde "Solicitar este sistema"
<?php if ($pre_sistema_id): ?>
$(function(){
  $("#titulo").val("<?= $pre_sistema_nombre ?>");
  $("#descripcion").val("Quiero solicitar el sistema: <?= $pre_sistema_nombre ?>");
  // Scroll al formulario
  $("html,body").animate({scrollTop: $("#nueva-solicitud").offset().top - 80}, 500);
  // Resaltar el form
  $("#nueva-solicitud").css({"box-shadow":"0 0 0 3px rgba(200,169,110,.4)","transition":"box-shadow .3s"});
  setTimeout(()=>$("#nueva-solicitud").css("box-shadow",""), 2000);
});
<?php endif; ?>
        }
      } catch(e) { showAlerta("Solicitud enviada.", "success"); cargarSolicitudes();

// Pre-rellenar si viene desde "Solicitar este sistema"
<?php if ($pre_sistema_id): ?>
$(function(){
  $("#titulo").val("<?= $pre_sistema_nombre ?>");
  $("#descripcion").val("Quiero solicitar el sistema: <?= $pre_sistema_nombre ?>");
  // Scroll al formulario
  $("html,body").animate({scrollTop: $("#nueva-solicitud").offset().top - 80}, 500);
  // Resaltar el form
  $("#nueva-solicitud").css({"box-shadow":"0 0 0 3px rgba(200,169,110,.4)","transition":"box-shadow .3s"});
  setTimeout(()=>$("#nueva-solicitud").css("box-shadow",""), 2000);
});
<?php endif; ?> }
    },
    error: function(){ showAlerta("No se pudo conectar al servidor.", "danger"); },
    complete: function(){ btn.prop("disabled", false).text("Enviar solicitud"); }
  });
});

$(".form-control-custom").on("input", function(){ $(this).removeClass("is-invalid"); });

function showAlerta(msg, type){
  $("#alertaSolicitud").html('<div class="alert-custom '+type+'">'+msg+'</div>');
}

/* CARGAR SOLICITUDES */
const badgeClass = { pendiente:'estado-pendiente', en_proceso:'estado-en_proceso', completado:'estado-completado', cancelado:'estado-cancelado' };
const badgeLabel = { pendiente:'⏳ Pendiente', en_proceso:'🔧 En proceso', completado:'✔ Completado', cancelado:'✖ Cancelado' };

function cargarSolicitudes(){
  $.post("back/mis_solicitudes.php", {}, function(resp){
    try {
      let data = JSON.parse(resp);
      // Si devuelve error de sesión, redirigir al login
      if (data.error === "sin_sesion") {
        window.location.href = "login.php";
        return;
      }
      let items = Array.isArray(data) ? data : [];
      $("#statSolicitudes").text(items.length);
      if (!items.length){
        $("#listaSolicitudes").html('<div class="empty-state"><div class="empty-icon">📋</div>Todavía no enviaste ninguna solicitud.</div>');
        return;
      }
      let html = items.map(s => `
        <div class="sol-row">
          <div class="sol-top">
            <div>
              <div class="sol-title">${esc(s.titulo)}</div>
              <div class="sol-meta"><span class="badge-tipo">${esc(s.tipo)}</span>${esc(s.created_at)}</div>
            </div>
            <span class="badge-estado ${badgeClass[s.estado]||'estado-pendiente'}">${badgeLabel[s.estado]||s.estado}</span>
          </div>
        </div>`).join('');
      $("#listaSolicitudes").html(html);
    } catch(e){
      $("#listaSolicitudes").html('<p style="color:var(--muted);font-size:.87rem;">Error al cargar.</p>');
    }
  });
}

cargarSolicitudes();

// Pre-rellenar si viene desde "Solicitar este sistema"
<?php if ($pre_sistema_id): ?>
$(function(){
  $("#titulo").val("<?= $pre_sistema_nombre ?>");
  $("#descripcion").val("Quiero solicitar el sistema: <?= $pre_sistema_nombre ?>");
  // Scroll al formulario
  $("html,body").animate({scrollTop: $("#nueva-solicitud").offset().top - 80}, 500);
  // Resaltar el form
  $("#nueva-solicitud").css({"box-shadow":"0 0 0 3px rgba(200,169,110,.4)","transition":"box-shadow .3s"});
  setTimeout(()=>$("#nueva-solicitud").css("box-shadow",""), 2000);
});
<?php endif; ?>
</script>
</body>
</html>