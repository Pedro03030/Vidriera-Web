<?php
include("conexion.php");

// Consulta a la base de datos
$consulta = "SELECT * FROM mensaje";
$resultado = mysqli_query($conexion, $consulta);

$usuarios = [];

if ($resultado->num_rows > 0) {
    while($fila = mysqli_fetch_assoc($resultado)) {
        $usuarios[] = $fila;
    }
}

// Devolver JSON
header('Content-Type: application/json');
echo json_encode($usuarios);
?>
