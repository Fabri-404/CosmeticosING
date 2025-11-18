<?php
require '../../includes/config/database.php';
$db = conectarDB();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Recuperar los valores del formulario
    $servicios_adicionales = $_POST['servicios_adicionales']; 
    $caracteristicas = $_POST['caracteristicas']; 
    $precio = $_POST['precio']; 
    $detalle = $_POST['detalle']; 
    $img = $_FILES['img']['name']; 

    // Validación y configuración de la imagen
    $directorio = __DIR__ . '/imagenes/'; // Ruta absoluta
    $tipo_im = strtolower(pathinfo($img, PATHINFO_EXTENSION));
    $size_im = $_FILES['img']['size']; 

    // Validar que el archivo sea una imagen
    if (!in_array($tipo_im, ['jpg', 'jpeg', 'png', 'gif'])) {
        echo "<script> alert('El archivo debe ser una imagen válida (jpg, jpeg, png, gif).');</script>";
        exit;
    }

    // Validar el tamaño del archivo
    if ($size_im > 5000000) {
        echo "<script> alert('La imagen es demasiado grande. Máximo 5MB.');</script>";
        exit;
    }

    // Generar un nombre único para la imagen
    $nombreArchivo = 'servicio_' . uniqid() . '.' . $tipo_im;

    // Insertar los datos en la base de datos
    $insertQuery = "INSERT INTO servicio_adicional (servicio, img, caracteristicas, precio, detalle, codigo_producto) 
                    VALUES ('$servicios_adicionales', '$nombreArchivo', '$caracteristicas', '$precio', '$detalle', 1)";
    $res = mysqli_query($db, $insertQuery);

    if ($res) {
        // Subir la imagen al servidor
        $tmp = $_FILES['img']['tmp_name'];
        $upload_success = move_uploaded_file($tmp, $directorio . $nombreArchivo);

        if ($upload_success) {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: 'Servicio registrado correctamente.',
                    showConfirmButton: true,
                    confirmButtonText: 'Aceptar'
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
                    text: 'Error al subir la imagen. Asegúrate de que el directorio existe y tiene permisos.',
                    showConfirmButton: true,
                    confirmButtonText: 'Aceptar'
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
                text: 'Hubo un error al registrar el servicio.',
                showConfirmButton: true,
                confirmButtonText: 'Aceptar'
            });
            });
            </script>";
    }
}
?>
