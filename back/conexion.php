<?php
$servername = "localhost";
$database = "vidriera";
$username = "root";
$password = "";

$conexion = mysqli_connect($servername, $username, $password, $database);
$con = $conexion;

if (!$conexion) {
    die("conexion fallo" . mysqli_connect_error());
}
?>
