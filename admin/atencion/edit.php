<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../../includes/config/database.php';
require '../../includes/funciones.php';
$db = conectarDB();

incluirTemplate('navbar');

// Verifica si el parámetro "id" existe en la URL y es un ID válido
if (isset($_GET['cod'])) {
    $id = intval($_GET['cod']);
    $query = "SELECT * FROM consulta WHERE id = $id";
    $result = mysqli_query($db, $query);
    $atencion = mysqli_fetch_assoc($result);

    if (!$atencion) {
        echo "Atención no encontrada.";
        exit;
    }

    // Actualizar registro si se envía el formulario (método POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $email = $_POST['email'];
        $id_evento = $_POST['id_evento'];
        $mensaje = $_POST['mensaje'];

        $updateQuery = "UPDATE consulta SET 
            nombre = '$nombre', 
            apellido = '$apellido', 
            email = '$email', 
            id_producto = $id_evento, 
            mensaje = '$mensaje' 
            WHERE id = $id";
        $updateResult = mysqli_query($db, $updateQuery);

        if ($updateResult) {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: 'Atención actualizada correctamente.',
                    showConfirmButton: true,
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    window.location.href = '/TicketXPress/admin/atencion/list.php';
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
}
?>

<div class="tablas">
    <section class="col-sm-6">
        <h1>Editar Atención</h1>
    </section>
    <section class="content">
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="form-group">
                        <label>Nombre:</label>
                        <input type="text" name="nombre" class="form-control" value="<?php echo $atencion['nombre']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Apellido:</label>
                        <input type="text" name="apellido" class="form-control" value="<?php echo $atencion['apellido']; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $atencion['email']; ?>" required>
                    </div>

                    <!-- Dropdown para seleccionar el evento -->
                    <div class="form-group">
                        <label>Evento:</label>
                        <select name="id_evento" class="form-control" required>
                            <?php
                            // Obtener todos los productos de la base de datos
                            $eventoQuery = "SELECT * FROM producto";
                            $eventoResult = mysqli_query($db, $eventoQuery);

                            // Mostrar todas las opciones de productos
                            while ($evento = mysqli_fetch_assoc($eventoResult)) {
                                // Comprobar si el producto es el que está asociado a la consulta
                                $selected = ($atencion['id_producto'] == $evento['id']) ? 'selected' : '';
                                echo "<option value='" . $evento['id'] . "' $selected>" . $evento['nombre_producto'] . " - " . $evento['categoria'] . " - $" . $evento['precio'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Mensaje:</label>
                        <textarea name="mensaje" class="form-control" required><?php echo $atencion['mensaje']; ?></textarea>
                    </div>
                    <br>

                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                    <a href="/TicketXPress/admin/atencion/list.php" class="btn btn-secondary">Volver</a>
                </form>
            </div>
        </div>
    </section>
</div>

<?php incluirTemplate('footer'); ?>

<html>
    <link rel="stylesheet" href="/TicketXPress/build/css/tablas.css">
</html>
