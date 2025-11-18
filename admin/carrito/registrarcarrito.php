<?php
require '../../includes/config/database.php';
$db = conectarDB();

// Verificar si se enviaron los datos por POST
if ($_POST) {
    // Recibir los datos del formulario
    $id_usuario = $_POST['id_usuario'];
    $id_evento = $_POST['id_evento'];
    $id_servicio = $_POST['id_servicio'];
    $cantidad = $_POST['cantidad'];

    // Insertar los datos en la tabla "carrito"
    $insertQuery = "
        INSERT INTO carrito (id_cliente, id_producto, id_servicio, cantidad)
        VALUES ($id_usuario, $id_evento, $id_servicio, $cantidad)
    ";

    // Ejecutar la consulta
    $insertResult = mysqli_query($db, $insertQuery);

    // Verificar si la inserción fue exitosa
    if ($insertResult) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: 'Carrito creado correctamente.',
                    showConfirmButton: true,
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    window.location.href = '/TicketXPress/admin/carrito/list.php';
                });
            });
                </script>";
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Hubo un problema, contacta al administrador.',
                    showConfirmButton: true,
                    confirmButtonText: 'Aceptar'
                });
            });
                </script>";
    }
}
?>
