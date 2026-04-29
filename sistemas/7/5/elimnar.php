<?php
include("Conexion.php");

$id = $_POST["id"];
$response = [];

if (!is_numeric($id) || $id <= 0) {
    $response["mensaje"] = "El ID debe ser un número positivo.";
    echo json_encode($response);
    exit;
}

$verificar = "SELECT * FROM usuarios WHERE id = $id";
$resultado = mysqli_query($conexion, $verificar);

if (mysqli_num_rows($resultado) == 0) {
    $response["mensaje"] = "ID no existente.";
} else {
    $borrar = "DELETE FROM usuarios WHERE id = $id";
    if (mysqli_query($conexion, $borrar)) {
        $response["mensaje"] = "Registro borrado exitosamente.";
    } else {
        $response["mensaje"] = "Error al borrar: " . mysqli_error($conexion);
    }
}

echo json_encode($response);
?>
