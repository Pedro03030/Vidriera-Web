<!-- MODAL ELIMINAR -->
<div class="modal fade" id="modalEliminar" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">

            <!-- HEADER -->
            <div class="modal-header-custom">
                <span class="modal-eyebrow">Gestión de turnos</span>
                <h3 class="modal-title-custom">Eliminar turno</h3>
            </div>

            <!-- BODY -->
            <div class="modal-body-custom">

                <!-- INPUT -->
                <label class="modal-label">ID del turno</label>
                <input type="text" id="id" class="modal-input" placeholder="Seleccioná o ingresá un ID">

                <!-- TABLA -->
                <label class="modal-label">Turnos disponibles</label>

                <<div class="tabla-container">
    <table class="tabla-ids">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            <?php
            include("back/conexion.php");

            $consulta = "SELECT id, nombre, email FROM usuarios";
            $resultado = mysqli_query($conexion, $consulta);

            while($fila = mysqli_fetch_assoc($resultado)) {
                echo "<tr>
                        <td>".$fila['id']."</td>
                        <td>".$fila['nombre']."</td>
                        <td>".$fila['email']."</td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

                <!-- BOTÓN -->
                <button type="button" id="btn2" class="btn-eliminar">
                    Confirmar eliminación
                </button>

                <!-- MENSAJE -->
                <div id="datos"></div>

            </div>

        </div>
    </div>
</div>

<!-- ESTILOS -->
<style>
:root {
    --ink:#0f0f0f;
    --paper:#f5f2ec;
}

/* Modal */
#modalEliminar .modal-content {
    background: var(--ink);
    border-radius: 20px;
    border: 1px solid rgba(255,255,255,.08);
}

/* Header */
.modal-header-custom {
    padding: 1.8rem 2rem 1rem;
    border-bottom: 1px solid rgba(255,255,255,.07);
}

.modal-title-custom {
    color: var(--paper);
}

/* Body */
.modal-body-custom {
    padding: 1.5rem 2rem 2rem;
}

.modal-label {
    color: rgba(245,242,236,.6);
    font-size: .75rem;
    margin-bottom: .4rem;
    display:block;
}

/* Input */
.modal-input {
    width:100%;
    padding:.7rem;
    margin-bottom:1rem;
    background:rgba(255,255,255,.06);
    border:1px solid rgba(255,255,255,.12);
    color:white;
}

/* Tabla */
.tabla-container {
    max-height:200px;
    overflow-y:auto;
    margin-bottom:1rem;
    border:1px solid rgba(255,255,255,.1);
    border-radius:6px;
}

.tabla-ids {
    width:100%;
    border-collapse:collapse;
    color:white;
    font-size:.85rem;
}

.tabla-ids th {
    background:rgba(255,255,255,.05);
    padding:.6rem;
}

.tabla-ids td {
    padding:.5rem;
    border-bottom:1px solid rgba(255,255,255,.08);
    text-align:center;
}

.tabla-ids tr:hover {
    background:rgba(255,255,255,.08);
    cursor:pointer;
}

/* Botón */
.btn-eliminar {
    width:100%;
    padding:.8rem;
    background:transparent;
    color:#e57373;
    border:1px solid rgba(229,115,115,.35);
    cursor:pointer;
}

/* Mensajes */
#datos {
    margin-top:10px;
    color:#ff8a80;
}
#datos.ok {
    color:#81c784;
}
</style>

<!-- SCRIPTS -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script>
/* Reset modal */
$("#modalEliminar").on("show.bs.modal", function () {
    $("#id").val("");
    $("#datos").text("").removeClass("ok");
});

/* Click en fila → autocompletar ID */
$(document).on("click", ".tabla-ids tr", function () {
    let id = $(this).find("td:eq(0)").text();
    $("#id").val(id);
});

/* Eliminar */
$("#btn2").click(function () {
    let id = $("#id").val().trim();

    if (!id) {
        $("#datos").text("Ingresá un ID válido.");
        return;
    }

    $.ajax({
        url: "back/eliminar.php",
        type: "POST",
        data: { id },
        success: function (resp) {
            let R = JSON.parse(resp);

            if (R.error) {
                $("#datos").text(R.error);
            } else {
                $("#datos").text(R.mensaje).addClass("ok");
                $("#id").val("");

                // 🔄 recargar tabla automáticamente
                location.reload();
            }
        },
        error: function () {
            $("#datos").text("Error al conectar con el servidor.");
        }
    });
});
</script>