<?php
ini_set('session.cookie_path', '/');

session_start();
include("conexion.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Sesión no iniciada."]);
    exit();
}

$user_id = $_SESSION['user_id'];
$id      = intval($_POST['id'] ?? 0);

if (!$id) {
    echo json_encode(["error" => "ID inválido."]);
    exit();
}

// Obtener la URL para saber si hay carpeta que borrar
$stmt = mysqli_prepare($conexion, "SELECT url FROM paginas WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo json_encode(["error" => "No se encontró la página o no tenés permiso."]);
    exit();
}

// Eliminar carpeta si es un sistema local (sistemas/ID/...)
if (strpos($row['url'], 'sistemas/') === 0) {
    $carpeta = dirname(__DIR__) . "/" . "sistemas/" . $id;
    if (is_dir($carpeta)) {
        // Borrar recursivamente
        $it = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($carpeta, RecursiveDirectoryIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST
        );
        foreach ($it as $f) {
            $f->isDir() ? rmdir($f->getRealPath()) : unlink($f->getRealPath());
        }
        rmdir($carpeta);
    }
}

// Eliminar de la base de datos
$stmt2 = mysqli_prepare($conexion, "DELETE FROM paginas WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt2, "ii", $id, $user_id);
$ok = mysqli_stmt_execute($stmt2);

if (!$ok) {
    echo json_encode(["error" => mysqli_error($conexion)]);
} else {
    echo json_encode(["mensaje" => "Sistema eliminado correctamente."]);
}
