<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buscar ciudades</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h2>Buscar ciudades por país</h2>
    <form id="form-filtrar">
        <input type="text" name="pais" id="pais" placeholder="Ingrese el país" required>
        <button type="submit">Enviar</button>
    </form>

    <div id="resultado"></div> <!-- Aquí se mostrarán los resultados -->
    
    <script>
        $(document).ready(function(){
            $("#form-filtrar").on("submit", function(e){
                e.preventDefault(); // Evita recargar la página

                $.ajax({
                    url: "filtrar.php",
                    type: "POST",
                    data: { pais: $("#pais").val() },
                    success: function(respuesta){
                        $("#resultado").html(respuesta);
                    },
                    error: function(){
                        $("#resultado").html("<p style='color:red;'>Error al procesar la solicitud</p>");
                    }
                });
            });
        });
    </script>
</body>
</html>
