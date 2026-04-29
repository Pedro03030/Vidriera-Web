<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Filtrar usuarios</title>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
  <input type="text" id="nombre" placeholder="nombre">
  <button id="btnBuscar">Buscar</button>

  <table border="1" id="tablaResultados">
    <tr><th>Nombre</th></tr>
  </table>

  <script>
    $(document).ready(function(){
      $("#btnBuscar").click(function(){
        let nombre = $("#nombre").val().trim();

        $.ajax({
          url: "filtrar.php",
          method: "POST",
          data: { nombre: nombre },
          success: function(respuesta){
            $("#tablaResultados").html(respuesta); 
          }
        });
      });
    });
  </script>
</body>
</html>
