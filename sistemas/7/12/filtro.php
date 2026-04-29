<?php
include("conexion.php");

$precio_max = $_POST['precio_max'];

// Validación: que sea numérico y mayor a 0
if (!is_numeric($precio_max) || $precio_max <= 0) {
    die("El precio debe ser un número positivo.");
}

// Consulta: productos con precio menor al ingresado
$sql = "SELECT * FROM productos WHERE precio < $precio_max";
$resultado = mysqli_query($conexion, $sql);

if (mysqli_num_rows($resultado) > 0) {
    echo "<h2>Productos con precio menor a $precio_max</h2>";
    echo "<table border='1'>
            <tr><th>Nombre</th><th>Precio</th><th>Stock</th></tr>";
    while ($fila = mysqli_fetch_assoc($resultado)) {
        echo "<tr>
                <td>{$fila['nombre']}</td>
                <td>{$fila['precio']}</td>
                <td>{$fila['stock']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No se encontraron productos con precio menor a $precio_max.";
}
?>
