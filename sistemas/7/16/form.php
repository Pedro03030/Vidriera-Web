<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Asociar Producto a Categoría</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h2>Asociar Producto a Categoría</h2>

    <form id="formAsociar">
        <label for="producto_id">ID del Producto:</label><br>
        <input type="number" name="producto_id" id="producto_id" required><br><br>

        <label for="categoria_id">ID de la Categoría:</label><br>
        <input type="number" name="categoria_id" id="categoria_id" required><br><br>

        <button type="submit">Enviar</button>
    </form>

    <div id="respuesta"></div>

    <script>
        $(document).ready(function(){
            $("#formAsociar").on("submit", function(e){
                e.preventDefault();

                $.ajax({
                    url: "asociar-id.php",
                    method: "POST",
                    data: $(this).serialize(),
                    success: function(respuesta){
                        $("#respuesta").html("<p style='color:green;'>" + respuesta + "</p>");
                        $("#formAsociar")[0].reset(); // limpia el formulario
                    },
                    error: function(){
                        $("#respuesta").html("<p style='color:red;'>Error al asociar el producto.</p>");
                    }
                });
            });
        });
    </script>
</body>
</html>
