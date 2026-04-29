<?php
include("conexion.php"); // conexión a la base de datos

$sql = "SELECT AVG(nota) AS promedio FROM notas"; // columna: nota
$resultado = mysqli_query($conexion, $sql);

if ($resultado) {
    $fila = mysqli_fetch_assoc($resultado);
    $promedio = $fila['promedio'];
    echo "El promedio general de las notas es: " . number_format($promedio, 2);
} else {
    echo "Error en la consulta: " . mysqli_error($conexion);
}

mysqli_close($conexion);
?>
