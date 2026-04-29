<?php
include("conexion.php");

if ($con->connect_error) {
    die("Error de conexión: " . $con->connect_error);
}

$sql = "SELECT id, nombre FROM pokemons";
$resultado = $con->query($sql);

// Agrupar los registros en arrays de 3
$grupos = [];
$grupoActual = [];

while ($fila = $resultado->fetch_assoc()) {
    $grupoActual[] = $fila;
    if (count($grupoActual) == 3) {
        $grupos[] = $grupoActual;
        $grupoActual = [];
    }
}
if (count($grupoActual) > 0) {
    $grupos[] = $grupoActual; // Agrega el último grupo si tiene menos de 3
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="CSS/pokedex.css">
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&display=swap" rel="stylesheet">
    <title>Pokedex</title>
    <link rel="stylesheet" href="bootstrap-5.3.3-dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="bootstrap-5.3.3-dist/js/bootstrap.min.js">
    <link rel="stylesheet" href="CSS/pokedex.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>

    <h1>POKEDEX</h1>

    <a href="ingresar.php" class="agregar">
        <img src="IMG/Agregar.webp" alt="Agregar" class="img-agregar">
        <h3>Añadir Pokémon</h3>
    </a>

    <a href="modificar.php" class="eliminar">
        <img src="IMG/Eliminar.webp" alt="Eliminar" class="img-eliminar">
        <h3>Eliminar / Modificar</h3>
    </a>

    <a href="buscador.php" class="modificar">
        <img src="IMG/lupa.png" alt="Modificar" class="img-modificar">
        <h3>Buscador</h3>
    </a>

    <a href="index.html" class="volver">
        <img src="IMG/Pokeball.png" alt="Volver" class="img-volver">
        <h3>Volver</h3>
    </a>

    <div id="carouselPokedex" class="carousel slide container mt-4">
        <div class="carousel-inner">
            <?php foreach ($grupos as $i => $grupo) { ?>
                <div class="carousel-item <?php if ($i == 0) echo 'active'; ?>">
                    <div class="d-flex justify-content-center gap-4 flex-wrap">
                        <?php foreach ($grupo as $pokemon) { ?>
                            <div class="card" style="width: 18rem; background-color: #a6a6a6;">
                                <div class="card-body text-center">
                                    <p><strong>Nro° <?php echo $pokemon['id']; ?></strong></p>
                                    <p><?php echo $pokemon['nombre']; ?></p>
                                    <img style="width: 150px;" src="ver_imagen.php?id=<?php echo $pokemon['id']; ?>" alt="Imagen de <?php echo $pokemon['nombre']; ?>" class="img-fluid">
                                </div>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        </div>

        <!-- Controles del carrusel -->
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselPokedex" data-bs-slide="prev">
        <img src="IMG/flecha_izquierda.png" class="boton" style="width: 150px;">
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselPokedex" data-bs-slide="next">
        <img src="IMG/flecha_derecha.png" class="boton"  style="width: 150px;">
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>

    <?php $con->close(); ?>
</body>
</html>
