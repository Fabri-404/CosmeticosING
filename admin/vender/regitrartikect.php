<?php
require '../../includes/config/database.php';
$db = conectarDB();

if ($_POST) {
    $organizador = $_POST['organizador'];
    $email = $_POST['email'];
    $telefono = $_POST['telefono'];
    $evento_mensaje = $_POST['evento_mensaje'];

    $con_sql = "INSERT INTO vender (organizador, email, telefono, evento_mensaje)
                VALUES ('$organizador', '$email', '$telefono', '$evento_mensaje')";
    $res = mysqli_query($db, $con_sql);

    if ($res) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Ticket registrado correctamente.',
                showConfirmButton: true,
                confirmButtonText: 'Aceptar'
            }).then(() => {
                window.location.href = '/TicketXPress/Vender.php';
            });
            </script>";
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Hubo un problema, contacta al administrador.',
                showConfirmButton: true,
                confirmButtonText: 'Aceptar'
            });
            </script>";
    }
}
?>

