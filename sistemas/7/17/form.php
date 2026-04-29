<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Encuesta Rápida</title>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <h2>Encuesta Rápida</h2>
    <form id="formEncuesta">
        <label>Seleccione una opción (1 a 5):</label><br>
        <select name="opcion" required>
            <option value="">Seleccione</option>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
        </select><br><br>
        <button type="submit" id="boton">Enviar</button>
    </form>

    <div id="respuesta"></div>

    <script>
        $(document).ready(function(){
            $("#formEncuesta").on("submit", function(e){
                e.preventDefault(); // evita recargar la página

                $.ajax({
                    url: "insert.php",
                    method: "POST",
                    data: $(this).serialize(), // serializa los datos del form
                    success: function(response){
                        $("#respuesta").html("<p style='color:green;'>"+response+"</p>");
                        $("#formEncuesta")[0].reset(); // limpia el formulario
                    },
                    error: function(){
                        $("#respuesta").html("<p style='color:red;'>Error en la solicitud AJAX.</p>");
                    }
                });
            });
        });
    </script>
</body>
</html>