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
  <title>Panel Admin — VidreiraWeb</title>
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
    h1,h2,h3{font-family:var(--ff-display);line-height:1.15;}

    .navbar{background:rgba(15,15,15,.96)!important;backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,.06);padding:.6rem 0;position:sticky;top:0;z-index:1000;}
    .navbar-brand{font-family:var(--ff-display);font-size:1.45rem;font-weight:900;color:var(--paper)!important;text-decoration:none;display:flex;align-items:center;gap:10px;}
    .navbar-brand span{color:var(--accent);}
    .btn-nav{font-family:var(--ff-body);font-size:.84rem;font-weight:500;border-radius:100px;padding:.38rem 1.1rem;text-decoration:none;transition:all var(--transition);display:inline-flex;align-items:center;gap:.4rem;}
    .btn-nav-outline{border:1px solid rgba(255,255,255,.25);color:var(--paper);}
    .btn-nav-outline:hover{border-color:var(--accent);color:var(--accent);background:rgba(200,169,110,.08);}
    .btn-nav-accent{background:var(--accent);color:var(--ink);border:1px solid var(--accent);}
    .btn-nav-accent:hover{background:#b8953e;transform:translateY(-1px);}
    .btn-nav-danger{border:1px solid rgba(255,80,80,.3);color:rgba(255,160,160,.8);}
    .btn-nav-danger:hover{border-color:#ff6060;color:#ff9090;background:rgba(255,80,80,.08);}

    /* TABS */
    .admin-tabs{display:flex;gap:0;border-bottom:2px solid var(--border);margin-bottom:2rem;}
    .tab-btn{font-family:var(--ff-body);font-size:.86rem;font-weight:500;background:transparent;border:none;color:var(--muted);padding:.7rem 1.5rem;cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;transition:all var(--transition);}
    .tab-btn:hover{color:var(--ink);}
    .tab-btn.active{color:var(--ink);border-bottom-color:var(--accent);}
    .tab-panel{display:none;}
    .tab-panel.active{display:block;}

    .section-label{display:inline-block;font-size:.75rem;font-weight:500;letter-spacing:.18em;text-transform:uppercase;color:var(--accent);margin-bottom:.6rem;}
    .section-title{font-size:clamp(1.9rem,4vw,2.8rem);font-weight:900;}
    .section-divider{width:48px;height:3px;background:var(--accent);border-radius:2px;margin:1.1rem auto;}

    /* STATS */
    .stats-bar{display:flex;gap:1.2rem;flex-wrap:wrap;margin-bottom:2rem;}
    .stat-card{background:#fff;border-radius:var(--r-lg);padding:1.1rem 1.5rem;box-shadow:var(--shadow-card);flex:1;min-width:130px;}
    .stat-card strong{display:block;font-family:var(--ff-display);font-size:1.9rem;font-weight:700;color:var(--accent);}
    .stat-card small{font-size:.76rem;color:var(--muted);text-transform:uppercase;letter-spacing:.06em;}

    /* SEARCH */
    .search-wrap{background:#fff;border-radius:var(--r-lg);padding:1.3rem 1.8rem;box-shadow:var(--shadow-card);margin-bottom:1.8rem;display:flex;gap:1rem;flex-wrap:wrap;align-items:flex-end;}
    .search-group{flex:1;min-width:180px;}
    .form-label-custom{display:block;font-size:.76rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin-bottom:.35rem;}
    .form-control-custom{width:100%;background:var(--paper);border:1px solid var(--border);border-radius:var(--r-sm);color:var(--ink);font-family:var(--ff-body);font-size:.88rem;padding:.65rem .9rem;transition:all var(--transition);}
    .form-control-custom:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(200,169,110,.15);}
    .btn-buscar{font-family:var(--ff-body);font-size:.88rem;font-weight:500;background:var(--ink);color:var(--paper);border:none;border-radius:var(--r-sm);padding:.7rem 1.6rem;cursor:pointer;transition:all var(--transition);white-space:nowrap;}
    .btn-buscar:hover{background:#222;transform:translateY(-1px);}

    /* TABLA USUARIOS */
    .table-wrap{background:#fff;border-radius:var(--r-lg);box-shadow:var(--shadow-card);overflow:hidden;}
    .table-wrap table{width:100%;border-collapse:collapse;font-size:.86rem;}
    .table-wrap thead tr{background:var(--ink);color:var(--paper);}
    .table-wrap thead th{font-family:var(--ff-body);font-weight:500;font-size:.73rem;letter-spacing:.12em;text-transform:uppercase;padding:.9rem 1.2rem;text-align:left;border:none;}
    .table-wrap tbody tr{border-bottom:1px solid var(--border);transition:background var(--transition);}
    .table-wrap tbody tr:last-child{border-bottom:none;}
    .table-wrap tbody tr:hover{background:rgba(200,169,110,.04);}
    .table-wrap tbody td{padding:.85rem 1.2rem;vertical-align:middle;}
    .badge-rol{display:inline-block;font-size:.7rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;background:rgba(200,169,110,.12);color:#8a6a2e;border-radius:100px;padding:.2rem .75rem;}
    .badge-rol.admin{background:rgba(45,106,79,.1);color:var(--accent2);}
    .badge-rol.usuario{background:rgba(59,130,246,.1);color:#1d4ed8;}
    .pass-mask{font-family:monospace;color:var(--muted);letter-spacing:.1em;}
    .btn-table{display:inline-flex;align-items:center;font-family:var(--ff-body);font-size:.78rem;font-weight:500;padding:.3rem .85rem;border-radius:100px;border:1px solid var(--border);background:transparent;cursor:pointer;transition:all var(--transition);text-decoration:none;color:var(--ink);}
    .btn-table:hover{border-color:var(--ink);background:var(--ink);color:var(--paper);}
    .btn-table.danger:hover{border-color:#b91c1c;background:#b91c1c;color:#fff;}

    /* TABLA PÁGINAS */
    .paginas-grid{display:flex;flex-direction:column;gap:.7rem;}
    .pagina-card{background:#fff;border-radius:12px;padding:1rem 1.4rem;box-shadow:var(--shadow-card);display:flex;align-items:center;justify-content:space-between;gap:1rem;border:1px solid transparent;transition:all var(--transition);}
    .pagina-card:hover{box-shadow:var(--shadow-hover);border-color:rgba(200,169,110,.15);}
    .pagina-info h6{font-family:var(--ff-display);font-size:.95rem;margin:0 0 .2rem;}
    .pagina-info small{font-size:.78rem;color:var(--muted);}
    .badge-estado-pag{display:inline-flex;align-items:center;font-size:.68rem;font-weight:500;letter-spacing:.07em;text-transform:uppercase;border-radius:100px;padding:.2rem .65rem;}
    .est-pendiente{background:rgba(200,169,110,.15);color:#8a6a2e;}
    .est-aprobado{background:rgba(45,106,79,.12);color:var(--accent2);}
    .est-rechazado{background:rgba(185,28,28,.08);color:var(--danger);}
    .pagina-actions{display:flex;gap:.5rem;flex-shrink:0;flex-wrap:wrap;}
    .btn-aprobar{font-family:var(--ff-body);font-size:.78rem;font-weight:500;background:rgba(45,106,79,.1);color:var(--accent2);border:1px solid rgba(45,106,79,.2);border-radius:100px;padding:.3rem .9rem;cursor:pointer;transition:all var(--transition);}
    .btn-aprobar:hover{background:rgba(45,106,79,.2);}
    .btn-rechazar{font-family:var(--ff-body);font-size:.78rem;font-weight:500;background:rgba(185,28,28,.07);color:var(--danger);border:1px solid rgba(185,28,28,.15);border-radius:100px;padding:.3rem .9rem;cursor:pointer;transition:all var(--transition);}
    .btn-rechazar:hover{background:rgba(185,28,28,.15);}
    .btn-ver-pag{font-family:var(--ff-body);font-size:.78rem;font-weight:500;background:rgba(200,169,110,.1);color:#8a6a2e;border:1px solid rgba(200,169,110,.2);border-radius:100px;padding:.3rem .9rem;cursor:pointer;transition:all var(--transition);text-decoration:none;}
    .btn-ver-pag:hover{background:rgba(200,169,110,.2);}

    .empty-state{text-align:center;padding:2.5rem 1rem;color:var(--muted);font-size:.87rem;}
    .empty-icon{font-size:2rem;opacity:.35;margin-bottom:.6rem;}

    /* MODAL */
    .modal-content{background:var(--ink)!important;color:var(--paper)!important;border-radius:var(--r-lg)!important;border:1px solid rgba(255,255,255,.08)!important;}
    .modal-header-custom{padding:1.8rem 2rem 1rem;border-bottom:1px solid rgba(255,255,255,.08);}
    .modal-header-custom h3{font-family:var(--ff-display);font-size:1.4rem;color:var(--paper);margin:0;}
    .modal-header-custom .section-label{display:block;margin-bottom:.3rem;}
    .modal-body-custom{padding:1.5rem 2rem 2rem;}
    #modalBody .form-label-custom{color:rgba(245,242,236,.55);}
    #modalBody .form-control-custom{background:rgba(255,255,255,.07);border-color:rgba(255,255,255,.12);color:var(--paper);}
    #modalBody .form-control-custom:focus{background:rgba(255,255,255,.1);border-color:var(--accent);}
    .btn-modal-save{width:100%;font-family:var(--ff-body);font-size:.88rem;font-weight:500;letter-spacing:.06em;text-transform:uppercase;background:var(--accent);color:var(--ink);border:none;border-radius:var(--r-sm);padding:.85rem;cursor:pointer;transition:all var(--transition);margin-top:.5rem;}
    .btn-modal-save:hover{background:#b8953e;transform:translateY(-1px);}
    .alert-modal{border-radius:var(--r-sm);padding:.7rem 1rem;font-size:.85rem;margin-top:.8rem;}
    .alert-modal.danger{background:rgba(185,28,28,.15);border:1px solid rgba(185,28,28,.3);color:#fca5a5;}
    .alert-modal.success{background:rgba(45,106,79,.15);border:1px solid rgba(45,106,79,.3);color:#6ee7b7;}

    footer{background:#080808;color:rgba(245,242,236,.55);padding:1.8rem 0;border-top:1px solid rgba(255,255,255,.06);margin-top:4rem;}
    .footer-brand{font-family:var(--ff-display);font-size:1.1rem;font-weight:700;color:var(--paper);display:block;}
    .footer-brand span{color:var(--accent);}
    footer p{font-size:.8rem;margin:0;}
    .footer-school-name{font-family:var(--ff-display);font-size:1rem;font-weight:700;color:var(--paper);margin-bottom:.15rem;}
    .footer-school-sub{font-size:.78rem;color:var(--accent);letter-spacing:.08em;text-transform:uppercase;margin-bottom:.7rem;}
    .footer-info-grid{display:flex;flex-direction:column;gap:.25rem;font-size:.82rem;}
    .footer-info-grid a{color:rgba(245,242,236,.55);text-decoration:none;transition:color .25s;}
    .footer-info-grid a:hover{color:var(--accent);}

    @media(max-width:768px){.table-wrap{overflow-x:auto;}}
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container d-flex justify-content-between align-items-center gap-3">
    <a class="navbar-brand" href="principal.php">
      <img src="assets/logos/logo_tecnica.png" alt="EST" style="height:70px;width:auto;object-fit:contain;filter:brightness(0) invert(1);">
      <img src="assets/logos/logo_prog.png" alt="Prog" style="height:70px;width:auto;object-fit:contain;">
      <span style="width:1px;height:50px;background:rgba(255,255,255,0.2);display:inline-block;margin:0 6px;"></span>
      Vidriera<span>Web</span>
    </a>
    <div class="d-flex gap-2 flex-wrap align-items-center">
      <a href="admin_solicitudes.php" class="btn-nav btn-nav-outline">📋 Solicitudes</a>
      <a href="registro.php" class="btn-nav btn-nav-accent">+ Nuevo usuario</a>
      <a href="back/cerrar_sesion.php" class="btn-nav btn-nav-danger">Salir</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="text-center mb-4">
    <span class="section-label">Administración</span>
    <h2 class="section-title">Panel de Admin</h2>
    <div class="section-divider"></div>
  </div>

  <!-- TABS -->
  <div class="admin-tabs">
    <button class="tab-btn active" onclick="switchTab('usuarios', this)">👥 Usuarios</button>
    <button class="tab-btn" onclick="switchTab('paginas', this)">🖥 Páginas de alumnos</button>
  </div>

  <!-- TAB: USUARIOS -->
  <div class="tab-panel active" id="tab-usuarios">
    <?php

    $total   = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS n FROM usuarios"))['n'];
    $admins  = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS n FROM usuarios WHERE rol='admin'"))['n'];
    $alumnos = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS n FROM usuarios WHERE rol='alumno'"))['n'];
    $compradores = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS n FROM usuarios WHERE rol='usuario'"))['n'];
    ?>
    <div class="stats-bar">
      <div class="stat-card"><strong><?= $total ?></strong><small>Total usuarios</small></div>
      <div class="stat-card"><strong><?= $admins ?></strong><small>Administradores</small></div>
      <div class="stat-card"><strong><?= $alumnos ?></strong><small>Alumnos</small></div>
      <div class="stat-card"><strong><?= $compradores ?></strong><small>Compradores</small></div>
    </div>

    <div class="search-wrap">
      <div class="search-group">
        <label class="form-label-custom">Buscar por ID</label>
        <input type="number" id="idBuscar" class="form-control-custom" placeholder="ID del usuario">
      </div>
      <div class="search-group">
        <label class="form-label-custom">Buscar por nombre / email</label>
        <input type="text" id="textoBuscar" class="form-control-custom" placeholder="Nombre o email…">
      </div>
      <button id="btnBuscar" class="btn-buscar" data-bs-toggle="modal" data-bs-target="#modalEditar">Editar usuario</button>
    </div>

    <div class="table-wrap">
      <table id="tablaUsuarios">
        <thead>
          <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Contraseña</th><th>Rol</th><th>Acciones</th></tr>
        </thead>
        <tbody>
          <?php

          $resultado = mysqli_query($conexion, "SELECT * FROM usuarios ORDER BY id");
          if ($resultado && $resultado->num_rows > 0):
            while ($fila = mysqli_fetch_assoc($resultado)):
          ?>
          <tr>
            <td><?= htmlspecialchars($fila['id']) ?></td>
            <td><?= htmlspecialchars($fila['nombre']) ?></td>
            <td><?= htmlspecialchars($fila['email']) ?></td>
            <td><span class="pass-mask">••••••••</span></td>
            <td><span class="badge-rol <?= $fila['rol'] ?>"><?= htmlspecialchars($fila['rol']) ?></span></td>
            <td>
              <button class="btn-table btn-editar-inline" data-id="<?= $fila['id'] ?>" data-bs-toggle="modal" data-bs-target="#modalEditar">Editar</button>
              <button class="btn-table danger btn-eliminar" data-id="<?= $fila['id'] ?>" data-nombre="<?= htmlspecialchars($fila['nombre']) ?>" style="margin-left:.4rem">Eliminar</button>
            </td>
          </tr>
          <?php
 endwhile; else: ?>
          <tr><td colspan="6" style="text-align:center;padding:2rem;color:var(--muted)">No hay usuarios registrados.</td></tr>
          <?php
 endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- TAB: PÁGINAS DE ALUMNOS -->
  <div class="tab-panel" id="tab-paginas">
    <?php

    $totalPag   = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS n FROM paginas"))['n'];
    $pendPag    = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS n FROM paginas WHERE estado='pendiente'"))['n'];
    $aprobPag   = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS n FROM paginas WHERE estado='aprobado'"))['n'];
    $rechPag    = mysqli_fetch_assoc(mysqli_query($conexion, "SELECT COUNT(*) AS n FROM paginas WHERE estado='rechazado'"))['n'];
    ?>
    <div class="stats-bar">
      <div class="stat-card"><strong><?= $totalPag ?></strong><small>Total páginas</small></div>
      <div class="stat-card"><strong><?= $pendPag ?></strong><small>Pendientes</small></div>
      <div class="stat-card"><strong><?= $aprobPag ?></strong><small>Aprobadas</small></div>
      <div class="stat-card"><strong><?= $rechPag ?></strong><small>Rechazadas</small></div>
    </div>

    <div id="listaPaginasAdmin" class="paginas-grid">
      <p style="color:var(--muted);font-size:.87rem;">Cargando…</p>
    </div>
  </div>
</div>

<!-- MODAL EDITAR USUARIO -->
<div class="modal fade" id="modalEditar" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header-custom d-flex justify-content-between align-items-start">
        <div>
          <span class="section-label">Panel de edición</span>
          <h3>Editar usuario</h3>
        </div>
        <button type="button" data-bs-dismiss="modal" style="background:none;border:none;color:rgba(245,242,236,.5);font-size:1.4rem;cursor:pointer;line-height:1">×</button>
      </div>
      <div class="modal-body-custom">
        <div id="modalBody">
          <p style="color:rgba(245,242,236,.5);font-size:.88rem;">Ingresá el ID del usuario y hacé clic en "Editar usuario".</p>
        </div>
      </div>
    </div>
  </div>
</div>

<footer>
  <div class="container">
    <div class="row gy-4 align-items-center">
      <div class="col-12 col-md-3 text-center text-md-start d-flex align-items-center gap-3">
        <img src="assets/logos/logo_tecnica.png" alt="EST" style="height:60px;width:auto;filter:brightness(0) invert(1);opacity:.85;">
        <img src="assets/logos/logo_prog.png" alt="Prog" style="height:60px;width:auto;opacity:.85;">
      </div>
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
/* TABS */
function switchTab(tab, btn) {
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('tab-' + tab).classList.add('active');
  if (tab === 'paginas') cargarPaginasAdmin();
}

/* BUSCAR USUARIO */
$("#btnBuscar").click(function() {
  let id = $("#idBuscar").val().trim();
  if (!id) { alert("Ingresá un ID para buscar."); return; }
  cargarFormEdicion(id);
});

$(document).on("click", ".btn-editar-inline", function() {
  cargarFormEdicion($(this).data("id"));
});

function cargarFormEdicion(id) {
  $("#modalBody").html('<p style="color:rgba(245,242,236,.5)">Cargando…</p>');
  $.ajax({ url: "back/editar.php", type: "POST", data: { id },
    success: function(resp) { $("#modalBody").html(resp); }
  });
}

/* FILTRO TABLA */
let filterTimer;
$("#textoBuscar").on("keyup", function() {
  let q = $(this).val().toLowerCase();
  clearTimeout(filterTimer);
  filterTimer = setTimeout(function() {
    $("#tablaUsuarios tbody tr").each(function() {
      $(this).toggle($(this).text().toLowerCase().includes(q));
    });
  }, 200);
});

/* ELIMINAR USUARIO */
$(document).on("click", ".btn-eliminar", function() {
  let id = $(this).data("id"), nombre = $(this).data("nombre");
  if (!confirm('¿Eliminar al usuario "' + nombre + '"? Esta acción no se puede deshacer.')) return;
  $.ajax({ url: "back/eliminar.php", type: "POST", data: { id },
    success: function(resp) {
      try { let R = JSON.parse(resp); if (R.mensaje) location.reload(); else alert(R.error || "Error."); }
      catch(e) { location.reload(); }
    }
  });
});

/* CARGAR PÁGINAS DE ALUMNOS */
function esc(s){ return s ? String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;') : ''; }

function cargarPaginasAdmin() {
  $("#listaPaginasAdmin").html('<p style="color:var(--muted);font-size:.87rem;">Cargando…</p>');
  $.post("back/admin_paginas.php", {}, function(resp) {
    try {
      let items = JSON.parse(resp);
      if (!items.length) {
        $("#listaPaginasAdmin").html('<div class="empty-state"><div class="empty-icon">🖥</div>No hay páginas cargadas todavía.</div>');
        return;
      }
      const badgeClass = { pendiente:'est-pendiente', aprobado:'est-aprobado', rechazado:'est-rechazado' };
      const badgeLabel = { pendiente:'⏳ Pendiente', aprobado:'✔ Aprobado', rechazado:'✖ Rechazado' };
      let html = items.map(p => {
        let esDestacado = parseInt(p.destacado) === 1;
        let imgHtml = p.imagen
          ? `<img src="${esc(p.imagen)}" alt="${esc(p.titulo)}" style="width:64px;height:48px;object-fit:cover;border-radius:6px;flex-shrink:0;">`
          : `<div style="width:64px;height:48px;background:rgba(200,169,110,.1);border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:1.3rem;">🖥</div>`;
        return `
        <div class="pagina-card" id="pcard-${p.id}">
          ${imgHtml}
          <div class="pagina-info" style="flex:1;min-width:0;">
            <h6>${esc(p.titulo)} ${esDestacado ? '<span style="color:#c8a96e;font-size:.75rem;">★ Destacado</span>' : ''}</h6>
            <small>👤 ${esc(p.alumno)} &nbsp;·&nbsp; ${esc(p.categoria)}</small>
            ${p.descripcion ? `<div style="font-size:.78rem;color:var(--muted);margin-top:.2rem;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;max-width:340px;">${esc(p.descripcion)}</div>` : ''}
            ${p.url ? `<div style="font-size:.75rem;margin-top:.15rem;"><a href="${esc(p.url)}" target="_blank" style="color:var(--accent);word-break:break-all;">${esc(p.url)}</a></div>` : ''}
          </div>
          <div class="pagina-actions">
            <span class="badge-estado-pag ${badgeClass[p.estado]||'est-pendiente'}" id="badge-${p.id}">${badgeLabel[p.estado]||p.estado}</span>
            ${p.url ? `<a href="${esc(p.url)}" target="_blank" class="btn-ver-pag">Ver →</a>` : ''}
            <button class="btn-destacar" id="dest-${p.id}" onclick="toggleDestacado(${p.id},${esDestacado?0:1})"
              style="background:${esDestacado?'rgba(200,169,110,.25)':'rgba(200,169,110,.08)'};color:#c8a96e;border:1px solid rgba(200,169,110,.3);border-radius:6px;padding:.3rem .7rem;cursor:pointer;font-size:.78rem;font-weight:600;">
              ${esDestacado ? '★ Destacado' : '☆ Destacar'}
            </button>
            <button class="btn-aprobar" onclick="cambiarEstadoPag(${p.id},'aprobado')">✔ Aprobar</button>
            <button class="btn-rechazar" onclick="cambiarEstadoPag(${p.id},'rechazado')">✖ Rechazar</button>
          </div>
        </div>`;
      }).join('');
      $("#listaPaginasAdmin").html(html);
    } catch(e) {
      $("#listaPaginasAdmin").html('<p style="color:var(--muted);font-size:.87rem;">Error al cargar.</p>');
    }
  });
}

function toggleDestacado(id, nuevoValor) {
  $.post("back/toggle_destacado.php", { id, destacado: nuevoValor }, function(resp) {
    try {
      let R = JSON.parse(resp);
      if (R.ok !== undefined) {
        let btn = $("#dest-" + id);
        let card = $("#pcard-" + id + " h6");
        if (nuevoValor === 1) {
          btn.text("★ Destacado").css("background","rgba(200,169,110,.25)");
          if (!card.find(".dest-badge").length)
            card.append(' <span class="dest-badge" style="color:#c8a96e;font-size:.75rem;">★ Destacado</span>');
          btn.attr("onclick","toggleDestacado("+id+",0)");
        } else {
          btn.text("☆ Destacar").css("background","rgba(200,169,110,.08)");
          card.find(".dest-badge").remove();
          btn.attr("onclick","toggleDestacado("+id+",1)");
        }
      }
    } catch(e) {}
  });
}

function cambiarEstadoPag(id, estado) {
  $.post("back/estado_pagina.php", { id, estado }, function(resp) {
    try {
      let R = JSON.parse(resp);
      if (!R.error) {
        const badgeClass = { pendiente:'est-pendiente', aprobado:'est-aprobado', rechazado:'est-rechazado' };
        const badgeLabel = { pendiente:'⏳ Pendiente', aprobado:'✔ Aprobado', rechazado:'✖ Rechazado' };
        $("#badge-" + id)
          .attr("class", "badge-estado-pag " + badgeClass[estado])
          .text(badgeLabel[estado]);
      }
    } catch(e) {}
  });
}
</script>
</body>
</html>