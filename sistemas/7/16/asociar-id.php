<?php
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $producto_id = intval($_POST["producto_id"]);
    $categoria_id = intval($_POST["categoria_id"]);

    $resultado = $conexion->prepare("INSERT INTO producto_categoria (producto_id, categoria_id) VALUES (?, ?)");
     $resultado->bind_param("ii", $producto_id, $categoria_id);

    if ( $resultado->execute()) {
        echo "Producto asociado a la categoría correctamente.";
    } else {
        echo "Hubo un error en asociar la categoria" .  $resultado->error; 

    }
}

//linea 4 verifica si el formulario fue enviado mediante POST
//linea 6 y 7 obtienen y convierten a entero los valores enviados desde el formulario por si llegan datos no numericos
// ii (es para indicar que ambos parametros son enteros)

?>
