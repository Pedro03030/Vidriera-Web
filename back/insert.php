<?php
<<<<<<< HEAD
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

$stmt = mysqli_prepare($conexion, "INSERT INTO usuarios (nombre, email, password_hash, rol) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, "ssss", $nombre, $email, $password_hash, $rol);
$resultado = mysqli_stmt_execute($stmt);

if (!$resultado) {
    echo json_encode(["error" => mysqli_error($conexion)]);
} else {
    echo json_encode(["mensaje" => "Usuario agregado correctamente."]);
}
=======

include("conexion.php");


$nombre = $_POST['nombre'];
$email = $_POST['email'];
$password_hash = $_POST['password_hash'];
$rol = $_POST['rol'];


$sql = "INSERT INTO usuarios(nombre, email, password_hash, rol) VALUES ('$nombre', '$email', '$password_hash', '$rol')";
$resultado = mysqli_query($conexion, $sql);

if (!$resultado) {
    echo json_encode(["status" => "error", "mensaje" => mysqli_error($conexion)]);
} else {
    echo json_encode(["status" => "ok", "mensaje" => "Datos cargados correctamente"]);
}

?>


>>>>>>> 7d118ae68e7e709aff82bd785532a4fb20050ee6
