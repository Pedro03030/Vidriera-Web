<?php
ini_set('session.cookie_path', '/');

session_start();
include("conexion.php");

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    echo json_encode(["error" => "Sin permiso."]);
    exit();
}

$id     = intval($_POST['id']     ?? 0);
$estado = $_POST['estado'] ?? '';

$estados_validos = ['pendiente', 'aprobado', 'rechazado'];
if (!$id || !in_array($estado, $estados_validos)) {
    echo json_encode(["error" => "Datos inválidos."]);
    exit();
}

$stmt = mysqli_prepare($conexion, "UPDATE paginas SET estado = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt, "si", $estado, $id);
$ok = mysqli_stmt_execute($stmt);

if ($ok) {
    echo json_encode(["mensaje" => "Estado actualizado."]);
} else {
    echo json_encode(["error" => mysqli_error($conexion)]);
}
