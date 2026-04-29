<?php
ini_set('session.cookie_path', '/');

session_start();
include("back/conexion.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Solicitudes — VidreiraWeb</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root {
      --ink:#0f0f0f; --paper:#f5f2ec; --cream:#faf8f3;
      --accent:#c8a96e; --accent2:#2d6a4f; --muted:#7a7065;
      --border:rgba(15,15,15,.10);
      --ff-display:'Playfair Display',Georgia,serif;
      --ff-body:'DM Sans',sans-serif;
      --r-sm:6px; --r-md:12px; --r-lg:20px;
      --shadow-card:0 2px 16px rgba(0,0,0,.07),0 1px 4px rgba(0,0,0,.04);
      --shadow-hover:0 12px 40px rgba(0,0,0,.13),0 2px 8px rgba(0,0,0,.06);
      --transition:.28s cubic-bezier(.4,0,.2,1);
    }
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
    html{scroll-behavior:smooth;}
    body{font-family:var(--ff-body);font-weight:300;background:var(--cream);color:var(--ink);line-height:1.65;min-height:100vh;-webkit-font-smoothing:antialiased;}
    h1,h2,h3{font-family:var(--ff-display);line-height:1.15;}

    /* NAVBAR */
    .navbar{background:rgba(15,15,15,.96)!important;backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,.06);padding:1rem 0;position:sticky;top:0;z-index:1000;}
    .navbar-brand{font-family:var(--ff-display);font-size:1.45rem;font-weight:900;color:var(--paper)!important;}
    .navbar-brand span{color:var(--accent);}
    .btn-nav{font-family:var(--ff-body);font-size:.84rem;font-weight:500;border-radius:100px;padding:.38rem 1.1rem;text-decoration:none;transition:all var(--transition);display:inline-flex;align-items:center;gap:.4rem;}
    .btn-nav-outline{border:1px solid rgba(255,255,255,.25);color:var(--paper);}
    .btn-nav-outline:hover{border-color:var(--accent);color:var(--accent);background:rgba(200,169,110,.08);}
    .btn-nav-accent{background:var(--accent);color:var(--ink);border:1px solid var(--accent);}
    .btn-nav-accent:hover{background:#b8953e;transform:translateY(-1px);}
    .user-badge{font-size:.82rem;color:rgba(245,242,236,.6);display:flex;align-items:center;gap:.4rem;}
    .user-badge strong{color:var(--accent);}

    /* SECTION */
    .section-label{display:inline-block;font-size:.75rem;font-weight:500;letter-spacing:.18em;text-transform:uppercase;color:var(--accent);margin-bottom:.6rem;}
    .section-title{font-family:var(--ff-display);font-size:clamp(1.9rem,4vw,2.8rem);font-weight:900;}
    .section-divider{width:48px;height:3px;background:var(--accent);border-radius:2px;margin:1.1rem auto;}

    /* TABS */
    .tab-bar{display:flex;gap:.5rem;margin-bottom:2.5rem;border-bottom:2px solid var(--border);padding-bottom:0;}
    .tab-btn{font-family:var(--ff-body);font-size:.86rem;font-weight:500;letter-spacing:.05em;background:transparent;border:none;color:var(--muted);padding:.7rem 1.4rem;cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;transition:all var(--transition);}
    .tab-btn:hover{color:var(--ink);}
    .tab-btn.active{color:var(--ink);border-bottom-color:var(--accent);}
    .tab-panel{display:none;}
    .tab-panel.active{display:block;}

    /* FORM CARD */
    .form-card{background:#fff;border-radius:var(--r-lg);padding:2.5rem;box-shadow:var(--shadow-card);max-width:780px;margin:0 auto;}
    .form-label-custom{display:block;font-size:.78rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin-bottom:.4rem;}
    .form-control-custom{width:100%;background:var(--paper);border:1px solid var(--border);border-radius:var(--r-sm);color:var(--ink);font-family:var(--ff-body);font-size:.9rem;padding:.7rem 1rem;transition:all var(--transition);}
    .form-control-custom::placeholder{color:rgba(15,15,15,.35);}
    .form-control-custom:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(200,169,110,.15);background:#fff;}
    .form-control-custom.is-invalid{border-color:#b91c1c;box-shadow:0 0 0 3px rgba(185,28,28,.1);}
    textarea.form-control-custom{resize:vertical;min-height:100px;}
    .field-group{margin-bottom:1.3rem;}
    .form-divider{border:none;border-top:1px solid var(--border);margin:1.8rem 0;}

    /* Tipo chips */
    .tipo-chips{display:flex;gap:.5rem;flex-wrap:wrap;margin-top:.4rem;}
    .tipo-chip{padding:.38rem 1rem;border-radius:100px;border:1px solid var(--border);font-size:.82rem;cursor:pointer;transition:all var(--transition);background:transparent;color:var(--muted);font-family:var(--ff-body);}
    .tipo-chip:hover{border-color:var(--ink);color:var(--ink);}
    .tipo-chip.selected{background:var(--ink);border-color:var(--ink);color:var(--paper);}

    /* Presupuesto slider */
    .budget-wrap{position:relative;}
    .budget-val{font-family:var(--ff-display);font-size:1.6rem;font-weight:700;color:var(--accent);margin-bottom:.4rem;}
    input[type=range]{width:100%;accent-color:var(--accent);}

    /* SUBMIT */
    .btn-submit{width:100%;font-family:var(--ff-body);font-size:.9rem;font-weight:500;letter-spacing:.06em;text-transform:uppercase;background:var(--ink);color:var(--paper);border:none;border-radius:var(--r-sm);padding:.85rem;cursor:pointer;transition:all var(--transition);}
    .btn-submit:hover{background:#222;transform:translateY(-1px);box-shadow:0 6px 20px rgba(0,0,0,.18);}
    .btn-submit:disabled{opacity:.5;cursor:not-allowed;transform:none;}

    /* ALERTS */
    .alert-custom{border-radius:var(--r-sm);padding:.8rem 1.1rem;font-size:.87rem;margin-top:1rem;display:flex;align-items:center;gap:.6rem;}
    .alert-custom.success{background:rgba(45,106,79,.08);border:1px solid rgba(45,106,79,.2);color:var(--accent2);}
    .alert-custom.danger{background:rgba(185,28,28,.07);border:1px solid rgba(185,28,28,.18);color:#b91c1c;}

    /* LISTA DE SOLICITUDES */
    .solicitud-card{background:#fff;border-radius:var(--r-lg);padding:1.4rem 1.8rem;box-shadow:var(--shadow-card);margin-bottom:1rem;display:flex;align-items:flex-start;justify-content:space-between;gap:1.2rem;transition:all var(--transition);}
    .solicitud-card:hover{box-shadow:var(--shadow-hover);transform:translateX(4px);}
    .solicitud-info h6{font-family:var(--ff-display);font-size:1.05rem;margin:0 0 .25rem;}
    .solicitud-info p{font-size:.84rem;color:var(--muted);margin:0 0 .5rem;}
    .solicitud-meta{display:flex;gap:.5rem;flex-wrap:wrap;align-items:center;}
    .badge-tipo{display:inline-block;font-size:.68rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;background:rgba(200,169,110,.12);color:#8a6a2e;border-radius:100px;padding:.18rem .65rem;}
    .badge-estado{display:inline-block;font-size:.68rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;border-radius:100px;padding:.18rem .65rem;}
    .badge-estado.pendiente{background:rgba(234,179,8,.12);color:#92400e;}
    .badge-estado.en_proceso{background:rgba(59,130,246,.1);color:#1d4ed8;}
    .badge-estado.completado{background:rgba(45,106,79,.1);color:var(--accent2);}
    .badge-estado.cancelado{background:rgba(185,28,28,.08);color:#b91c1c;}
    .solicitud-fecha{font-size:.78rem;color:var(--muted);}
    .solicitud-presupuesto{font-family:var(--ff-display);font-size:1.1rem;font-weight:700;color:var(--accent);white-space:nowrap;}

    /* BTN cancelar solicitud */
    .btn-cancelar{font-family:var(--ff-body);font-size:.76rem;border:1px solid rgba(185,28,28,.25);color:#b91c1c;background:transparent;border-radius:100px;padding:.25rem .8rem;cursor:pointer;transition:all var(--transition);}
    .btn-cancelar:hover{background:#b91c1c;color:#fff;}

    /* EMPTY STATE */
    .empty-state{text-align:center;padding:3.5rem 1rem;color:var(--muted);}
    .empty-state .icon{font-size:3rem;margin-bottom:1rem;display:block;}
    .empty-state h5{font-family:var(--ff-display);font-size:1.3rem;color:var(--ink);margin-bottom:.4rem;}
    .empty-state p{font-size:.88rem;}

    footer{background:#080808;color:rgba(245,242,236,.55);padding:2rem 0;border-top:1px solid rgba(255,255,255,.06);margin-top:4rem;}
    .footer-brand{font-family:var(--ff-display);font-size:1.1rem;font-weight:700;color:var(--paper);}
    .footer-brand span{color:var(--accent);}
    footer p{font-size:.82rem;margin:0;}

    @keyframes fadeUp{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:translateY(0)}}
    .anim{animation:fadeUp .5s ease both;}

    @media(max-width:576px){.form-card{padding:1.5rem;} .solicitud-card{flex-direction:column;}}
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg">
  <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
    <a class="navbar-brand" href="principal.php">Vidriera<span>Web</span></a>
    <div class="d-flex align-items-center gap-3 flex-wrap">
      <div class="user-badge">👤 <strong><?= htmlspecialchars($_SESSION['nombre']) ?></strong></div>
      <a href="principal.php" class="btn-nav btn-nav-outline">← Inicio</a>
      <?php
 if ($_SESSION['rol'] === 'admin'): ?>
        <a href="lista.php" class="btn-nav btn-nav-outline">Panel admin</a>
      <?php
 endif; ?>
      <a href="back/cerrar_sesion.php" class="btn-nav btn-nav-outline">Cerrar sesión</a>
    </div>
  </div>
</nav>

<!-- CONTENIDO -->
<div class="container py-5">
  <div class="text-center mb-5 anim">
    <span class="section-label">Mi Panel</span>
    <h2 class="section-title">Solicitudes de Páginas</h2>
    <div class="section-divider"></div>
    <p style="color:var(--muted);max-width:480px;margin:0 auto;font-size:.9rem;">
      Pedí que te desarrollen una página web y hacé seguimiento de tus solicitudes.
    </p>
  </div>

  <!-- TABS -->
  <div class="tab-bar">
    <button class="tab-btn active" data-tab="nueva">✦ Nueva solicitud</button>
    <button class="tab-btn" data-tab="mis">Mis solicitudes <span id="badgeCount" style="background:var(--accent);color:var(--ink);border-radius:100px;font-size:.7rem;padding:.1rem .5rem;margin-left:.3rem;font-weight:600"></span></button>
  </div>

  <!-- TAB: NUEVA SOLICITUD -->
  <div class="tab-panel active" id="tab-nueva">
    <div class="form-card anim">

      <div class="field-group">
        <label class="form-label-custom">Tipo de página *</label>
        <input type="hidden" id="tipo" value="landing">
        <div class="tipo-chips">
          <button class="tipo-chip selected" data-val="landing">Landing page</button>
          <button class="tipo-chip" data-val="ecommerce">E-commerce</button>
          <button class="tipo-chip" data-val="portfolio">Portfolio</button>
          <button class="tipo-chip" data-val="sistema">Sistema / App</button>
          <button class="tipo-chip" data-val="blog">Blog</button>
          <button class="tipo-chip" data-val="otro">Otro</button>
        </div>
      </div>

      <div class="field-group">
        <label class="form-label-custom">Nombre del proyecto *</label>
        <input type="text" id="titulo" class="form-control-custom" placeholder="Ej: Tienda online de ropa deportiva">
      </div>

      <div class="field-group">
        <label class="form-label-custom">Descripción detallada *</label>
        <textarea id="descripcion" class="form-control-custom" rows="4" placeholder="Describí qué querés que haga la página, a quién va dirigida, qué secciones necesitás…"></textarea>
      </div>

      <div class="row g-3">
        <div class="col-md-6">
          <div class="field-group">
            <label class="form-label-custom">Referencia de estilo (URL opcional)</label>
            <input type="url" id="referencia" class="form-control-custom" placeholder="https://pagina-que-me-gusta.com">
          </div>
        </div>
        <div class="col-md-6">
          <div class="field-group">
            <label class="form-label-custom">Plazo estimado</label>
            <select id="plazo" class="form-control-custom">
              <option value="sin_urgencia">Sin urgencia</option>
              <option value="1_mes">Hasta 1 mes</option>
              <option value="2_semanas">Hasta 2 semanas</option>
              <option value="urgente">Urgente (menos de 1 semana)</option>
            </select>
          </div>
        </div>
      </div>

      <div class="field-group">
        <label class="form-label-custom">Presupuesto estimado (USD)</label>
        <div class="budget-val" id="budgetDisplay">$500</div>
        <input type="range" id="presupuesto" min="0" max="5000" step="50" value="500">
        <div style="display:flex;justify-content:space-between;font-size:.75rem;color:var(--muted);margin-top:.3rem">
          <span>$0 — Sin presupuesto definido</span><span>$5000+</span>
        </div>
      </div>

      <div class="field-group">
        <label class="form-label-custom">Notas adicionales</label>
        <textarea id="notas" class="form-control-custom" rows="2" placeholder="Cualquier detalle extra que quieras aclarar…"></textarea>
      </div>

      <hr class="form-divider">
      <button type="button" id="btnEnviar" class="btn-submit">Enviar solicitud</button>
      <div id="alertaSolicitud"></div>
    </div>
  </div>

  <!-- TAB: MIS SOLICITUDES -->
  <div class="tab-panel" id="tab-mis">
    <div id="listaSolicitudes" style="max-width:780px;margin:0 auto;">
      <div class="empty-state"><div class="spinner" style="width:28px;height:28px;border:2px solid var(--border);border-top-color:var(--accent);border-radius:50%;animation:spin .7s linear infinite;margin:0 auto 1rem"></div></div>
    </div>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
    <span class="footer-brand">Vidriera<span>Web</span></span>
    <p>© 2025 VidreiraWeb — Todos los derechos reservados</p>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<style>@keyframes spin{to{transform:rotate(360deg)}}</style>
<script>
// ── TABS ──
$(".tab-btn").click(function() {
  $(".tab-btn").removeClass("active");
  $(".tab-panel").removeClass("active");
  $(this).addClass("active");
  $("#tab-" + $(this).data("tab")).addClass("active");
  if ($(this).data("tab") === "mis") cargarSolicitudes();
});

// ── TIPO CHIPS ──
$(".tipo-chip").click(function() {
  $(".tipo-chip").removeClass("selected");
  $(this).addClass("selected");
  $("#tipo").val($(this).data("val"));
});

// ── PRESUPUESTO SLIDER ──
$("#presupuesto").on("input", function() {
  let val = parseInt($(this).val());
  $("#budgetDisplay").text(val === 0 ? "Sin definir" : "$" + val.toLocaleString());
});

// ── LIMPIAR ERRORES AL ESCRIBIR ──
$(".form-control-custom").on("input change", function() {
  $(this).removeClass("is-invalid");
  $("#alertaSolicitud").html("");
});

function showAlert(msg, type) {
  let icon = type === "success" ? "✔" : "✖";
  $("#alertaSolicitud").html('<div class="alert-custom ' + type + '">' + icon + ' ' + msg + '</div>');
}

// ── ENVIAR SOLICITUD ──
$("#btnEnviar").click(function() {
  let tipo        = $("#tipo").val();
  let titulo      = $("#titulo").val().trim();
  let descripcion = $("#descripcion").val().trim();
  let referencia  = $("#referencia").val().trim();
  let plazo       = $("#plazo").val();
  let presupuesto = $("#presupuesto").val();
  let notas       = $("#notas").val().trim();
  let valid = true;

  if (!titulo)      { $("#titulo").addClass("is-invalid");      valid = false; }
  if (!descripcion) { $("#descripcion").addClass("is-invalid"); valid = false; }
  if (!valid)       { showAlert("Completá los campos obligatorios (*).", "danger"); return; }

  $(this).prop("disabled", true).text("Enviando…");

  $.ajax({
    url: "back/nueva_solicitud.php",
    type: "POST",
    data: { tipo, titulo, descripcion, referencia, plazo, presupuesto, notas },
    success: function(resp) {
      try {
        let R = JSON.parse(resp);
        if (R.error) {
          showAlert(R.error, "danger");
        } else {
          showAlert("¡Solicitud enviada! Te contactaremos pronto.", "success");
          $("#titulo, #descripcion, #referencia, #notas").val("");
          $("#presupuesto").val(500);
          $("#budgetDisplay").text("$500");
          $(".tipo-chip").removeClass("selected");
          $(".tipo-chip[data-val='landing']").addClass("selected");
          $("#tipo").val("landing");
          cargarSolicitudes();
        }
      } catch(e) {
        showAlert("¡Solicitud enviada! Te contactaremos pronto.", "success");
      }
    },
    error: function() {
      showAlert("No se pudo conectar al servidor.", "danger");
    },
    complete: function() {
      $("#btnEnviar").prop("disabled", false).text("Enviar solicitud");
    }
  });
});

// ── CARGAR MIS SOLICITUDES ──
function cargarSolicitudes() {
  $.post("back/mis_solicitudes.php", {}, function(resp) {
    try {
      let items = JSON.parse(resp);
      $("#badgeCount").text(items.length || "");

      if (!items.length) {
        $("#listaSolicitudes").html(`
          <div class="empty-state">
            <span class="icon">📋</span>
            <h5>Sin solicitudes todavía</h5>
            <p>Hacé clic en "Nueva solicitud" para pedir tu primera página.</p>
          </div>`);
        return;
      }

      let estadoLabel = { pendiente:"Pendiente", en_proceso:"En proceso", completado:"Completado", cancelado:"Cancelado" };
      let plazoLabel  = { sin_urgencia:"Sin urgencia", "1_mes":"≤ 1 mes", "2_semanas":"≤ 2 semanas", urgente:"Urgente" };

      let html = items.map(item => `
        <div class="solicitud-card" id="sol-${item.id}">
          <div class="solicitud-info" style="flex:1">
            <h6>${item.titulo}</h6>
            <p>${item.descripcion.length > 120 ? item.descripcion.substring(0,120)+"…" : item.descripcion}</p>
            <div class="solicitud-meta">
              <span class="badge-tipo">${item.tipo}</span>
              <span class="badge-estado ${item.estado}">${estadoLabel[item.estado] || item.estado}</span>
              <span class="solicitud-fecha">📅 ${item.plazo ? (plazoLabel[item.plazo] || item.plazo) : ""}</span>
              <span class="solicitud-fecha">🕐 ${item.created_at}</span>
            </div>
          </div>
          <div style="display:flex;flex-direction:column;align-items:flex-end;gap:.6rem">
            <div class="solicitud-presupuesto">${parseInt(item.presupuesto) > 0 ? "$"+parseInt(item.presupuesto).toLocaleString() : "Sin definir"}</div>
            ${item.estado === "pendiente" ? `<button class="btn-cancelar" data-id="${item.id}">Cancelar</button>` : ""}
          </div>
        </div>`).join("");
      $("#listaSolicitudes").html(html);

    } catch(e) {
      $("#listaSolicitudes").html('<div class="empty-state"><h5>Error al cargar</h5><p>Intentá de nuevo.</p></div>');
    }
  }).fail(function() {
    $("#listaSolicitudes").html('<div class="empty-state"><span class="icon">📋</span><h5>Sin solicitudes todavía</h5><p>Hacé clic en "Nueva solicitud" para pedir tu primera página.</p></div>');
  });
}

// ── CANCELAR SOLICITUD ──
$(document).on("click", ".btn-cancelar", function() {
  let id = $(this).data("id");
  if (!confirm("¿Cancelar esta solicitud?")) return;
  $.ajax({
    url: "back/cancelar_solicitud.php",
    type: "POST",
    data: { id },
    success: function() { cargarSolicitudes(); }
  });
});

// Cargar al inicio para el badge
cargarSolicitudes();
</script>
</body>
</html>
