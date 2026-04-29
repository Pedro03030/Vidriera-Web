<?php
ini_set('session.cookie_path', '/');
session_start();
include("conexion.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Sesión no iniciada."]);
    exit();
}

$user_id     = $_SESSION['user_id'];
$id          = intval($_POST['id']          ?? 0);
$titulo      = trim($_POST['titulo']        ?? '');
$descripcion = trim($_POST['descripcion']   ?? '');
$url         = trim($_POST['url']           ?? '');
$imagen      = trim($_POST['imagen']        ?? '');
$categoria   = trim($_POST['categoria']     ?? 'general');

if (!$id || !$titulo) {
    echo json_encode(["error" => "El título es obligatorio."]);
    exit();
}

// Verificar que la página le pertenece y obtener URL actual
$check = mysqli_prepare($conexion, "SELECT url FROM paginas WHERE id=? AND user_id=?");
mysqli_stmt_bind_param($check, "ii", $id, $user_id);
mysqli_stmt_execute($check);
$chk_row = mysqli_fetch_assoc(mysqli_stmt_get_result($check));
if (!$chk_row) {
    echo json_encode(["error" => "No se encontró la página o no tenés permiso."]);
    exit();
}

// Si es sistema ZIP (url empieza con sistemas/) conservar la url, no pisarla
$es_zip = strpos($chk_row['url'], 'sistemas/') === 0;
if ($es_zip) {
    $url = $chk_row['url'];
}

$stmt = mysqli_prepare($conexion,
    "UPDATE paginas SET titulo=?, descripcion=?, url=?, imagen=?, categoria=? WHERE id=? AND user_id=?"
);
mysqli_stmt_bind_param($stmt, "sssssii", $titulo, $descripcion, $url, $imagen, $categoria, $id, $user_id);
$ok = mysqli_stmt_execute($stmt);

if (!$ok) {
    echo json_encode(["error" => mysqli_error($conexion)]);
} else {
    echo json_encode(["mensaje" => "Sistema actualizado correctamente."]);
}
