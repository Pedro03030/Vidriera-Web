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
  <title>Mis Sistemas — VidreiraWeb</title>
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
    .btn-nav-back{font-size:.84rem;font-weight:500;border:1px solid rgba(255,255,255,.25);border-radius:100px;color:var(--paper);padding:.38rem 1.1rem;text-decoration:none;transition:all var(--transition);}
    .btn-nav-back:hover{border-color:var(--accent);color:var(--accent);background:rgba(200,169,110,.08);}
    .user-badge{font-size:.82rem;color:rgba(245,242,236,.6);display:flex;align-items:center;gap:.4rem;}
    .user-badge span{color:var(--accent);font-weight:500;}
    .section-label{display:inline-block;font-size:.75rem;font-weight:500;letter-spacing:.18em;text-transform:uppercase;color:var(--accent);margin-bottom:.6rem;}
    .section-title{font-family:var(--ff-display);font-size:clamp(1.9rem,4vw,2.8rem);font-weight:900;}
    .section-divider{width:48px;height:3px;background:var(--accent);border-radius:2px;margin:1.1rem auto;}

    /* TABS */
    .tab-bar{display:flex;gap:0;border-bottom:2px solid var(--border);margin-bottom:2rem;max-width:760px;margin-left:auto;margin-right:auto;}
    .tab-btn{font-family:var(--ff-body);font-size:.86rem;font-weight:500;background:transparent;border:none;color:var(--muted);padding:.7rem 1.4rem;cursor:pointer;border-bottom:2px solid transparent;margin-bottom:-2px;transition:all var(--transition);}
    .tab-btn:hover{color:var(--ink);}
    .tab-btn.active{color:var(--ink);border-bottom-color:var(--accent);}
    .tab-panel{display:none;}
    .tab-panel.active{display:block;}

    /* FORM */
    .form-card{background:#fff;border-radius:var(--r-lg);padding:2.5rem;box-shadow:var(--shadow-card);max-width:760px;margin:0 auto;}
    .form-label-custom{display:block;font-size:.78rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin-bottom:.4rem;}
    .form-control-custom{width:100%;background:var(--paper);border:1px solid var(--border);border-radius:var(--r-sm);color:var(--ink);font-family:var(--ff-body);font-size:.9rem;padding:.7rem 1rem;transition:all var(--transition);}
    .form-control-custom::placeholder{color:rgba(15,15,15,.35);}
    .form-control-custom:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px rgba(200,169,110,.15);background:#fff;}
    .form-control-custom.is-invalid{border-color:var(--danger);box-shadow:0 0 0 3px rgba(185,28,28,.1);}
    .field-group{margin-bottom:1.3rem;}
    .form-divider{border:none;border-top:1px solid var(--border);margin:1.8rem 0;}

    /* DROP ZONE */
    .drop-zone{border:2px dashed var(--border);border-radius:var(--r-lg);padding:2.5rem 1.5rem;text-align:center;cursor:pointer;transition:all var(--transition);background:var(--paper);position:relative;}
    .drop-zone:hover,.drop-zone.drag-over{border-color:var(--accent);background:rgba(200,169,110,.05);}
    .drop-zone.has-file{border-color:var(--accent2);background:rgba(45,106,79,.04);}
    .drop-zone.is-invalid{border-color:var(--danger);}
    .drop-icon{font-size:2rem;margin-bottom:.6rem;opacity:.5;}
    .drop-title{font-family:var(--ff-display);font-size:1.05rem;font-weight:700;margin-bottom:.3rem;}
    .drop-sub{font-size:.82rem;color:var(--muted);}
    .drop-zone input[type=file]{position:absolute;inset:0;opacity:0;cursor:pointer;width:100%;height:100%;}
    .file-info{margin-top:1rem;padding:.6rem 1rem;background:#fff;border-radius:var(--r-sm);border:1px solid rgba(45,106,79,.2);display:none;align-items:center;gap:.8rem;font-size:.85rem;}
    .file-info.show{display:flex;}
    .file-name{font-weight:500;color:var(--accent2);flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
    .file-size{color:var(--muted);white-space:nowrap;}
    .file-remove{border:none;background:none;cursor:pointer;color:var(--muted);font-size:1rem;padding:0 .2rem;transition:color var(--transition);}
    .file-remove:hover{color:var(--danger);}

    /* PROGRESS */
    .progress-wrap{display:none;margin-top:1rem;}
    .progress-wrap.show{display:block;}
    .progress-bar-track{height:6px;background:var(--border);border-radius:3px;overflow:hidden;}
    .progress-bar-fill{height:100%;background:var(--accent);border-radius:3px;transition:width .2s;}
    .progress-label{font-size:.78rem;color:var(--muted);margin-top:.4rem;text-align:right;}

    /* CHIPS */
    .cat-chips{display:flex;gap:.5rem;flex-wrap:wrap;margin-top:.4rem;}
    .cat-chip{padding:.35rem .9rem;border-radius:100px;border:1px solid var(--border);font-size:.8rem;cursor:pointer;transition:all var(--transition);background:transparent;color:var(--muted);font-family:var(--ff-body);}
    .cat-chip:hover{border-color:var(--ink);color:var(--ink);}
    .cat-chip.selected{background:var(--ink);border-color:var(--ink);color:var(--paper);}

    /* BTN */
    .btn-submit{width:100%;font-family:var(--ff-body);font-size:.9rem;font-weight:500;letter-spacing:.06em;text-transform:uppercase;background:var(--ink);color:var(--paper);border:none;border-radius:var(--r-sm);padding:.85rem;cursor:pointer;transition:all var(--transition);}
    .btn-submit:hover{background:#222;transform:translateY(-1px);box-shadow:0 6px 20px rgba(0,0,0,.18);}
    .btn-submit:disabled{opacity:.5;cursor:not-allowed;transform:none;}
    .alert-custom{border-radius:var(--r-sm);padding:.8rem 1.1rem;font-size:.87rem;margin-top:1rem;display:flex;align-items:center;gap:.6rem;}
    .alert-custom.success{background:rgba(45,106,79,.08);border:1px solid rgba(45,106,79,.2);color:var(--accent2);}
    .alert-custom.danger{background:rgba(185,28,28,.07);border:1px solid rgba(185,28,28,.18);color:var(--danger);}

    /* INFO BOX */
    .info-box{background:rgba(200,169,110,.07);border:1px solid rgba(200,169,110,.2);border-radius:var(--r-sm);padding:.9rem 1.1rem;font-size:.83rem;color:#8a6a2e;margin-bottom:1.4rem;line-height:1.6;}
    .info-box strong{font-weight:500;}

    /* LISTA */
    .mis-paginas{max-width:760px;margin:2.5rem auto 0;}
    .mis-paginas-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:1.2rem;}
    .pagina-row{background:#fff;border-radius:12px;padding:1rem 1.4rem;margin-bottom:.8rem;box-shadow:var(--shadow-card);transition:all var(--transition);border:1px solid transparent;}
    .pagina-row:hover{box-shadow:var(--shadow-hover);border-color:rgba(200,169,110,.2);}
    .pagina-row-top{display:flex;align-items:flex-start;justify-content:space-between;gap:1rem;}
    .pagina-info h6{font-family:var(--ff-display);font-size:1rem;margin:0 0 .2rem;}
    .pagina-info small{color:var(--muted);font-size:.8rem;display:block;margin-bottom:.3rem;}
    .badge-cat{display:inline-block;font-size:.68rem;font-weight:500;letter-spacing:.08em;text-transform:uppercase;background:rgba(200,169,110,.12);color:#8a6a2e;border-radius:100px;padding:.15rem .6rem;}
    .badge-tipo{display:inline-block;font-size:.68rem;font-weight:500;letter-spacing:.06em;text-transform:uppercase;border-radius:100px;padding:.15rem .6rem;margin-left:.3rem;}
    .badge-local{background:rgba(45,106,79,.1);color:var(--accent2);}
    .badge-ext{background:rgba(59,130,246,.1);color:#1d4ed8;}
    .pagina-actions{display:flex;gap:.5rem;flex-shrink:0;align-items:center;flex-wrap:wrap;justify-content:flex-end;}
    .btn-act{border:none;border-radius:var(--r-sm);font-size:.78rem;font-weight:500;font-family:var(--ff-body);padding:.35rem .85rem;cursor:pointer;transition:all var(--transition);white-space:nowrap;text-decoration:none;display:inline-block;}
    .btn-act.ver{background:rgba(200,169,110,.12);color:#8a6a2e;}
    .btn-act.ver:hover{background:rgba(200,169,110,.25);}
    .btn-act.preview{background:rgba(45,106,79,.1);color:var(--accent2);}
    .btn-act.preview:hover{background:rgba(45,106,79,.2);}
    .btn-act.edit{background:rgba(15,15,15,.07);color:var(--ink);}
    .btn-act.edit:hover{background:rgba(15,15,15,.14);}
    .btn-act.del{background:rgba(185,28,28,.08);color:var(--danger);}
    .btn-act.del:hover{background:rgba(185,28,28,.18);}

    /* EDIT PANEL */
    .edit-panel{display:none;margin-top:1rem;padding-top:1rem;border-top:1px solid var(--border);}
    .edit-panel .row{row-gap:.8rem;}
    .edit-panel .btn-save{font-family:var(--ff-body);font-size:.82rem;font-weight:500;background:var(--ink);color:var(--paper);border:none;border-radius:var(--r-sm);padding:.5rem 1.4rem;cursor:pointer;transition:all var(--transition);}
    .edit-panel .btn-save:hover{background:#333;}
    .edit-panel .btn-save:disabled{opacity:.5;cursor:not-allowed;}
    .edit-panel .btn-cancel-edit{font-family:var(--ff-body);font-size:.82rem;background:transparent;color:var(--muted);border:1px solid var(--border);border-radius:var(--r-sm);padding:.5rem 1.1rem;cursor:pointer;transition:all var(--transition);}
    .edit-panel .btn-cancel-edit:hover{border-color:var(--ink);color:var(--ink);}
    .edit-alert{font-size:.82rem;padding:.45rem .8rem;border-radius:var(--r-sm);}
    .edit-alert.success{background:rgba(45,106,79,.08);color:var(--accent2);border:1px solid rgba(45,106,79,.2);}
    .edit-alert.danger{background:rgba(185,28,28,.07);color:var(--danger);border:1px solid rgba(185,28,28,.18);}

    /* MODAL */
    .modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:2000;align-items:center;justify-content:center;}
    .modal-overlay.active{display:flex;}
    .modal-box{background:#fff;border-radius:var(--r-lg);padding:2rem;max-width:380px;width:90%;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,.2);}
    .modal-box h5{font-family:var(--ff-display);margin-bottom:.6rem;font-size:1.3rem;}
    .modal-box p{font-size:.88rem;color:var(--muted);margin-bottom:1.5rem;}
    .modal-btn-group{display:flex;gap:.6rem;justify-content:center;}
    .btn-modal-cancel{background:transparent;border:1px solid var(--border);border-radius:var(--r-sm);padding:.55rem 1.4rem;font-family:var(--ff-body);font-size:.88rem;cursor:pointer;transition:all var(--transition);color:var(--muted);}
    .btn-modal-cancel:hover{border-color:var(--ink);color:var(--ink);}
    .btn-modal-confirm{background:var(--danger);color:#fff;border:none;border-radius:var(--r-sm);padding:.55rem 1.4rem;font-family:var(--ff-body);font-size:.88rem;font-weight:500;cursor:pointer;transition:all var(--transition);}
    .btn-modal-confirm:hover{background:#9b1616;}
    .btn-modal-confirm:disabled{opacity:.5;cursor:not-allowed;}
    .empty-state{text-align:center;padding:2.5rem 1rem;color:var(--muted);}
    .empty-state .empty-icon{font-size:2.5rem;margin-bottom:.8rem;opacity:.4;}
    .empty-state p{font-size:.88rem;}

    footer{background:#080808;color:rgba(245,242,236,.55);padding:2rem 0;border-top:1px solid rgba(255,255,255,.06);margin-top:4rem;}
    .footer-brand{font-family:var(--ff-display);font-size:1.1rem;font-weight:700;color:var(--paper);}
    .footer-brand span{color:var(--accent);}
    footer p{font-size:.82rem;margin:0;}
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container d-flex justify-content-between align-items-center">
    <a class="navbar-brand" href="principal.php">Vidriera<span>Web</span></a>
    <div class="d-flex align-items-center gap-3">
      <div class="user-badge">👤 <span><?= htmlspecialchars($_SESSION['nombre']) ?></span></div>
      <a href="panel_alumno.php" class="btn-nav-back">← Mi panel</a>
    </div>
  </div>
</nav>

<div class="container py-5">
  <div class="text-center mb-5">
    <span class="section-label">Mi Panel</span>
    <h2 class="section-title">Cargar un Sistema</h2>
    <div class="section-divider"></div>
    <p style="color:var(--muted);max-width:500px;margin:0 auto;font-size:.9rem;">
      Subí tu sistema como archivo ZIP o pegá una URL externa.
    </p>
  </div>

  <!-- TABS -->
  <div class="tab-bar">
    <button class="tab-btn active" onclick="switchTab('zip', this)">📦 Subir ZIP</button>
    <button class="tab-btn" onclick="switchTab('url', this)">🔗 URL externa</button>
  </div>

  <!-- TAB: ZIP -->
  <div class="tab-panel active" id="tab-zip">
    <div class="form-card">
      <div class="info-box">
        <strong>¿Cómo funciona?</strong> Comprimí tu proyecto en un <strong>.zip</strong> que tenga un <strong>index.html</strong> en la raíz (o en una subcarpeta). El sistema queda alojado en esta plataforma. Solo proyectos estáticos (HTML, CSS, JS) — no se permiten archivos PHP.
      </div>

      <div class="field-group">
        <label class="form-label-custom">Nombre del sistema *</label>
        <input type="text" id="z-titulo" class="form-control-custom" placeholder="Ej: Sistema de turnos online">
      </div>
      <div class="field-group">
        <label class="form-label-custom">Descripción</label>
        <textarea id="z-descripcion" class="form-control-custom" rows="2" placeholder="Describí brevemente qué hace tu sistema…" style="resize:vertical"></textarea>
      </div>
      <div class="row g-2 mb-3">
        <div class="col-md-6">
          <div class="field-group" style="margin-bottom:0">
            <label class="form-label-custom">Categoría</label>
            <input type="hidden" id="z-categoria" value="general">
            <div class="cat-chips" id="catChipsZip">
              <button class="cat-chip selected" data-val="general">General</button>
              <button class="cat-chip" data-val="comercio">Comercio</button>
              <button class="cat-chip" data-val="educacion">Educación</button>
              <button class="cat-chip" data-val="salud">Salud</button>
              <button class="cat-chip" data-val="portfolio">Portfolio</button>
              <button class="cat-chip" data-val="otro">Otro</button>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <label class="form-label-custom">URL de imagen portada (opcional)</label>
          <input type="url" id="z-imagen" class="form-control-custom" placeholder="https://… (jpg, png)">
        </div>
      </div>

      <!-- DROP ZONE -->
      <div class="field-group">
        <label class="form-label-custom">Archivo ZIP *</label>
        <div class="drop-zone" id="dropZone">
          <input type="file" id="zipInput" accept=".zip">
          <div class="drop-icon">📦</div>
          <div class="drop-title">Arrastrá tu ZIP acá</div>
          <div class="drop-sub">o hacé click para seleccionar · Máx. 20 MB</div>
        </div>
        <div class="file-info" id="fileInfo">
          <span>📄</span>
          <span class="file-name" id="fileName"></span>
          <span class="file-size" id="fileSize"></span>
          <button class="file-remove" id="fileRemove" title="Quitar archivo">✕</button>
        </div>
      </div>

      <!-- PROGRESS -->
      <div class="progress-wrap" id="progressWrap">
        <div class="progress-bar-track"><div class="progress-bar-fill" id="progressFill" style="width:0%"></div></div>
        <div class="progress-label" id="progressLabel">0%</div>
      </div>

      <hr class="form-divider">
      <button type="button" id="btnSubirZip" class="btn-submit">Publicar en la vidriera</button>
      <div id="alertaZip"></div>
    </div>
  </div>

  <!-- TAB: URL -->
  <div class="tab-panel" id="tab-url">
    <div class="form-card">
      <div class="info-box">
        <strong>¿Cuándo usar esto?</strong> Cuando tu sistema ya está publicado en otro servidor (tu propio hosting, un VPS, etc.) y solo querés registrarlo en la vidriera.
      </div>
      <div class="field-group">
        <label class="form-label-custom">Nombre del sistema *</label>
        <input type="text" id="u-titulo" class="form-control-custom" placeholder="Ej: Sistema de gestión escolar">
      </div>
      <div class="field-group">
        <label class="form-label-custom">Descripción</label>
        <textarea id="u-descripcion" class="form-control-custom" rows="2" placeholder="Describí brevemente qué hace tu sistema…" style="resize:vertical"></textarea>
      </div>
      <div class="row g-2 mb-1">
        <div class="col-md-6">
          <div class="field-group">
            <label class="form-label-custom">URL del sistema *</label>
            <input type="url" id="u-url" class="form-control-custom" placeholder="https://mi-sistema.com">
            <div style="margin-top:.4rem;font-size:.8rem;color:var(--accent2);" id="u-urlPreview"></div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="field-group">
            <label class="form-label-custom">URL de imagen portada (opcional)</label>
            <input type="url" id="u-imagen" class="form-control-custom" placeholder="https://… (jpg, png)">
          </div>
        </div>
      </div>
      <div class="field-group">
        <label class="form-label-custom">Categoría</label>
        <input type="hidden" id="u-categoria" value="general">
        <div class="cat-chips" id="catChipsUrl">
          <button class="cat-chip selected" data-val="general">General</button>
          <button class="cat-chip" data-val="comercio">Comercio</button>
          <button class="cat-chip" data-val="educacion">Educación</button>
          <button class="cat-chip" data-val="salud">Salud</button>
          <button class="cat-chip" data-val="portfolio">Portfolio</button>
          <button class="cat-chip" data-val="otro">Otro</button>
        </div>
      </div>
      <hr class="form-divider">
      <button type="button" id="btnCargarUrl" class="btn-submit">Publicar en la vidriera</button>
      <div id="alertaUrl"></div>
    </div>
  </div>

  <!-- MIS PÁGINAS -->
  <div class="mis-paginas">
    <div class="mis-paginas-header">
      <h5 style="font-family:var(--ff-display);font-size:1.3rem;margin:0;">Mis sistemas cargados</h5>
      <span id="countBadge" style="font-size:.8rem;color:var(--muted);"></span>
    </div>
    <div id="listaMisPaginas">
      <p style="color:var(--muted);font-size:.88rem;">Cargando tus sistemas…</p>
    </div>
  </div>
</div>

<!-- MODAL ELIMINAR -->
<div class="modal-overlay" id="modalEliminar">
  <div class="modal-box">
    <h5>¿Eliminar sistema?</h5>
    <p>Esta acción no se puede deshacer. El sistema y sus archivos serán eliminados.</p>
    <div class="modal-btn-group">
      <button class="btn-modal-cancel" id="btnCancelarEliminar">Cancelar</button>
      <button class="btn-modal-confirm" id="btnConfirmarEliminar">Sí, eliminar</button>
    </div>
  </div>
</div>

<footer>
  <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
    <span class="footer-brand">Vidriera<span>Web</span></span>
    <p>© 2025 VidreiraWeb — Todos los derechos reservados</p>
  </div>
</footer>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
const CATS = ["general","comercio","educacion","salud","portfolio","otro"];
let idAEliminar = null;
let archivoSeleccionado = null;

/* ── TABS ── */
function switchTab(tab, btn) {
  document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
  document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('tab-' + tab).classList.add('active');
}

/* ── CHIPS ── */
$(document).on("click","#catChipsZip .cat-chip", function(){
  $("#catChipsZip .cat-chip").removeClass("selected");
  $(this).addClass("selected");
  $("#z-categoria").val($(this).data("val"));
});
$(document).on("click","#catChipsUrl .cat-chip", function(){
  $("#catChipsUrl .cat-chip").removeClass("selected");
  $(this).addClass("selected");
  $("#u-categoria").val($(this).data("val"));
});

/* ── URL PREVIEW ── */
$("#u-url").on("input", function(){
  let v=$(this).val().trim();
  $("#u-urlPreview").html(v ? '<a href="'+v+'" target="_blank" style="color:var(--accent2);">🔗 Abrir enlace</a>' : '');
});

/* ── DROP ZONE ── */
const dz = document.getElementById('dropZone');
const zi = document.getElementById('zipInput');

dz.addEventListener('dragover', e => { e.preventDefault(); dz.classList.add('drag-over'); });
dz.addEventListener('dragleave', () => dz.classList.remove('drag-over'));
dz.addEventListener('drop', e => {
  e.preventDefault(); dz.classList.remove('drag-over');
  if (e.dataTransfer.files.length) setFile(e.dataTransfer.files[0]);
});
zi.addEventListener('change', function(){ if (this.files.length) setFile(this.files[0]); });

function setFile(f) {
  if (!f.name.toLowerCase().endsWith('.zip')) {
    showAlert('#alertaZip', 'Solo se aceptan archivos .zip.', 'danger'); return;
  }
  if (f.size > 20 * 1024 * 1024) {
    showAlert('#alertaZip', 'El archivo no puede superar 20 MB.', 'danger'); return;
  }
  archivoSeleccionado = f;
  dz.classList.add('has-file'); dz.classList.remove('is-invalid');
  document.getElementById('fileName').textContent = f.name;
  document.getElementById('fileSize').textContent = (f.size / 1024 / 1024).toFixed(2) + ' MB';
  document.getElementById('fileInfo').classList.add('show');
  document.querySelector('#dropZone .drop-title').textContent = 'Archivo seleccionado';
}

document.getElementById('fileRemove').addEventListener('click', function(e){
  e.stopPropagation();
  archivoSeleccionado = null;
  zi.value = '';
  dz.classList.remove('has-file','is-invalid');
  document.getElementById('fileInfo').classList.remove('show');
  document.querySelector('#dropZone .drop-title').textContent = 'Arrastrá tu ZIP acá';
});

/* ── HELPERS ── */
function showAlert(sel, msg, type) {
  $(sel).html('<div class="alert-custom '+type+'">'+(type==='success'?'✔':'✖')+' '+msg+'</div>');
}
function esc(s){ return s ? String(s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;').replace(/'/g,'&#039;') : ''; }

/* ── SUBIR ZIP ── */
$("#btnSubirZip").click(function(){
  let titulo = $("#z-titulo").val().trim();
  if (!titulo) { $("#z-titulo").addClass("is-invalid"); showAlert("#alertaZip","El nombre es obligatorio.","danger"); return; }
  if (!archivoSeleccionado) { dz.classList.add('is-invalid'); showAlert("#alertaZip","Seleccioná un archivo ZIP.","danger"); return; }

  let fd = new FormData();
  fd.append('titulo',      titulo);
  fd.append('descripcion', $("#z-descripcion").val().trim());
  fd.append('categoria',   $("#z-categoria").val());
  fd.append('imagen',      $("#z-imagen").val().trim());
  fd.append('archivo',     archivoSeleccionado);

  let btn = $(this);
  btn.prop("disabled", true).text("Subiendo…");
  $("#progressWrap").addClass("show");

  $.ajax({
    url: "back/subir_zip.php",
    type: "POST",
    data: fd,
    processData: false,
    contentType: false,
    xhr: function() {
      let x = new XMLHttpRequest();
      x.upload.addEventListener("progress", function(e){
        if (e.lengthComputable) {
          let pct = Math.round(e.loaded / e.total * 100);
          $("#progressFill").css("width", pct + "%");
          $("#progressLabel").text(pct < 100 ? pct + "% — subiendo…" : "Procesando ZIP…");
        }
      });
      return x;
    },
    success: function(resp) {
      try {
        let R = JSON.parse(resp);
        if (R.error) {
          showAlert("#alertaZip", R.error, "danger");
        } else {
          showAlert("#alertaZip", R.mensaje + " (" + R.archivos + " archivos extraídos)", "success");
          $("#z-titulo, #z-descripcion, #z-imagen").val('');
          document.getElementById('fileRemove').click();
          $("#progressFill").css("width","0%");
          cargarMisPaginas();
        }
      } catch(e) {
        showAlert("#alertaZip", "Sistema publicado correctamente.", "success");
        cargarMisPaginas();
      }
    },
    error: function() { showAlert("#alertaZip","No se pudo conectar al servidor.","danger"); },
    complete: function() {
      btn.prop("disabled", false).text("Publicar en la vidriera");
      $("#progressWrap").removeClass("show");
    }
  });
});

/* ── CARGAR URL ── */
$("#btnCargarUrl").click(function(){
  let titulo = $("#u-titulo").val().trim();
  let url    = $("#u-url").val().trim();
  if (!titulo) { $("#u-titulo").addClass("is-invalid"); }
  if (!url)    { $("#u-url").addClass("is-invalid"); }
  if (!titulo || !url) { showAlert("#alertaUrl","Los campos con * son obligatorios.","danger"); return; }

  let btn = $(this);
  btn.prop("disabled",true).text("Publicando…");
  $.ajax({
    url: "back/cargar_pagina.php", type: "POST",
    data: { titulo, descripcion:$("#u-descripcion").val().trim(), url, imagen:$("#u-imagen").val().trim(), categoria:$("#u-categoria").val() },
    success: function(resp) {
      try {
        let R = JSON.parse(resp);
        if (R.error) { showAlert("#alertaUrl", R.error, "danger"); }
        else { showAlert("#alertaUrl", R.mensaje, "success"); $("#u-titulo,#u-descripcion,#u-url,#u-imagen").val(''); cargarMisPaginas(); }
      } catch(e) { showAlert("#alertaUrl","Sistema publicado correctamente.","success"); cargarMisPaginas(); }
    },
    error: function() { showAlert("#alertaUrl","No se pudo conectar al servidor.","danger"); },
    complete: function() { btn.prop("disabled",false).text("Publicar en la vidriera"); }
  });
});

/* ── BUILD ROW ── */
function buildRow(item) {
  let esLocal = item.url && item.url.indexOf('sistemas/') === 0;
  let badgeTipo = esLocal
    ? '<span class="badge-tipo badge-local">📦 ZIP</span>'
    : '<span class="badge-tipo badge-ext">🔗 URL</span>';
  let btnVer = esLocal
    ? '<a href="ver_sistema.php?id='+item.id+'" class="btn-act preview">▶ Ver</a>'
    : '<a href="'+esc(item.url)+'" target="_blank" class="btn-act ver">Ver →</a>';

  let chips = CATS.map(c =>
    '<button class="cat-chip ecc-'+item.id+(item.categoria===c?' selected':'')+'" data-val="'+c+'">'+
    c.charAt(0).toUpperCase()+c.slice(1)+'</button>'
  ).join('');

  return `
  <div class="pagina-row" id="row-${item.id}" data-id="${item.id}">
    <div class="pagina-row-top">
      <div class="pagina-info">
        <h6>${esc(item.titulo)}</h6>
        <small>${esc(item.descripcion)||'Sin descripción'}</small>
        <span class="badge-cat">${esc(item.categoria)}</span>${badgeTipo}
      </div>
      <div class="pagina-actions">
        ${btnVer}
        <button class="btn-act edit" onclick="toggleEdit(${item.id})">✏ Editar</button>
        <button class="btn-act del"  onclick="pedirEliminar(${item.id})">✕</button>
      </div>
    </div>
    <div class="edit-panel" id="edit-${item.id}">
      <div class="row g-2">
        <div class="col-12">
          <label class="form-label-custom">Nombre *</label>
          <input type="text" class="form-control-custom ef-titulo" value="${esc(item.titulo)}">
        </div>
        <div class="col-12">
          <label class="form-label-custom">Descripción</label>
          <textarea class="form-control-custom ef-desc" rows="2" style="resize:vertical">${esc(item.descripcion)}</textarea>
        </div>
        ${!esLocal ? `
        <div class="col-12">
          <label class="form-label-custom">URL del sistema</label>
          <input type="url" class="form-control-custom ef-url" value="${esc(item.url)}">
        </div>` : '<input type="hidden" class="ef-url" value="'+esc(item.url)+'">'}
        <div class="col-md-6">
          <label class="form-label-custom">URL de imagen</label>
          <input type="url" class="form-control-custom ef-imagen" value="${esc(item.imagen)}">
        </div>
        <div class="col-md-6">
          <label class="form-label-custom">Categoría</label>
          <input type="hidden" class="ef-categoria" value="${esc(item.categoria)}">
          <div class="cat-chips edit-chips-${item.id}">${chips}</div>
        </div>
      </div>
      <div class="d-flex align-items-center gap-2 mt-3 flex-wrap">
        <button class="btn-save" onclick="guardarEdicion(${item.id})">Guardar</button>
        <button class="btn-cancel-edit" onclick="toggleEdit(${item.id})">Cancelar</button>
        <span class="edit-alert" id="edit-alert-${item.id}" style="display:none;"></span>
      </div>
    </div>
  </div>`;
}

/* ── CARGAR LISTA ── */
function cargarMisPaginas() {
  $("#listaMisPaginas").html('<p style="color:var(--muted);font-size:.88rem;">Cargando…</p>');
  $.post("back/mis_paginas.php",{},function(resp){
    try {
      let items = JSON.parse(resp);
      if (!items.length) {
        $("#countBadge").text('');
        $("#listaMisPaginas").html('<div class="empty-state"><div class="empty-icon">📂</div><p>Todavía no cargaste ningún sistema.</p></div>');
        return;
      }
      $("#countBadge").text(items.length+' sistema'+(items.length!==1?'s':''));
      $("#listaMisPaginas").html(items.map(i=>buildRow(i)).join(''));
    } catch(e) {
      $("#listaMisPaginas").html('<p style="color:var(--muted);font-size:.88rem;">Error al cargar.</p>');
    }
  });
}

/* ── TOGGLE EDIT ── */
function toggleEdit(id) {
  let panel=$("#edit-"+id), isOpen=panel.is(":visible");
  $(".edit-panel").hide();
  if(!isOpen){
    panel.slideDown(200);
    $(document).off("click",".ecc-"+id).on("click",".ecc-"+id,function(){
      $(".ecc-"+id).removeClass("selected");
      $(this).addClass("selected");
      $("#edit-"+id+" .ef-categoria").val($(this).data("val"));
    });
  }
}

/* ── GUARDAR EDICIÓN ── */
function guardarEdicion(id) {
  let p=$("#edit-"+id);
  let titulo=p.find(".ef-titulo").val().trim(), desc=p.find(".ef-desc").val().trim(),
      url=p.find(".ef-url").val().trim(), imagen=p.find(".ef-imagen").val().trim(),
      cat=p.find(".ef-categoria").val(), alertEl=$("#edit-alert-"+id);
  if(!titulo){ alertEl.removeClass("success").addClass("danger").text("El nombre es obligatorio.").show(); return; }
  let btn=p.find(".btn-save");
  btn.prop("disabled",true).text("Guardando…");
  $.ajax({
    url:"back/editar_pagina.php", type:"POST",
    data:{id,titulo,descripcion:desc,url,imagen,categoria:cat},
    success:function(resp){
      try{
        let R=JSON.parse(resp);
        if(R.error){ alertEl.removeClass("success").addClass("danger").text(R.error).show(); }
        else{ alertEl.removeClass("danger").addClass("success").text(R.mensaje).show(); setTimeout(cargarMisPaginas,900); }
      }catch(e){ alertEl.removeClass("danger").addClass("success").text("Cambios guardados.").show(); setTimeout(cargarMisPaginas,900); }
    },
    error:function(){ alertEl.removeClass("success").addClass("danger").text("Error de conexión.").show(); },
    complete:function(){ btn.prop("disabled",false).text("Guardar"); }
  });
}

/* ── MODAL ELIMINAR ── */
function pedirEliminar(id){ idAEliminar=id; $("#modalEliminar").addClass("active"); }
$("#btnCancelarEliminar").click(function(){ $("#modalEliminar").removeClass("active"); idAEliminar=null; });
$("#modalEliminar").click(function(e){ if($(e.target).is("#modalEliminar")){ $(this).removeClass("active"); idAEliminar=null; } });
$("#btnConfirmarEliminar").click(function(){
  if(!idAEliminar) return;
  let btn=$(this); btn.prop("disabled",true).text("Eliminando…");
  $.ajax({
    url:"back/eliminar_pagina.php", type:"POST", data:{id:idAEliminar},
    success:function(resp){
      try{ let R=JSON.parse(resp); if(R.error){ alert(R.error); } else{ $("#modalEliminar").removeClass("active"); cargarMisPaginas(); } }
      catch(e){ $("#modalEliminar").removeClass("active"); cargarMisPaginas(); }
    },
    error:function(){ alert("No se pudo conectar."); },
    complete:function(){ btn.prop("disabled",false).text("Sí, eliminar"); idAEliminar=null; }
  });
});

$(".form-control-custom").on("input",function(){ $(this).removeClass("is-invalid"); });
cargarMisPaginas();
</script>
</body>
</html>
