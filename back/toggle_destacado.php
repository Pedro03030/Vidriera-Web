<?php
ini_set('session.cookie_path', '/');
session_start();
include("conexion.php");

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    echo json_encode(["error" => "Sin permiso."]);
    exit();
}

$id         = intval($_POST['id'] ?? 0);
$destacado  = intval($_POST['destacado'] ?? 0); // 0 o 1

if (!$id) {
    echo json_encode(["error" => "ID inválido."]);
    exit();
}

$stmt = mysqli_prepare($conexion, "UPDATE paginas SET destacado = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "ii", $destacado, $id);
$ok = mysqli_stmt_execute($stmt);

if ($ok) {
    echo json_encode(["ok" => true, "destacado" => $destacado]);
} else {
    echo json_encode(["error" => mysqli_error($conexion)]);
}
