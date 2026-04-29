<?php
include("conexion.php");

$sql = "SELECT opcion, COUNT(*) as total FROM encuesta GROUP BY opcion ORDER BY opcion"; 
$resultado = $conexion->query($sql);

echo "<h2>Conteo de Respuestas</h2>";
echo "<ul>";
for ($i = 1; $i <= 5; $i++) { // crea un bucle para recorrer las opciones de 1 a 5
    $contador = 0;
    if ($resultado) {
        $resultado->data_seek(0); // resetear puntero
        while ($fila = $resultado->fetch_assoc()) {
            if ($fila["opcion"] == $i) {
                $contador = $fila["total"];
                break;
            }
        }
    }
    echo "<li>Opción $i: $contador votos</li>";
}
echo "</ul>";
//linea 12 (Es para contar la cantidad de filas que tiene una consulta)
?>
