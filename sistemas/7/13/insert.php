<?php 
    include("conexion.php");

    $nombre = $_POST["nombre"];
    $fecha = $_POST["fecha"];
    $hora = $_POST["hora"];

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha)) {
    die("Formato de fecha inválido.");
    }

   
    if (!preg_match('/^\d{2}:\d{2}$/', $hora)) {
    die("Formato de hora inválido.");
    }
    $sql = "INSERT INTO turnos (nombre, fecha, hora ) VALUES ('$nombre','$fecha', '$hora')";

    if (mysqli_query($conexion, $sql)) {
        echo "Datos insertados correctamente.";
    } else {
        echo "Algo salió mal: " . mysqli_error($conexion);
    }

    //VALIDACION DE FECHA 
    //  ^\d{4} → 4 dígitos al inicio (año)
    // \d{2} → 2 dígitos (mes)
    //\d{2}$ → 2 dígitos al final (día)

    //VALIDACION DE HORA 
    // ^\d{2} → 2 dígitos (hora).
    //\d{2}$ → 2 dígitos (minutos)
    ?> 
