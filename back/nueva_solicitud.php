<?php
ini_set('session.cookie_path', '/');

session_start();
include("conexion.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Sesión no iniciada."]);
    exit();
}

$user_id     = $_SESSION['user_id'];
$tipo        = $_POST['tipo']        ?? 'otro';
$titulo      = $_POST['titulo']      ?? '';
$descripcion = $_POST['descripcion'] ?? '';
$referencia  = $_POST['referencia']  ?? '';
$plazo       = $_POST['plazo']       ?? 'sin_urgencia';
$presupuesto = intval($_POST['presupuesto'] ?? 0);
$notas       = $_POST['notas']       ?? '';

if (!$titulo || !$descripcion) {
    echo json_encode(["error" => "Título y descripción son obligatorios."]);
    exit();
}

$stmt = mysqli_prepare($conexion,
    "INSERT INTO solicitudes (user_id, tipo, titulo, descripcion, referencia, plazo, presupuesto, notas, estado)
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pendiente')"
);
mysqli_stmt_bind_param($stmt, "isssssis",
    $user_id, $tipo, $titulo, $descripcion, $referencia, $plazo, $presupuesto, $notas
);
$ok = mysqli_stmt_execute($stmt);

if (!$ok) {
    echo json_encode(["error" => "Error al guardar: " . mysqli_error($conexion)]);
} else {
    echo json_encode(["mensaje" => "Solicitud enviada correctamente."]);
}
