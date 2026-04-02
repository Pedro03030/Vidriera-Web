<?php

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


