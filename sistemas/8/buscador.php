<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pokedex</title>

  <!-- Fuente estilo Pokémon -->
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="bootstrap-5.3.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap-5.3.3-dist/js/bootstrap.min.js">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="CSS/buscador.css">

</head>
<body>

  <!-- NAVBAR con buscador -->
  <nav class="navbar">
    <div class="search-box">
      <form class="pokemon-form" role="search" method="GET">
        <input type="search" name="busqueda" placeholder="Id o Nombre">
        <button type="submit">Buscar</button>
      </form>
    </div>
  </nav>

  <br>
  <br>
  <br>
  <br>
  <br>
        <table>
            <tr>
                <th>Imagen</th>
                <th>Nombre</th>
                <th>Nro</th>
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




                // Búsqueda (Permite buscar ids y nombres)
                $filtro = "";
                if (isset($_GET['busqueda']) && !empty($_GET['busqueda'])) {
                    $busqueda = $con->real_escape_string($_GET['busqueda']);
                    $filtro = "WHERE id LIKE '%$busqueda%' OR nombre LIKE '%$busqueda%'";
                }

                $sql = "SELECT * FROM pokemons $filtro";
                $result = $con->query($sql);

                if ($result->num_rows > 0) {
                    while($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<form method='post' enctype='multipart/form-data' action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "'>";
                        echo "<td><img src='ver_imagen.php?id=" . $row["id"] . "' class='poke-img'></td>";
                        echo "<td>" . htmlspecialchars($row["nombre"]) . "</td>";
                        echo "<td>" . $row["id"] . "</td>";
                        echo "</form>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>No se encontraron resultados</td></tr>";
                }
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<form method='post' enctype='multipart/form-data' action='" . htmlspecialchars($_SERVER["PHP_SELF"]) . "'>";
                    echo "<td><img src='ver_imagen.php?id=" . $row["id"] . "' class='poke-img'></td>";
                    echo "<td name='nombre' >" . $row["nombre"] . "</td>";
                    echo "<td name='id' >" . $row["id"] . "</td>";
                    echo "</form>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='6'>No hay datos</td></tr>";
            }
            $con->close();
            ?>
        </table>


  <!-- Botón de retroceso -->
  <a href="pokedex.php" class="Retroceso">
    <img src="IMG/Retroceso.png" alt="Retroceder" class="img-Retroceso">
  </a>

</body>
</html>