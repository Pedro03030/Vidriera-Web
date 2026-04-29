<?php
$servername="localhost";
$database="20ejerciciosphp";
$username="root";
$password="";

$conexion = mysqli_connect($servername, $username, $password, $database);

if(!$conexion)  
{
    die("conexion fallo". $mysqli_connect_error());
}
?>