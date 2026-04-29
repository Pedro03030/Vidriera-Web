<?php 
    include("conexion.php");

    $alumno = $_POST["alumno"];
    $nota = $_POST["nota"];
 


    if (!is_numeric($nota) || $nota < 1 || $nota > 10) {
    die("La nota debe estar entre 1 y 10.");
    }
    $sql = "INSERT INTO notas (alumno, nota ) VALUES ('$alumno','$nota')";

    if (mysqli_query($conexion, $sql)) {
        echo "Datos insertados correctamente.";
    } else {
        echo "Algo salió mal: " . mysqli_error($conexion);
    }

?>
