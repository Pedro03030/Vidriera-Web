<?php
ini_set('session.cookie_path', '/');
session_start();
include("conexion.php");

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Sesión no iniciada."]);
    exit();
}

$user_id     = $_SESSION['user_id'];
$titulo      = trim($_POST['titulo']      ?? '');
$descripcion = trim($_POST['descripcion'] ?? '');
$categoria   = trim($_POST['categoria']   ?? 'general');
$imagen      = trim($_POST['imagen']      ?? '');

if (!$titulo) {
    echo json_encode(["error" => "El nombre del sistema es obligatorio."]);
    exit();
}

if (!isset($_FILES['archivo']) || $_FILES['archivo']['error'] !== UPLOAD_ERR_OK) {
    $errores = [
        UPLOAD_ERR_INI_SIZE   => "El archivo supera el límite del servidor.",
        UPLOAD_ERR_FORM_SIZE  => "El archivo supera el límite del formulario.",
        UPLOAD_ERR_PARTIAL    => "El archivo se subió parcialmente.",
        UPLOAD_ERR_NO_FILE    => "No se seleccionó ningún archivo.",
        UPLOAD_ERR_NO_TMP_DIR => "Falta carpeta temporal.",
        UPLOAD_ERR_CANT_WRITE => "No se pudo escribir en disco.",
    ];
    $cod = $_FILES['archivo']['error'] ?? UPLOAD_ERR_NO_FILE;
    echo json_encode(["error" => $errores[$cod] ?? "Error al subir el archivo."]);
    exit();
}

// Validar extensión ZIP
$ext  = strtolower(pathinfo($_FILES['archivo']['name'], PATHINFO_EXTENSION));
$mime = mime_content_type($_FILES['archivo']['tmp_name']);
if ($ext !== 'zip' || !in_array($mime, ['application/zip','application/x-zip-compressed','application/octet-stream'])) {
    echo json_encode(["error" => "Solo se aceptan archivos .zip."]);
    exit();
}

// Validar tamaño (máx 50 MB)
if ($_FILES['archivo']['size'] > 50 * 1024 * 1024) {
    echo json_encode(["error" => "El archivo no puede superar 50 MB."]);
    exit();
}

// Insertar en DB para obtener ID
$stmt = mysqli_prepare($conexion,
    "INSERT INTO paginas (user_id, titulo, descripcion, url, imagen, categoria) VALUES (?, ?, ?, '', ?, ?)"
);
mysqli_stmt_bind_param($stmt, "issss", $user_id, $titulo, $descripcion, $imagen, $categoria);
if (!mysqli_stmt_execute($stmt)) {
    echo json_encode(["error" => "Error al guardar: " . mysqli_error($conexion)]);
    exit();
}
$pagina_id = mysqli_insert_id($conexion);

// Crear carpeta destino
$base_dir = dirname(__DIR__) . "/sistemas";
$dest_dir = $base_dir . "/" . $pagina_id;
if (!is_dir($base_dir)) mkdir($base_dir, 0755, true);
if (!is_dir($dest_dir)) mkdir($dest_dir, 0755, true);

// Descomprimir ZIP
$zip = new ZipArchive();
if ($zip->open($_FILES['archivo']['tmp_name']) !== true) {
    mysqli_query($conexion, "DELETE FROM paginas WHERE id = $pagina_id");
    rmdir($dest_dir);
    echo json_encode(["error" => "No se pudo abrir el archivo ZIP."]);
    exit();
}

// Extraer — permitir PHP, HTML, CSS, JS, imágenes, etc.
// Solo bloquear ejecutables del sistema operativo
$bloqueados = ['exe','sh','bat','cmd','cgi','pl','py','rb'];
$extraidos  = 0;
for ($i = 0; $i < $zip->numFiles; $i++) {
    $entry = $zip->getNameIndex($i);
    // Bloquear path traversal
    if (strpos($entry, '..') !== false || $entry[0] === '/') continue;
    $entry_ext = strtolower(pathinfo($entry, PATHINFO_EXTENSION));
    if (in_array($entry_ext, $bloqueados)) continue;
    $zip->extractTo($dest_dir, $entry);
    $extraidos++;
}
$zip->close();

if ($extraidos === 0) {
    rmdir($dest_dir);
    mysqli_query($conexion, "DELETE FROM paginas WHERE id = $pagina_id");
    echo json_encode(["error" => "El ZIP no contiene archivos válidos."]);
    exit();
}

// Si el ZIP vino con carpeta raíz, detectarla y mover contenido afuera
$items = scandir($dest_dir);
$items = array_diff($items, ['.','..']);
if (count($items) === 1) {
    $unico = reset($items);
    $subdir = $dest_dir . "/" . $unico;
    if (is_dir($subdir)) {
        // Mover contenido de subcarpeta a dest_dir
        $sub_items = scandir($subdir);
        foreach ($sub_items as $si) {
            if ($si === '.' || $si === '..') continue;
            rename($subdir . "/" . $si, $dest_dir . "/" . $si);
        }
        rmdir($subdir);
    }
}

// Detectar archivo de entrada: primero PHP, luego HTML
$entry_file = "";
$prioridad  = ["index.php","index.html","index.htm","home.php","home.html","main.php","main.html"];
foreach ($prioridad as $p) {
    if (file_exists($dest_dir . "/" . $p)) { $entry_file = $p; break; }
}
if (!$entry_file) {
    // Buscar cualquier .php o .html
    foreach (glob($dest_dir . "/*.php") as $f) { $entry_file = basename($f); break; }
}
if (!$entry_file) {
    foreach (glob($dest_dir . "/*.html") as $f) { $entry_file = basename($f); break; }
}
if (!$entry_file) $entry_file = "index.php";

// Crear .htaccess para asegurar que PHP se ejecute correctamente
$htaccess = "Options -Indexes\nDirectoryIndex " . $entry_file . " index.php index.html\n";
file_put_contents($dest_dir . "/.htaccess", $htaccess);

// URL para servir el sistema
$url_sistema = "sistemas/" . $pagina_id . "/" . $entry_file;

// Actualizar URL en DB
$stmt2 = mysqli_prepare($conexion, "UPDATE paginas SET url = ? WHERE id = ?");
mysqli_stmt_bind_param($stmt2, "si", $url_sistema, $pagina_id);
mysqli_stmt_execute($stmt2);

echo json_encode([
    "mensaje"   => "Sistema subido correctamente. Quedará visible cuando el administrador lo apruebe.",
    "pagina_id" => $pagina_id,
    "url"       => $url_sistema,
    "archivos"  => $extraidos
]);
