<?php
include("conexion.php");

$nombre        = $_POST['nombre']        ?? '';
$email         = $_POST['email']         ?? '';
$password_hash = $_POST['password_hash'] ?? '';
$rol           = $_POST['rol']           ?? 'usuario';

if (!$nombre || !$email || !$password_hash) {
    echo json_encode(["error" => "Completá todos los campos."]);
    exit();
}

// Verificar email duplicado
$check = mysqli_prepare($conexion, "SELECT id FROM usuarios WHERE email = ?");
mysqli_stmt_bind_param($check, "s", $email);
mysqli_stmt_execute($check);
mysqli_stmt_store_result($check);
if (mysqli_stmt_num_rows($check) > 0) {
    echo json_encode(["error" => "Ya existe un usuario con ese email."]);
    exit();
}

// Hashear la contraseña correctamente
$hashed = password_hash($password_hash, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conexion, "INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $nombre, $email, $hashed, $rol);
$resultado = mysqli_stmt_execute($stmt);

if (!$resultado) {
    echo json_encode(["error" => mysqli_error($conexion)]);
} else {
    echo json_encode(["mensaje" => "Usuario agregado correctamente."]);
}
?>