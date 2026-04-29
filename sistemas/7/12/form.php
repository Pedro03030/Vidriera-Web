<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filtrar productos por precio</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <form id="formFiltro">
        <label>Precio máximo:</label>
        <input type="number" name="precio_max" required>
        <button type="submit">Filtrar</button>
    </form>

    <div id="resultado"></div>

    <script>
        $(document).ready(function(){
            $("#formFiltro").on("submit", function(e){
                e.preventDefault(); // evita que se recargue la página

                $.ajax({
                    url: "filtro.php",
                    method: "POST",
                    data: $(this).serialize(), // manda el precio_max
                    success: function(respuesta){
                        $("#resultado").html(respuesta);
                    },
                    error: function(){
                        $("#resultado").html("<p style='color:red;'>Error en la consulta.</p>");
                    }
                });
            });
        });
    </script>
</body>
</html>
1