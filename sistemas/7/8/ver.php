<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mostrar Usuarios con AJAX</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
  <h2>Listado de Mensajes</h2>
  <table border="1" id="tablamensajes">
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Mensaje</th>
      <th>Fecha</th>
    </tr>
  </table>

  <script>
    $(document).ready(function(){
      $.ajax({
        url: 'mostrar_mensaje.php',
        method: 'GET',
        dataType: 'json'
      })
      .done(function(respuesta) {
        if (respuesta.length > 0) {
          respuesta.forEach(function(usuario){
            $("#tablamensajes").append(`
              <tr>
                <td>${usuario.id}</td>
                <td>${usuario.nombre}</td>
                <td>${usuario.mensaje}</td>
                <td>${usuario.fecha}</td>
              </tr>
            `);
          });
        } else {
          $("#tablamensajes").append("<tr><td colspan='4'>No hay mensajes</td></tr>");
        }
      })
      .fail(function(){
        alert("Error al cargar los datos");
      });
    });
  </script>
</body>
</html>
