<?php
ini_set('session.cookie_path', '/');

session_start();
include("conexion.php");

if (!isset($_SESSION['user_id']) || $_SESSION['rol'] !== 'admin') {
    echo json_encode([]);
    exit();
}

$result = mysqli_query($conexion,
    "SELECT p.id, p.titulo, p.descripcion, p.url, p.imagen, p.categoria, p.estado, p.destacado,
            u.nombre AS alumno
     FROM paginas p
     JOIN usuarios u ON u.id = p.user_id
     ORDER BY p.id DESC"
);

$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}
echo json_encode($items);