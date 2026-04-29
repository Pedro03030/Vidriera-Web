<?php 
    include("conexion.php");

    $pais = $_POST["pais"];
    $ciudad = $_POST["ciudad"];

    if(strlen($ciudad) < 1){
        die("Cuidad o Pais no puede estar vacío.");
    }

    $consulta = $conexion->prepare("SELECT COUNT(*) FROM cuidades WHERE ciudad = ? AND pais = ?");
    $consulta->bind_param("ss", $ciudad, $pais); // ss son los tipos de datos para ciudad y pais (string)
    $consulta->execute(); // Ejecutar la consulta
    $consulta->bind_result($existe); // Obtener el resultado
    $consulta->fetch(); 
    $consulta->close();

    if ($existe > 0) {
    die("La combinación Ciudad-País ya existe en la base de datos.");
}
    $sql = "INSERT INTO cuidades (ciudad, pais) VALUES ('$ciudad', '$pais')";

    if (mysqli_query($conexion, $sql)) {
        echo "Datos insertados correctamente.";
    } else {
        echo "Algo salió mal: " . mysqli_error($conexion);
    }
    //bind_result :Es para enlazar variables a los resultados de una consulta preparada
    //fetch :Es para obtener los resultados de una consulta preparada
    ?>
