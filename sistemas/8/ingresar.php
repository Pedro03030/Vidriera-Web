    <?php
    include("conexion.php");
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingresar</title>
    <link rel="stylesheet" href="bootstrap-5.3.3-dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="CSS/ingresar.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>

    <body>
        <h4>Ingresar Pokemons</h4>
        <form method="post" enctype="multipart/form-data">
            <input type="file" name="imagen" id="fileInput" class="Img" accept="image/*">
            <label for="fileInput" class="ImgLabel"></label>
            <input type="number" name="id" placeholder="ID" class="ID">
            <input type="text" name="nombre" placeholder="Nombre" class="Nombre">
            <input type="submit" name="registrar" value="Registrar" class="Registrar">

            <a href="pokedex.php" class="Retroceso">
            <img src="IMG/Retroceso.png" alt="Retroceder" class="img-Retroceso">
            </a>
        </form>

        <?php
        include("proceso_ingresar.php");
        ?>
    </body>
    </html>
