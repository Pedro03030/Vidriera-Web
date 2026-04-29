<?php
include 'conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Preparar y ejecutar la consulta de eliminación
    $sql = "DELETE FROM pokemons WHERE id = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        echo "Pokemon eliminado exitosamente.";
    } else {
        echo "Error al eliminar el Pokemon: " . $con->error;
    }

    $stmt->close();
    $con->close();

    // Redirigir de vuelta a la página de equipos
    header("Location: modificar.php");
    exit();
} else {
    echo "ID no proporcionado.";
}
?>