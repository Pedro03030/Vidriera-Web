<?php
include("conexion.php");

$pais = $_POST['pais'] ?? '';

if (empty($pais)) {
    die("El país no puede estar vacío");
}

echo "<table border='1'>
<tr>
<th>id</th>
<th>Ciudad</th>
<th>País</th>
</tr>";

$sql = "SELECT * FROM cuidades WHERE pais = '$pais'";
$resultado = mysqli_query($conexion, $sql);

if ($resultado && $resultado->num_rows > 0) {
    while ($row = mysqli_fetch_assoc($resultado)) {
        echo "<tr>
        <td>" . $row["id"] . "</td>
        <td>" . $row["ciudad"] . "</td>
        <td>" . $row["pais"] . "</td>
        </tr>";
    }
} else {
    echo "<tr><td colspan='3'>No hay coincidencias</td></tr>";
}

echo "</table>";
// $resultado && $resultado->num_rows > 0 (Verifica que la consulta se ejecutó correctamente y que hay filas devueltas) 
?>
