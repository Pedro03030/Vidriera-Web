<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert de usuarios</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <form id="formUsuarios">
        <input type="text" name="nombre" placeholder="Nombre y Apellido" required>
        <input type="number" name="edad" placeholder="Edad" required>
        <input type="text" name="email" placeholder="Email" required>
        <button type="submit" id="boton">Enviar</button>
    </form>

    <div id="respuesta"></div>

    <script>
        $(document).ready(function(){
            $("#formUsuarios").on("submit", function(e){
                e.preventDefault(); // evita recargar la página

                $.ajax({
                    url: "insert.php",
                    method: "POST",
                    data: $(this).serialize(), // serializa los datos del form
                    success: function(response){
                        $("#respuesta").html("<p style='color:green;'>"+response+"</p>");
                        $("#formUsuarios")[0].reset(); // limpia el formulario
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
