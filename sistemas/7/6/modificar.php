<?php
include("conexion.php");

$id = $_POST['id'];
$edad = $_POST['edad'];

if ($edad < 1 || $edad > 120) {
    die("La edad debe estar entre 1 y 120.");
}


$consulta = "SELECT * FROM usuarios WHERE id = $id";
$resultado = mysqli_query($conexion, $consulta);

if (!$resultado) {
    die("Error en la consulta: " . mysqli_error($conexion));
}

if (mysqli_num_rows($resultado) == 0) {
    die("No se encontró el usuario con ID: $id");
}

$modificar = "UPDATE usuarios SET edad = $edad WHERE id = $id";
if (mysqli_query($conexion, $modificar)) {
    echo "Edad actualizada correctamente.";
} else {
    echo "Error al actualizar la edad: " . mysqli_error($conexion);
}
// mysqli_num_rows (Es para contar la cantidad de filas que tiene una consulta)
?>
