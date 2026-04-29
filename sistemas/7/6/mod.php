<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Modificar Edad con AJAX</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
  <h2>Actualizar Edad de Usuario</h2>
  <form id="formModificar">
    <label for="id">ID de usuario:</label>
    <input type="number" name="id" id="id"><br><br>

    <label for="edad">Nueva edad:</label>
    <input type="number" name="edad" id="edad"><br><br>

    <button type="submit">Modificar</button>
  </form>

  <p id="mensaje"></p>

  <script>
    $(document).ready(function(){
      $("#formModificar").on("submit", function(e){
        e.preventDefault(); // evita recargar la página

        $.ajax({
          url: "modificar.php",
          method: "POST",
          data: $(this).serialize(),
          success: function(respuesta){
            $("#mensaje").html(respuesta);
          },
          error: function(){
            $("#mensaje").html("❌ Error en la petición AJAX.");
          }
        });
      });
    });
  </script>
</body>
</html>
