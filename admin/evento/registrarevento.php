<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../../includes/config/database.php';
require '../../includes/funciones.php';

$db = conectarDB();

// Incluir el template para mantener el diseño
incluirTemplate('navbar');

if ($_POST) {
    $t = $_POST['tit']; // Título
    $pr = $_POST['prec']; // Precio
    $im = $_FILES["im"]["name"]; // Nombre de la imagen
    $ub = $_POST['ub']; // Ubicación
    $fecha_evento = $_POST['fecha_evento']; // Fecha del evento
    $hora = $_POST['hora']; // Hora

    // Insertar en la base de datos
    $con_sql = "INSERT INTO producto (nombre_producto, precio, imagen, categoria, fecha_lanzamiento) 
                VALUES ('$t', '$pr', '$im', '$ub', '$fecha_evento')";
    $res = mysqli_query($db, $con_sql);

    if ($res) {
        // Subir imagen
        $tmp = $_FILES['im']['tmp_name'];
        $upload_success = move_uploaded_file($tmp, '../../admin/evento/imagenes/' . $im);

        if ($upload_success) {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: 'Evento registrado correctamente.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'list.php';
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
                    text: 'Error al subir la imagen.',
                });
            });
            </script>";
        }
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Hubo un error al registrar el evento.',
            });
        });
        </script>";
    }
}

// Incluir el footer al final
?>
