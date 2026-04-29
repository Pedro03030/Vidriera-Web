<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Insert de Categorias</title>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <form id="formCategorias" >
        <input type="text" name="nombre" placeholder="Nombre">
       <button type="submit" id="boton">Enviar</button>
    </form>

    <div id="respuesta"></div>

    <script>
        $(document).ready(function(){
            $("#formCategorias").on("submit", function(e){
                e.preventDefault(); // evita recargar la página

                $.ajax({
                    url: "insert.php",
                    method: "POST",
                    data: $(this).serialize(), // serializa los datos del form
                    success: function(response){
                        $("#respuesta").html("<p style='color:green;'>"+response+"</p>");
                        $("#formCategorias")[0].reset(); // limpia el formulario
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