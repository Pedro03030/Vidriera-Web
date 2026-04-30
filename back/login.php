<?php
ini_set('session.cookie_path', '/');
session_start();
include("conexion.php");

$email         = $_POST['email']         ?? '';
$password_hash = $_POST['password_hash'] ?? '';
$redirect      = $_POST['redirect']      ?? '';

if (!$email || !$password_hash) {
    echo json_encode(["error" => "Completá todos los campos."]);
    exit();
}

$stmt = mysqli_prepare($conexion, "SELECT id, nombre, email, password_hash, rol FROM usuarios WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    echo json_encode(["error" => "Email o contraseña incorrectos."]);
    exit();
}

// Soporte para contraseñas hasheadas (nuevas) y en texto plano (usuarios viejos)
$ok = false;
if (password_verify($password_hash, $user['password_hash'])) {
    // Contraseña hasheada correctamente
    $ok = true;
} elseif ($password_hash === $user['password_hash']) {
    // Contraseña en texto plano (usuarios registrados antes del fix)
    // Aprovechar para actualizarla a hash
    $nuevoHash = password_hash($password_hash, PASSWORD_DEFAULT);
    $upd = mysqli_prepare($conexion, "UPDATE usuarios SET password_hash = ? WHERE id = ?");
    mysqli_stmt_bind_param($upd, "si", $nuevoHash, $user['id']);
    mysqli_stmt_execute($upd);
    $ok = true;
}

if (!$ok) {
    echo json_encode(["error" => "Email o contraseña incorrectos."]);
    exit();
}

// Iniciar sesión
$_SESSION['user_id'] = $user['id'];
$_SESSION['nombre']  = $user['nombre'];
$_SESSION['email']   = $user['email'];
$_SESSION['rol']     = $user['rol'];

// Determinar redirección según rol
if ($redirect) {
    $redirigir = urldecode($redirect);
} elseif ($user['rol'] === 'admin') {
    $redirigir = 'lista.php';
} elseif ($user['rol'] === 'alumno') {
    $redirigir = 'panel_alumno.php';
} else {
    $redirigir = 'principal.php';
}

echo json_encode([
    "mensaje"   => "Sesión iniciada correctamente.",
    "redirigir" => $redirigir
]);
?>