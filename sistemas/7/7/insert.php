<?php 
    include("conexion.php");

    $nombre = $_POST["nombre"];
    $email = $_POST["email"];
    $mensaje = $_POST["mensaje"];
    $fecha = $_POST["fecha"];

    if(strlen($nombre) < 1){
        die("El nombre debe tener al menos 1 caracter.");
    }
    if(strlen($mensaje) <= 10){
        die("El Mensaje debe tener al menos 10 caracter.");
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        die("El email no es válido.");
    }
    if(strlen($fecha) <1){
        die("la fecha no puede estar vacía.");
    }

    $sql = "INSERT INTO mensaje (nombre, email, mensaje, fecha ) VALUES ('$nombre','$email', '$mensaje', '$fecha')";

    if (mysqli_query($conexion, $sql)) {
        echo "Datos insertados correctamente.";
    } else {
        echo "Algo salió mal: " . mysqli_error($conexion);
    }
    ?>
