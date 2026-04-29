<?php
include("conexion.php");

$id     = intval($_POST['id']            ?? 0);
$nombre = $_POST['nombre']               ?? '';
$email  = $_POST['email']                ?? '';
$pass   = $_POST['password_hash']        ?? '';
$rol    = $_POST['rol']                  ?? 'usuario';

if (!$id || !$nombre || !$email) {
    echo json_encode(["error" => "Datos incompletos."]);
    exit();
}

if ($pass !== '') {
    $stmt = mysqli_prepare($conexion, "UPDATE usuarios SET nombre=?, email=?, password_hash=?, rol=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "ssssi", $nombre, $email, $pass, $rol, $id);
} else {
    $stmt = mysqli_prepare($conexion, "UPDATE usuarios SET nombre=?, email=?, rol=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssi", $nombre, $email, $rol, $id);
}

$ok = mysqli_stmt_execute($stmt);
if (!$ok) {
    echo json_encode(["error" => mysqli_error($conexion)]);
} else {
    echo json_encode(["mensaje" => "Usuario actualizado correctamente."]);
}
