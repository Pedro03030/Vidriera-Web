<?php
ini_set('session.cookie_path', '/');

session_start();
include("conexion.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Sesión no iniciada."]);
    exit();
}

$id      = intval($_POST['id'] ?? 0);
$user_id = $_SESSION['user_id'];

// Solo cancela si es suya y está pendiente
$stmt = mysqli_prepare($conexion,
    "UPDATE solicitudes SET estado='cancelado' WHERE id=? AND user_id=? AND estado='pendiente'"
);
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
$ok = mysqli_stmt_execute($stmt);

echo json_encode($ok ? ["mensaje" => "Cancelada."] : ["error" => "No se pudo cancelar."]);
