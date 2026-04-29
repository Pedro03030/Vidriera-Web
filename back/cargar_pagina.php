<?php
ini_set('session.cookie_path', '/');

session_start();
include("conexion.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Sesión no iniciada."]);
    exit();
}

$user_id     = $_SESSION['user_id'];
$titulo      = $_POST['titulo']      ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$url         = $_POST['url']         ?? '';
$imagen      = $_POST['imagen']      ?? '';
$categoria   = $_POST['categoria']   ?? 'general';

if (!$titulo || !$url) {
    echo json_encode(["error" => "El título y la URL son obligatorios."]);
    exit();
}

$stmt = mysqli_prepare($conexion,
    "INSERT INTO paginas (user_id, titulo, descripcion, url, imagen, categoria) VALUES (?, ?, ?, ?, ?, ?)"
);
mysqli_stmt_bind_param($stmt, "isssss", $user_id, $titulo, $descripcion, $url, $imagen, $categoria);
$ok = mysqli_stmt_execute($stmt);

if (!$ok) {
    echo json_encode(["error" => "Error al guardar: " . mysqli_error($conexion)]);
} else {
    echo json_encode(["mensaje" => "Sistema publicado en la vidriera correctamente."]);
}
