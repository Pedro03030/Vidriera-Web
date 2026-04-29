<<<<<<< HEAD

<?php
ini_set('session.cookie_path', '/');
session_start();
include("conexion.php");



$email         = $_POST['email']         ?? '';
$password_hash = $_POST['password_hash'] ?? '';

if (!$email || !$password_hash) {
    echo json_encode(["error" => "Completá todos los campos."]);
    exit();
}

$stmt = mysqli_prepare($con, "SELECT id, nombre, email, rol FROM usuarios WHERE email = ? AND password_hash = ?");
mysqli_stmt_bind_param($stmt, "ss", $email, $password_hash);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nombre']  = $user['nombre'];
    $_SESSION['email']   = $user['email'];
    $_SESSION['rol']     = $user['rol'];

    // Redirigir según rol
    if ($user['rol'] === 'admin') {
        echo json_encode(["mensaje" => "Bienvenido, " . $user['nombre'] . "!", "redirigir" => "lista.php"]);
    } elseif ($user['rol'] === 'alumno') {
        echo json_encode(["mensaje" => "Bienvenido, " . $user['nombre'] . "!", "redirigir" => "panel_alumno.php"]);
    } elseif ($user['rol'] === 'usuario') {
        $redir = isset($_POST['redirect']) ? $_POST['redirect'] : 'panel_usuario.php';
        echo json_encode(["mensaje" => "Bienvenido, " . $user['nombre'] . "!", "redirigir" => $redir]);
    } else {
        echo json_encode(["error" => "Rol no reconocido."]);
    }
} else {
    echo json_encode(["error" => "Email o contraseña incorrectos."]);
}


=======
<?php
include("conexion.php");

$email = $_POST['email'];
$password_hash = $_POST['password_hash'];

$sql = "SELECT id, nombre, email FROM usuarios WHERE email = '$email' AND password_hash = '$password_hash'";
$result = mysqli_query($con, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $user = mysqli_fetch_assoc($result);
    session_start();
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nombre'] = $user['nombre'];
    $_SESSION['email'] = $user['email'];
    header("Location: recetas.php");
    exit();
}

echo "Email o contraseña incorrectos.";
mysqli_close($con);
>>>>>>> 7d118ae68e7e709aff82bd785532a4fb20050ee6
