<?php
include("conexion.php");

$id = intval($_POST['id'] ?? 0);
if (!$id) {
    echo "<div style='color:rgba(185,28,28,.9);font-size:.88rem;'>ID inválido.</div>";
    exit();
}

$stmt = mysqli_prepare($conexion, "SELECT * FROM usuarios WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$resultado = mysqli_stmt_get_result($stmt);

if ($resultado && $resultado->num_rows > 0) {
    $fila = mysqli_fetch_assoc($resultado);
    echo '
    <div style="margin-bottom:.4rem;font-size:.82rem;color:rgba(245,242,236,.4)">ID: ' . $fila["id"] . '</div>
    <input type="hidden" id="idEditar" value="' . $fila["id"] . '">

    <label class="form-label-custom">Nombre</label>
    <input type="text" id="nombreEditar" value="' . htmlspecialchars($fila["nombre"]) . '" class="form-control-custom" style="margin-bottom:1.1rem">

    <label class="form-label-custom">Email</label>
    <input type="text" id="emailEditar" value="' . htmlspecialchars($fila["email"]) . '" class="form-control-custom" style="margin-bottom:1.1rem">

    <label class="form-label-custom">Nueva contraseña (dejá vacío para no cambiar)</label>
    <input type="password" id="passEditar" placeholder="••••••••" class="form-control-custom" style="margin-bottom:1.1rem">

    <label class="form-label-custom">Rol</label>
    <select id="rolEditar" class="form-control-custom" style="margin-bottom:1.4rem">
      <option value="usuario"' . ($fila["rol"] === "usuario" ? " selected" : "") . '>usuario</option>
      <option value="admin"' . ($fila["rol"] === "admin" ? " selected" : "") . '>admin</option>
    </select>

    <button id="btnModificar" class="btn-modal-save">Guardar cambios</button>
    <div id="alertaModal"></div>
    ';
} else {
    echo "<div style='color:rgba(185,28,28,.9);padding:.8rem;font-size:.88rem;'>No se encontró ningún usuario con ese ID.</div>";
}
?>
<script>
$(document).off("click","#btnModificar").on("click","#btnModificar", function () {
    let id     = $("#idEditar").val().trim();
    let nombre = $("#nombreEditar").val().trim();
    let email  = $("#emailEditar").val().trim();
    let pass   = $("#passEditar").val().trim();
    let rol    = $("#rolEditar").val();

    if (!nombre || !email) {
        $("#alertaModal").html("<div class='alert-modal danger'>Nombre y email son obligatorios.</div>");
        return;
    }

    $(this).prop("disabled",true).text("Guardando…");

    $.ajax({
        url: "back/update.php",
        type: "POST",
        data: { id, nombre, email, password_hash: pass, rol },
        success: function(resp) {
            try {
                let R = JSON.parse(resp);
                if (R.error) {
                    $("#alertaModal").html("<div class='alert-modal danger'>✖ " + R.error + "</div>");
                } else {
                    $("#alertaModal").html("<div class='alert-modal success'>✔ " + R.mensaje + "</div>");
                    setTimeout(function(){ location.reload(); }, 1200);
                }
            } catch(e) {
                $("#alertaModal").html("<div class='alert-modal success'>✔ Cambios guardados.</div>");
                setTimeout(function(){ location.reload(); }, 1200);
            }
        },
        complete: function() {
            $("#btnModificar").prop("disabled",false).text("Guardar cambios");
        }
    });
});
</script>
