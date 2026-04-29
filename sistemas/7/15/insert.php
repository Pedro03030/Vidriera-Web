<?php 
    include("conexion.php");

    $nombre = $_POST["nombre"];

    if(strlen($nombre) < 1){
        die("El campo no puede estar vacío.");
    }


    $sql = "INSERT INTO categorias (nombre) VALUES ('$nombre')";

    if (mysqli_query($conexion, $sql)) {
        echo "Datos insertados correctamente.";
    } else {
        echo "Algo salió mal: " . mysqli_error($conexion);
    }
    ?>
