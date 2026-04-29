<?php
include("conexion.php");
if (isset($_POST['registrar'])) {
if (trim($_POST['nombre']) >= 1) {
$nombre = trim($_POST['nombre']);
$id = trim($_POST['id']);
$imagen = addslashes(file_get_contents($_FILES['imagen']['tmp_name']));
$consulta = "INSERT INTO pokemons (nombre, id, imagen) VALUES ('$nombre', '$id', '$imagen')";
$resultado = mysqli_query($con, $consulta) or die(mysqli_error($con));
if ($resultado) {
?>
<p style="color: yellow; font-size: 18px;">¡Datos ingresados correctamente!</p>
<?php
} else {
?>
<p style="color: yellow; font-size: 18px;">¡Ups ha ocurrido un error!</p>
<?php
}
} else{
?>
<p style="color: yellow; font-size: 18px;"> ¡Por favor complete los campos!</p>
<?php
}
}
?>