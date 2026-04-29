<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Modificar</title>
    
    <!-- Tu CSS personalizado -->
    <link rel="stylesheet" href="CSS/modificar.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS (después de tu CSS para que no lo pise) -->
    <link rel="stylesheet" href="bootstrap-5.3.3-dist/css/bootstrap.min.css">

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

    <table class="tabla-personalizada">
        <tr>
            <th>Imagen</th>
            <th>Cambiar Imagen</th>
            <th>Nombre</th>
            <th>Nro</th>
            <th>Modificar</th>
            <th>Eliminar</th>
        </tr>
        
        <?php
        include('conexion.php');
        $sql = "SELECT * FROM pokemons";
        $result = $con->query($sql);

        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $id = $_POST["id"];
            $nombre = $_POST["nombre"];

            if (!empty($_FILES['imagen']['tmp_name'])) {
                $imagen = addslashes(file_get_contents($_FILES['imagen']['tmp_name']));
                $sql = "UPDATE pokemons SET nombre='$nombre', imagen='$imagen' WHERE id=$id";
            } else {
                $sql = "UPDATE pokemons SET nombre='$nombre' WHERE id=$id";
            }

            if ($con->query($sql) === TRUE) {
                echo "Datos actualizados correctamente.";
            } else {
                echo "Error al actualizar datos: " . $con->error;
            }
        }

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<form method='post' enctype='multipart/form-data' action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "'>";
                echo "<td><img src='ver_imagen.php?id=" . $row["id"] . "' class='poke-img'></td>";
                echo "<td><input type='file' name='imagen'></td>";
                echo "<td><input type='text' name='nombre' value='" . $row["nombre"] . "' class='input-text'></td>";
                echo "<td><input type='number' name='id' value='" . $row["id"] . "' class='input-number'></td>";
                echo "<td><button type='submit' class='btn-modificar'>Modificar</button></td>";
                echo "<td><a href='proceso_eliminar.php?id=" . $row["id"] . "' class='btn-eliminar-fila'>Eliminar</a></td>";
                echo "</form>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6'>No hay datos</td></tr>";
        }
        $con->close();
        ?>
    </table>

    <a href="pokedex.php" class="Retroceso">
        <img src="IMG/Retroceso.png" alt="Retroceder" class="img-Retroceso">
    </a>    

</body>
</html>
