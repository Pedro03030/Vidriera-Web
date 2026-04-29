<?php
include("conexion.php");

$nombre = $_POST['nombre'];

$sql = "SELECT nombre FROM `usuarios` WHERE nombre = '$nombre'";

if(strlen($nombre) < 3){
    die("El nombre debe tener 3 caracteres o más");
}

if (mysqli_query($conexion, $sql)){
echo "<table border='1'>
    <tr>
     <th>Nombre</th>
    </tr>";
$resultado = mysqli_query($conexion, $sql);

if ($resultado->num_rows > 0) {
    while($row = mysqli_fetch_assoc($resultado)) {
        echo "<tr>
            <td>" . $row["nombre"] . "</td>
        </tr>";
    }
} else {
    echo "<tr><td>No hay coincidencias</td></tr>";
}

}else{
    echo "No hay coincidencias";
}
//row 
?>