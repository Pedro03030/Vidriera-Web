<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Eliminar con AJAX</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
  <h2>Eliminar usuario</h2>
  <form id="formEliminar">
    <label>ID del usuario a eliminar:</label>
    <input type="number" id="id" name="id" required>
    <input type="submit" value="Eliminar">
  </form>

  <div id="resultado"></div>

  <script>
    $("#formEliminar").submit(function(e) {
      e.preventDefault(); // evita recarga

      $.ajax({
        url: "eliminar.php",
        method: "POST",
        data: { id: $("#id").val() },
        dataType: "json"
      })
      .done(function(response) {
        $("#resultado").html("<p>" + response.mensaje + "</p>");
      })
      .fail(function() {
        $("#resultado").html("<p>Error en la petición AJAX.</p>");
      });
    });
  </script>
</body>
</html>
