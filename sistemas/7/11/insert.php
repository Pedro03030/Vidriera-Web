<?php 
    include("conexion.php");

    $nombre = $_POST["nombre"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"]; 

    if(strlen($nombre) < 0){
        die("El nombre no puede estar vacio");
    }
    if (strlen($precio < 0)){
    die("El precio debe ser mayor a 0");
    }

    if (!ctype_digit($stock) || intval($stock) <= 0) {

    die("El stock debe ser un número entero positivo");
    }
    $sql = "INSERT INTO productos (nombre, precio,stock) VALUES ('$nombre', '$precio','$stock')";

    if (mysqli_query($conexion, $sql)) {
        echo "Datos insertados correctamente.";
    } else {
        echo "Algo salió mal: " . mysqli_error($conexion);
    }
    
//ctype_digit  :Es una función que verifica si todos los caracteres de una cadena son dígitos (0 a 9).

//intval  :Convierte una variable a un entero.
?>


