<?php
include("conexion.php");

$email = $_POST['email'];
$password_hash = $_POST['password_hash'];

$sql = "SELECT id, nombre, email FROM usuarios WHERE email = '$email' AND password_hash = '$password_hash'";
$result = mysqli_query($con, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    session_start();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nombre'] = $user['nombre'];
    $_SESSION['email'] = $user['email'];
    header("Location: recetas.php");
    exit();
}

echo "Email o contraseña incorrectos.";
mysqli_close($con);
