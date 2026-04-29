<?php
include("conexion.php");

$consulta = "SELECT * FROM usuarios";
$resultado = mysqli_query($conexion, $consulta);

$usuarios = [];

if ($resultado->num_rows > 0) {
    while($fila = mysqli_fetch_assoc($resultado)) {
        $usuarios[] = $fila; // guarda cada fila en el array
    }
}

echo json_encode($usuarios); // devuelve JSON
?>
