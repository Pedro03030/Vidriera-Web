<?php
ini_set('session.cookie_path', '/');

session_start();
include("conexion.php");

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    echo json_encode(["error" => "Sin permisos."]);
    exit();
}

$id     = intval($_POST['id']     ?? 0);
$estado = $_POST['estado']        ?? '';
$validos = ['pendiente','en_proceso','completado','cancelado'];

if (!$id || !in_array($estado, $validos)) {
    echo json_encode(["error" => "Datos inválidos."]);
    exit();
}

$stmt = mysqli_prepare($conexion, "UPDATE solicitudes SET estado=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "si", $estado, $id);
$ok = mysqli_stmt_execute($stmt);

echo json_encode($ok ? ["mensaje" => "Estado actualizado."] : ["error" => mysqli_error($conexion)]);
