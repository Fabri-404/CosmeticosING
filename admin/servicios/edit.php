<?php
require '../../includes/config/database.php';
require '../../includes/funciones.php';
$db = conectarDB();

incluirTemplate('navbar');

// Verificar si el ID de servicio está presente en la URL
if (isset($_GET['cod'])) {
    $id = intval($_GET['cod']);

    // Consultar los datos actuales del servicio
    $query = "SELECT * FROM servicios WHERE id = $id";
    $result = mysqli_query($db, $query);
    $servicio = mysqli_fetch_assoc($result);

    if (!$servicio) {
        echo "Servicio no encontrado.";
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $servicios_adicionales = $_POST['servicios_adicionales'];
        $caracteristicas = $_POST['caracteristicas'];
        $precio = $_POST['precio'];
        $detalle = $_POST['detalle'];

        // Manejo de la imagen: verificar si hay nueva imagen
        $nombreImagen = $_FILES['img']['name'] ? $_FILES['img']['name'] : $servicio['img'];
        if ($_FILES['img']['tmp_name']) {
            // Especificar la carpeta donde se deben guardar las imágenes
            $rutaImagen = '/TicketXPress/admin/servicios/imagenes/' . $nombreImagen;
            
            // Verificar tipo de archivo antes de moverlo
            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (in_array($_FILES['img']['type'], $allowedTypes)) {
                $uploadPath = $_SERVER['DOCUMENT_ROOT'] . '/TicketXPress/admin/servicios/imagenes/' . $nombreImagen;
                move_uploaded_file($_FILES['img']['tmp_name'], $uploadPath);
            } else {
                echo "<script>alert('Solo se permiten imágenes JPEG, PNG o GIF.');</script>";
                exit;
            }
        }

        // Actualizar los datos del servicio usando sentencia preparada
        $query = "UPDATE servicios SET 
                  servicios_adicionales = ?, 
                  caracteristicas = ?, 
                  precio = ?, 
                  detalle = ?, 
                  img = ? 
                  WHERE id = ?";

        $stmt = mysqli_prepare($db, $query);
        mysqli_stmt_bind_param($stmt, 'sssssi', $servicios_adicionales, $caracteristicas, $precio, $detalle, $nombreImagen, $id);
        $updateResult = mysqli_stmt_execute($stmt);

        if ($updateResult) {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: 'Servicio actualizado correctamente.',
                    showConfirmButton: true,
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    window.location.href = '/TicketXPress/admin/servicios/list.php';
                });
                </script>";
        } else {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Error al actualizar el servicio.',
                    showConfirmButton: true,
                    confirmButtonText: 'Aceptar'
                });
                </script>";
        }
    }
}
?>
<div class="tablas">
<section class="col-sm-6">
    <h1>Editar Servicio</h1>
</section>

<section class="content">
    <div class="card">
        <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
                
                <div class="form-group">
                    <label for="id">ID</label>
                    <input type="hidden" class="form-control" name="id" value="<?php echo $servicio['id']; ?>">
                    <input type="text" class="form-control" value="<?php echo $servicio['id']; ?>" disabled>
                </div>

                <div class="form-group">
                    <label>Servicios Adicionales:</label>
                    <input type="text" name="servicios_adicionales" class="form-control" value="<?php echo htmlspecialchars($servicio['servicios_adicionales']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Características:</label>
                    <input type="text" name="caracteristicas" class="form-control" value="<?php echo htmlspecialchars($servicio['caracteristicas']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Precio:</label>
                    <input type="number" name="precio" class="form-control" value="<?php echo htmlspecialchars($servicio['precio']); ?>" required>
                </div>

                <div class="form-group">
                    <label>Detalle:</label>
                    <textarea name="detalle" class="form-control" required><?php echo htmlspecialchars($servicio['detalle']); ?></textarea>
                </div>

                <!-- Mostrar imagen actual con vista previa -->
                <div class="form-group">
                    <label>Imagen Actual:</label><br>
                    <img src="/TicketXPress<?php echo htmlspecialchars($servicio['img']); ?>" alt="Imagen del Servicio" width="150" id="previewImage">
                </div>

                <!-- Subir nueva imagen -->
                <div class="form-group">
                    <label>Nueva Imagen (Opcional):</label>
                    <input type="file" name="img" class="form-control-file" id="imgInput">
                </div>
<br>
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                <a href="/TicketXPress/admin/servicios/list.php" class="btn btn-secondary">Volver</a>
            </form>
        </div>
    </div>
</section>
</div>

<?php incluirTemplate('footer'); ?>

<html>
    <link rel="stylesheet" href="/TicketXPress/build/css/tablas.css">
    <script>
        // Mostrar vista previa de la nueva imagen antes de enviar el formulario
        const imgInput = document.getElementById('imgInput');
        const previewImage = document.getElementById('previewImage');

        imgInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result; // Cambiar la imagen mostrada en el preview
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</html>
