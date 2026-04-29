<?php
ini_set('session.cookie_path', '/');
session_start();
include("conexion.php");

$categoria = $_POST['categoria'] ?? 'alumnos';
$q         = trim($_POST['q'] ?? '');

if ($categoria === 'destacados') {
    $base = "SELECT p.id, p.titulo, p.descripcion, p.url, p.imagen, p.categoria, u.nombre AS autor
             FROM paginas p
             JOIN usuarios u ON u.id = p.user_id
             WHERE p.estado = 'aprobado' AND p.destacado = 1";
} else {
    $base = "SELECT p.id, p.titulo, p.descripcion, p.url, p.imagen, p.categoria, u.nombre AS autor
             FROM paginas p
             JOIN usuarios u ON u.id = p.user_id
             WHERE p.estado = 'aprobado'";
}

if ($q !== '') {
    $base .= " AND (p.titulo LIKE ? OR p.descripcion LIKE ? OR p.categoria LIKE ?)";
    $like = "%$q%";
    $stmt = mysqli_prepare($conexion, $base . " ORDER BY p.id DESC");
    mysqli_stmt_bind_param($stmt, "sss", $like, $like, $like);
} else {
    $stmt = mysqli_prepare($conexion, $base . " ORDER BY p.id DESC");
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

if (empty($items)) {
    echo '<div class="col-12"><div class="empty-state"><strong>Sin sistemas disponibles</strong><p>Todavía no hay sistemas aprobados en esta categoría.</p></div></div>';
    exit();
}

$imgDefault = "https://images.unsplash.com/photo-1547658719-da2b51169166?w=400&q=70";

foreach ($items as $p) {
    $img    = htmlspecialchars($p['imagen'] ?: $imgDefault);
    $titulo = htmlspecialchars($p['titulo']);
    $desc   = htmlspecialchars($p['descripcion'] ?: 'Sistema desarrollado por alumno de VidreiraWeb.');
    $cat    = htmlspecialchars(ucfirst($p['categoria']));
    $autor  = htmlspecialchars($p['autor']);
    $id     = intval($p['id']);

    // Siempre usar ver_sistema.php para que funcione el iframe
    $ver = "ver_sistema.php?id=$id";
    // Solicitar: va al panel_usuario con el sistema preseleccionado
    $solicitar = "panel_usuario.php?sistema_id=$id&sistema_nombre=" . urlencode($p['titulo']);

    echo '
    <div class="col-md-4">
      <div class="plantilla-card">
        <img src="' . $img . '" alt="' . $titulo . '" onerror="this.src=\'https://images.unsplash.com/photo-1547658719-da2b51169166?w=400&q=70\'">
        <div class="plantilla-card-body">
          <span class="plantilla-tag">' . $cat . '</span>
          <h5>' . $titulo . '</h5>
          <p>' . $desc . '</p>
          <small style="display:block;font-size:.75rem;color:var(--muted);margin-bottom:.8rem;">Por ' . $autor . '</small>
          <div style="display:flex;gap:.5rem;flex-wrap:wrap;">
            <a href="' . $ver . '" class="btn-card">▶ Ver sistema</a>
            <a href="' . $solicitar . '" class="btn-card" style="background:var(--ink);color:var(--paper);border-color:var(--ink);">✉ Solicitar</a>
          </div>
        </div>
      </div>
    </div>';
}
