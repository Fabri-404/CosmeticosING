<?php
require '../../includes/config/database.php';
require '../../includes/funciones.php';
$db = conectarDB();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id']) && isset($_POST['estado'])) {
    // Obtener los datos enviados por POST
    $id = $_POST['id'];
    $estado = $_POST['estado'];

    // Asegurarse de que el estado es válido
    if ($estado == 'aceptado' || $estado == 'rechazado') {
        // Consulta para actualizar el estado en la base de datos
        $query = "UPDATE vender SET estado = '$estado' WHERE id = $id";
        $result = mysqli_query($db, $query);

        if ($result) {
            echo "Estado actualizado a " . $estado;
        } else {
            echo "Error al actualizar el estado";
        }
    } else {
        echo "Estado no válido";
    }
}

incluirTemplate('navbar');
?>

<div class="tablas">
    <section class="content-header">
        <div class="content-header">
            <div class="container-fluid">
                <div class="card">
                    <div class="card-header">
                        <h1 class="m-0">ADMINISTRACIÓN DE VENDER</h1>
                    </div>
                    <div class="card-body">
                        <div class="bd-example center-buttons">
                            <a href="/TicketXPress/admin/reportes/reportevender.php" class="btn btn-primary btn-sm" target="_blank"><i class="fas fa-file-pdf"></i> Reporte</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body table-responsive p-0">
                            <table class="table table-hover text-nowrap">
                                <thead>
                                    <tr>
                                        <th>Opciones</th>
                                        <th>Id</th>
                                        <th>Organizador</th>
                                        <th>Email</th>
                                        <th>Teléfono</th>
                                        <th>Evento Mensaje</th>
                                        <th>Fecha</th> <!-- Nueva columna para la fecha -->
                                        <th>Estado</th>
                                        <th>Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Consulta para obtener los datos de la tabla 'vender' y los datos de 'usuario'
                                    $con_sql = "SELECT v.id, v.telefono, v.evento_mensaje, v.estado, v.fecha, u.nombre, u.apellido, u.email 
                                                FROM vender v 
                                                JOIN usuario u ON v.id_usuario = u.id";
                                    $res = mysqli_query($db, $con_sql);
                                    while ($reg = $res->fetch_assoc()) {
                                    ?>
                                        <tr>
                                            <td>
                                                <a href="view.php?cod=<?php echo $reg['id']; ?>" class="boton btn btn-warning btn-sm">Ver</a>
                                                <a href="edit.php?cod=<?php echo $reg['id']; ?>" class="boton btn btn-primary btn-sm">Editar</a>
                                                <a href="delete.php?cod=<?php echo $reg['id']; ?>" class="boton btn btn-danger btn-sm">Eliminar</a>
                                            </td>
                                            <td><?php echo $reg['id']; ?></td>
                                            <td><?php echo $reg['nombre'] . ' ' . $reg['apellido']; ?></td>
                                            <td><?php echo $reg['email']; ?></td>
                                            <td><?php echo $reg['telefono']; ?></td>
                                            <td><?php echo $reg['evento_mensaje']; ?></td>
                                            <td><?php echo date('Y-m-d H:i:s', strtotime($reg['fecha'])); ?> <!-- Formato de fecha --> </td>
                                            <td id="estado-<?php echo $reg['id']; ?>"> <?php echo $reg['estado']; ?> </td>
                                            <td>
                                                <button class="btn btn-success btn-sm" onclick="cambiarEstado(<?php echo $reg['id']; ?>, 'aceptado')">Aceptar</button>
                                                <button class="btn btn-danger btn-sm" onclick="cambiarEstado(<?php echo $reg['id']; ?>, 'rechazado')">Rechazar</button>
                                            </td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function cambiarEstado(id, nuevoEstado) {
        let mensaje = (nuevoEstado === 'aceptado') ? "¿Estás seguro de que deseas aceptar esta solicitud?" : "¿Estás seguro de que deseas rechazar esta solicitud?";

        Swal.fire({
            title: 'Confirmación',
            text: mensaje,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, ¡cambiar!',
            cancelButtonText: 'No, ¡cancelar!'
        }).then((result) => {
            if (result.isConfirmed) {
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

                xhr.send("id=" + id + "&estado=" + nuevoEstado);

                xhr.onload = function() {
                    if (xhr.status === 200) {
                        document.getElementById("estado-" + id).innerText = nuevoEstado.charAt(0).toUpperCase() + nuevoEstado.slice(1);
                        Swal.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: 'Estado actualizado a ' + nuevoEstado,
                            showConfirmButton: true,
                            confirmButtonText: 'Aceptar'
                        });
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Oops...',
                            text: 'Hubo un error al actualizar el estado.',
                            showConfirmButton: true,
                            confirmButtonText: 'Aceptar'
                        });
                    }
                };
            }
        });
    }
</script>

<?php incluirTemplate('footer'); ?>

<html>
    <link rel="stylesheet" href="/TicketXPress/build/css/tablas.css">
</html>
