<?php
include 'conexion.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "SELECT imagen FROM pokemons WHERE id = $id";
    $result = $con->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        header("Content-Type: image/png");
        echo $row["imagen"];
    } else {
        echo "Imagen no encontrada.";
    }
}

$con->close();
?>