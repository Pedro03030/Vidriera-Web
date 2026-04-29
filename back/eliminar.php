<?php
include("conexion.php");

$id = intval($_POST['id'] ?? 0);
if (!$id) {
    echo json_encode(["error" => "ID inválido."]);
    exit();
}

$stmt = mysqli_prepare($conexion, "DELETE FROM usuarios WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
$ok = mysqli_stmt_execute($stmt);

if (!$ok) {
    echo json_encode(["error" => mysqli_error($conexion)]);
} else {
    echo json_encode(["mensaje" => "Usuario eliminado."]);
}
