<?php
ini_set('session.cookie_path', '/');
session_start();
include("conexion.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "sin_sesion"]);
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = mysqli_prepare($conexion,
    "SELECT id, tipo, titulo, descripcion, plazo, presupuesto, estado,
            DATE_FORMAT(created_at, '%d/%m/%Y %H:%i') AS created_at
     FROM solicitudes
     WHERE user_id = ?
     ORDER BY id DESC"
);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (!$result) {
    echo json_encode(["error" => mysqli_error($conexion)]);
    exit();
}

$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}
echo json_encode($items);