<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar turnos</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <form id="formTurnos">
        <input type="date" name="fecha" required>
        <input type="submit" value="Mostrar turnos">
    </form>

    <div id="resultado"></div>

    <script>
        $(document).ready(function(){
            $("#formTurnos").on("submit", function(e){
                e.preventDefault();

                $.ajax({
                    url: "", // se manda al mismo archivo
                    method: "POST",
                    data: $(this).serialize(),
                    success: function(respuesta){
                        $("#resultado").html(respuesta);
                    },
                    error: function(){
                        $("#resultado").html("<p style='color:red;'>Error al consultar turnos.</p>");
                    }
                });
            });
        });
    </script>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        include("conexion.php");

        $fecha = $_POST["fecha"];

        $sql = "SELECT * FROM turnos WHERE fecha = '$fecha' ORDER BY hora ASC";
        $resultado = mysqli_query($conexion, $sql);

        if (mysqli_num_rows($resultado) > 0) {
            echo "<h3>Turnos para el día $fecha:</h3>";
            echo "<table border='1'>
                    <tr>
                        <th>Nombre</th>
                        <th>Fecha</th>
                        <th>Hora</th>
                    </tr>";
            while ($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>
                        <td>{$fila['nombre']}</td>
                        <td>{$fila['fecha']}</td>
                        <td>{$fila['hora']}</td>
                      </tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No hay turnos para esa fecha.</p>";
        }
    }
    ?>
</body>
</html>
