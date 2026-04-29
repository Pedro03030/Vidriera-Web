<?php 
    include("conexion.php");

    $nombre = $_POST["nombre"];
    $edad = $_POST["edad"];
    $email = $_POST["email"];

    if(strlen($nombre) < 1){
        die("El nombre y apellido debe tener al menos 1 caracter.");
    }
    if(strlen($edad) <= 0){
        die("La edad debe tener al menos 1 caracter.");
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        die("El email no es válido.");
    }

    $sql = "INSERT INTO usuarios (nombre, edad, email) VALUES ('$nombre', '$edad', '$email')";

    if (mysqli_query($conexion, $sql)) {
        echo "Datos insertados correctamente.";
    } else {
        echo "Algo salió mal: " . mysqli_error($conexion);
    }
    // strlen (Es para obtener la longitud de un texto)
    // filter_var y FILTER_VALIDATE_EMAIL (es para validar datos en este caso un email)
    ?>