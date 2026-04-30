<?php
ini_set('session.cookie_path', '/');

session_start();
include("back/conexion.php");

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gestión de Solicitudes — VidreiraWeb</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root{--ink:#0f0f0f;--paper:#f5f2ec;--cream:#faf8f3;--accent:#c8a96e;--accent2:#2d6a4f;--muted:#7a7065;--border:rgba(15,15,15,.10);--ff-display:'Playfair Display',Georgia,serif;--ff-body:'DM Sans',sans-serif;--r-sm:6px;--r-lg:20px;--shadow-card:0 2px 16px rgba(0,0,0,.07);--shadow-hover:0 12px 40px rgba(0,0,0,.13);--transition:.28s cubic-bezier(.4,0,.2,1);}
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
    html{scroll-behavior:smooth;}
    body{font-family:var(--ff-body);font-weight:300;background:var(--cream);color:var(--ink);line-height:1.65;min-height:100vh;-webkit-font-smoothing:antialiased;}
    h1,h2,h3{font-family:var(--ff-display);line-height:1.15;}

    .navbar{background:rgba(15,15,15,.96)!important;backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,.06);padding:1rem 0;position:sticky;top:0;z-index:1000;}
    .navbar-brand{font-family:var(--ff-display);font-size:1.45rem;font-weight:900;color:var(--paper)!important;}
    .navbar-brand span{color:var(--accent);}
    .btn-nav{font-family:var(--ff-body);font-size:.84rem;font-weight:500;border-radius:100px;padding:.38rem 1.1rem;text-decoration:none;transition:all var(--transition);display:inline-flex;align-items:center;gap:.4rem;border:1px solid rgba(255,255,255,.25);color:var(--paper);}
    .btn-nav:hover{border-color:var(--accent);color:var(--accent);background:rgba(200,169,110,.08);}

    .section-label{display:inline-block;font-size:.75rem;font-weight:500;letter-spacing:.18em;text-transform:uppercase;color:var(--accent);margin-bottom:.6rem;}
    .section-title{font-family:var(--ff-display);font-size:clamp(1.9rem,4vw,2.8rem);font-weight:900;}
    .section-divider{width:48px;height:3px;background:var(--accent);border-radius:2px;margin:1.1rem auto;}

    /* STATS */
    .stats-bar{display:flex;gap:1.2rem;flex-wrap:wrap;margin-bottom:2rem;}
    .stat-card{background:#fff;border-radius:var(--r-lg);padding:1.1rem 1.5rem;box-shadow:var(--shadow-card);flex:1;min-width:130px;cursor:pointer;transition:all var(--transition);border:2px solid transparent;}
    .stat-card:hover,.stat-card.active{border-color:var(--accent);transform:translateY(-2px);}
    .stat-card strong{display:block;font-family:var(--ff-display);font-size:1.9rem;font-weight:700;color:var(--accent);}
    .stat-card small{font-size:.76rem;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;}

    /* FILTROS + BÚSQUEDA */
    .controls-bar{background:#fff;border-radius:var(--r-lg);padding:1.3rem 1.8rem;box-shadow:var(--shadow-card);margin-bottom:1.8rem;display:flex;gap:1rem;flex-wrap:wrap;align-items:flex-end;}
    .form-label-custom{display:block;font-size:.76rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin-bottom:.35rem;}
    .form-control-custom{background:var(--paper);border:1px solid var(--border);border-radius:var(--r-sm);color:var(--ink);font-family:var(--ff-body);font-size:.88rem;padding:.6rem .9rem;transition:all var(--transition);}
    .form-control-custom:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(200,169,110,.15);}

    /* TABLA */
    .table-wrap{background:#fff;border-radius:var(--r-lg);box-shadow:var(--shadow-card);overflow:hidden;}
    .table-wrap table{width:100%;border-collapse:collapse;font-size:.86rem;}
    .table-wrap thead tr{background:var(--ink);color:var(--paper);}
    .table-wrap thead th{font-family:var(--ff-body);font-weight:500;font-size:.73rem;letter-spacing:.12em;text-transform:uppercase;padding:.9rem 1.2rem;text-align:left;border:none;}
    .table-wrap tbody tr{border-bottom:1px solid var(--border);transition:background var(--transition);}
    .table-wrap tbody tr:last-child{border-bottom:none;}
    .table-wrap tbody tr:hover{background:rgba(200,169,110,.04);}
    .table-wrap tbody td{padding:.85rem 1.2rem;vertical-align:middle;}

    .badge-tipo{display:inline-block;font-size:.67rem;font-weight:500;letter-spacing:.07em;text-transform:uppercase;background:rgba(200,169,110,.12);color:#8a6a2e;border-radius:100px;padding:.16rem .6rem;}
    .badge-estado{display:inline-block;font-size:.67rem;font-weight:500;letter-spacing:.07em;text-transform:uppercase;border-radius:100px;padding:.16rem .6rem;}
    .badge-estado.pendiente{background:rgba(234,179,8,.12);color:#92400e;}
    .badge-estado.en_proceso{background:rgba(59,130,246,.1);color:#1d4ed8;}
    .badge-estado.completado{background:rgba(45,106,79,.1);color:var(--accent2);}
    .badge-estado.cancelado{background:rgba(185,28,28,.08);color:#b91c1c;}

    .btn-estado{font-family:var(--ff-body);font-size:.76rem;font-weight:500;border:none;border-radius:100px;padding:.28rem .85rem;cursor:pointer;transition:all var(--transition);}
    .btn-estado:hover{transform:translateY(-1px);}
    .sel-estado{font-family:var(--ff-body);font-size:.8rem;border:1px solid var(--border);border-radius:var(--r-sm);padding:.3rem .5rem;background:var(--paper);color:var(--ink);cursor:pointer;}

    /* DETALLE MODAL */
    .modal-content{background:#fff!important;border-radius:var(--r-lg)!important;border:none!important;box-shadow:var(--shadow-hover)!important;}
    .modal-header-custom{padding:1.8rem 2rem 1rem;border-bottom:1px solid var(--border);}
    .modal-header-custom h3{font-family:var(--ff-display);font-size:1.4rem;color:var(--ink);margin:0;}
    .modal-body-custom{padding:1.5rem 2rem 2rem;}
    .det-label{font-size:.74rem;font-weight:500;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:.2rem;}
    .det-val{font-size:.92rem;color:var(--ink);margin-bottom:1.1rem;}
    .det-val a{color:var(--accent);word-break:break-all;}

    footer{background:#080808;color:rgba(245,242,236,.55);padding:2rem 0;border-top:1px solid rgba(255,255,255,.06);margin-top:4rem;}
    .footer-brand{font-family:var(--ff-display);font-size:1.1rem;font-weight:700;color:var(--paper);}
    .footer-brand span{color:var(--accent);}
    footer p{font-size:.82rem;margin:0;}

    @media(max-width:768px){.table-wrap{overflow-x:auto;}}
  </style>
</head>
<body>

<nav class="navbar">
  <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
    <a class="navbar-brand" href="principal.php" style="display:flex;align-items:center;gap:10px;">
      <img src="assets/logos/logo_tecnica.png" alt="EST" style="height:70px;width:auto;object-fit:contain;filter:brightness(0) invert(1);">
      <img src="assets/logos/logo_prog.png" alt="Prog" style="height:70px;width:auto;object-fit:contain;">
      <span style="width:1px;height:50px;background:rgba(255,255,255,0.2);display:inline-block;margin:0 6px;"></span>
      Vidriera<span>Web</span>
    </a>
    <div class="d-flex gap-2 flex-wrap">
      <a href="lista.php" class="btn-nav">Usuarios</a>
      <a href="back/cerrar_sesion.php" class="btn-nav">Cerrar sesión</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="text-center mb-4">
    <span class="section-label">Administración</span>
    <h2 class="section-title">Solicitudes de Páginas</h2>
    <div class="section-divider"></div>
  </div>

  <?php

  $tots  = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS n FROM solicitudes"))['n'];
  $pend  = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS n FROM solicitudes WHERE estado='pendiente'"))['n'];
  $proc  = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS n FROM solicitudes WHERE estado='en_proceso'"))['n'];
  $comp  = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS n FROM solicitudes WHERE estado='completado'"))['n'];
  ?>

  <!-- STATS CLICKEABLES -->
  <div class="stats-bar">
    <div class="stat-card active" data-filter="all"><strong><?= $tots ?></strong><small>Total</small></div>
    <div class="stat-card" data-filter="pendiente"><strong><?= $pend ?></strong><small>Pendientes</small></div>
    <div class="stat-card" data-filter="en_proceso"><strong><?= $proc ?></strong><small>En proceso</small></div>
    <div class="stat-card" data-filter="completado"><strong><?= $comp ?></strong><small>Completadas</small></div>
  </div>

  <!-- CONTROLES -->
  <div class="controls-bar">
    <div>
      <label class="form-label-custom">Buscar</label>
      <input type="text" id="buscarTexto" class="form-control-custom" placeholder="Título, usuario, tipo…" style="width:220px">
    </div>
    <div>
      <label class="form-label-custom">Tipo</label>
      <select id="filtroTipo" class="form-control-custom">
        <option value="">Todos</option>
        <option>landing</option><option>ecommerce</option><option>portfolio</option>
        <option>sistema</option><option>blog</option><option>otro</option>
      </select>
    </div>
  </div>

  <!-- TABLA -->
  <div class="table-wrap">
    <table id="tablaSolicitudes">
      <thead>
        <tr>
          <th>#</th><th>Usuario</th><th>Proyecto</th><th>Tipo</th>
          <th>Presupuesto</th><th>Plazo</th><th>Fecha</th><th>Estado</th><th>Acción</th>
        </tr>
      </thead>
      <tbody>
      <?php

      $plazoLabel = ['sin_urgencia'=>'Sin urgencia','1_mes'=>'≤ 1 mes','2_semanas'=>'≤ 2 sem','urgente'=>'Urgente'];
      $q = "SELECT s.*, u.nombre AS usuario_nombre
            FROM solicitudes s
            JOIN usuarios u ON u.id = s.user_id
            ORDER BY s.id DESC";
      $res = mysqli_query($conexion, $q);
      if ($res && mysqli_num_rows($res) > 0):
        while ($row = mysqli_fetch_assoc($res)):
      ?>
        <tr data-estado="<?= $row['estado'] ?>" data-tipo="<?= $row['tipo'] ?>">
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['usuario_nombre']) ?></td>
          <td>
            <a href="#" class="ver-detalle" style="color:var(--ink);font-weight:500;text-decoration:none;"
               data-id="<?= $row['id'] ?>"
               data-titulo="<?= htmlspecialchars($row['titulo']) ?>"
               data-desc="<?= htmlspecialchars($row['descripcion']) ?>"
               data-ref="<?= htmlspecialchars($row['referencia']) ?>"
               data-notas="<?= htmlspecialchars($row['notas']) ?>"
               data-bs-toggle="modal" data-bs-target="#modalDetalle">
              <?= htmlspecialchars($row['titulo']) ?>
            </a>
          </td>
          <td><span class="badge-tipo"><?= $row['tipo'] ?></span></td>
          <td><?= $row['presupuesto'] > 0 ? '$'.number_format($row['presupuesto']) : '—' ?></td>
          <td><?= $plazoLabel[$row['plazo']] ?? $row['plazo'] ?></td>
          <td style="white-space:nowrap;font-size:.8rem;color:var(--muted)"><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
          <td><span class="badge-estado <?= $row['estado'] ?>"><?= ucfirst(str_replace('_',' ',$row['estado'])) ?></span></td>
          <td>
            <select class="sel-estado" data-id="<?= $row['id'] ?>">
              <option value="pendiente"   <?= $row['estado']==='pendiente'   ? 'selected':'' ?>>Pendiente</option>
              <option value="en_proceso"  <?= $row['estado']==='en_proceso'  ? 'selected':'' ?>>En proceso</option>
              <option value="completado"  <?= $row['estado']==='completado'  ? 'selected':'' ?>>Completado</option>
              <option value="cancelado"   <?= $row['estado']==='cancelado'   ? 'selected':'' ?>>Cancelado</option>
            </select>
          </td>
        </tr>
      <?php
 endwhile; else: ?>
        <tr><td colspan="9" style="text-align:center;padding:2rem;color:var(--muted)">No hay solicitudes todavía.</td></tr>
      <?php
 endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- MODAL DETALLE -->
<div class="modal fade" id="modalDetalle" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header-custom d-flex justify-content-between align-items-start">
        <div>
          <span class="section-label">Detalle</span>
          <h3 id="detTitulo"></h3>
        </div>
        <button type="button" data-bs-dismiss="modal" style="background:none;border:none;font-size:1.4rem;cursor:pointer;color:var(--muted);line-height:1">×</button>
      </div>
      <div class="modal-body-custom">
        <div class="det-label">Descripción</div>
        <div class="det-val" id="detDesc"></div>
        <div class="det-label">Referencia de estilo</div>
        <div class="det-val" id="detRef"></div>
        <div class="det-label">Notas adicionales</div>
        <div class="det-val" id="detNotas"></div>
      </div>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
let filtroEstado = "all";
let filtroTipo   = "";
let filtroBuscar = "";

function filtrarTabla() {
  $("#tablaSolicitudes tbody tr").each(function() {
    let est  = $(this).data("estado");
    let tipo = $(this).data("tipo");
    let txt  = $(this).text().toLowerCase();
    let ok = true;
    if (filtroEstado !== "all" && est !== filtroEstado) ok = false;
    if (filtroTipo   && tipo !== filtroTipo)             ok = false;
    if (filtroBuscar && !txt.includes(filtroBuscar))     ok = false;
    $(this).toggle(ok);
  });
}

// Stats clickeables
$(".stat-card").click(function() {
  $(".stat-card").removeClass("active");
  $(this).addClass("active");
  filtroEstado = $(this).data("filter");
  filtrarTabla();
});

// Filtros
let buscarTimer;
$("#buscarTexto").on("keyup", function() {
  filtroBuscar = $(this).val().toLowerCase();
  clearTimeout(buscarTimer);
  buscarTimer = setTimeout(filtrarTabla, 250);
});

$("#filtroTipo").on("change", function() {
  filtroTipo = $(this).val();
  filtrarTabla();
});

// Cambiar estado
$(document).on("change", ".sel-estado", function() {
  let id     = $(this).data("id");
  let estado = $(this).val();
  let $tr    = $(this).closest("tr");
  $.ajax({
    url: "back/cambiar_estado_solicitud.php",
    type: "POST",
    data: { id, estado },
    success: function() {
      $tr.data("estado", estado);
      $tr.find(".badge-estado")
         .attr("class", "badge-estado " + estado)
         .text(estado.charAt(0).toUpperCase() + estado.slice(1).replace("_"," "));
    }
  });
});

// Ver detalle
$(document).on("click", ".ver-detalle", function() {
  $("#detTitulo").text($(this).data("titulo"));
  $("#detDesc").text($(this).data("desc") || "—");
  let ref = $(this).data("ref");
  $("#detRef").html(ref ? '<a href="'+ref+'" target="_blank">'+ref+'</a>' : "—");
  $("#detNotas").text($(this).data("notas") || "—");
});
</script>
</body>
</html>