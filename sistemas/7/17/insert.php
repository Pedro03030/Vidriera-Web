<?php
include("conexion.php"); 

if ($_SERVER["REQUEST_METHOD"] == "POST") { // Verifica si el formulario fue enviado

    $opcion = $_POST ["opcion"];

    
    if ($opcion < 1 || $opcion > 5) {
        echo "Opción inválida. Debe elegir un número entre 1 y 5.";
    } else {
        // Insertar en la tabla encuesta
        $consulta = $conexion->prepare("INSERT INTO encuesta (opcion) VALUES (?)");
        $consulta->bind_param("i", $opcion); 
        if ($consulta->execute()) {
            echo "Respuesta guardada correctamente.";
        } else {
            echo "Error al guardar la respuesta.";
        }
    }
}
// i (es un entero) es el tipo de dato para la opción
?>