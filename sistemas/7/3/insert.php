<?php 
    include("conexion.php");

    $nombre = $_POST["nombre"];
    $precio = $_POST["precio"]; 

    if(strlen($nombre) <= 0){
        die("El nombre no puede estar vacio");
    }
    if(strlen($precio) <= 0){
        die("La precio debe tener al menos 1 caracter.");
    }

    $sql = "INSERT INTO productos (nombre, precio) VALUES ('$nombre', '$precio')";

    if (mysqli_query($conexion, $sql)) {
        echo "Datos insertados correctamente.";
    } else {
        echo "Algo salió mal: " . mysqli_error($conexion);
    }
    // strlen (Es para obtener la longitud de un texto)Z
?>
