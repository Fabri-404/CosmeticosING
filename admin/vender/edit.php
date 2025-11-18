<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require '../../includes/config/database.php';
require '../../includes/funciones.php';
$db = conectarDB();

incluirTemplate('navbar');

// Verifica si el parámetro "cod" existe en la URL y es un ID válido
if (isset($_GET['cod'])) {
    $id = intval($_GET['cod']); // Convierte el valor a un entero para evitar inyecciones SQL
    $query = "SELECT * FROM vender WHERE id = $id";
    $result = mysqli_query($db, $query);
    $TicketXPress = mysqli_fetch_assoc($result);

    if (!$TicketXPress) {
        echo "Ticket no encontrado.";
        exit;
    }

    // Actualizar registro si se envía el formulario (método POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Escapar valores para evitar inyecciones SQL
        $telefono = mysqli_real_escape_string($db, $_POST['telefono']);
        $evento_mensaje = mysqli_real_escape_string($db, $_POST['evento_mensaje']);
        $estado = mysqli_real_escape_string($db, $_POST['estado']);
        $fecha = mysqli_real_escape_string($db, $_POST['fecha']); // Formato datetime

        // Actualización de los campos existentes en la base de datos
        $updateQuery = "UPDATE vender SET 
            telefono = '$telefono', 
            evento_mensaje = '$evento_mensaje', 
            estado = '$estado', 
            fecha = '$fecha' 
            WHERE id = $id";
        
        $updateResult = mysqli_query($db, $updateQuery);

        if ($updateResult) {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: 'Ticket actualizado correctamente.',
                    showConfirmButton: true,
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    window.location.href = '/TicketXPress/admin/vender/list.php';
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
    <h1>Editar Ticket</h1>
</section>
<section class="content">
    <div class="card">
        <div class="card-body">
            <form method="POST">
                
                <div class="form-group">
                    <label>Teléfono:</label>
                    <input type="text" name="telefono" class="form-control" value="<?php echo htmlspecialchars($TicketXPress['telefono']); ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Mensaje del Evento:</label>
                    <textarea name="evento_mensaje" class="form-control" required><?php echo htmlspecialchars($TicketXPress['evento_mensaje']); ?></textarea>
                </div>

                <!-- Campo para editar el estado -->
                <div class="form-group">
                    <label>Estado:</label>
                    <select name="estado" class="form-control" required>
                        <option value="enviado" <?php echo ($TicketXPress['estado'] == 'enviado') ? 'selected' : ''; ?>>Enviado</option>
                        <option value="aceptado" <?php echo ($TicketXPress['estado'] == 'aceptado') ? 'selected' : ''; ?>>Aceptado</option>
                        <option value="rechazado" <?php echo ($TicketXPress['estado'] == 'rechazado') ? 'selected' : ''; ?>>Rechazado</option>
                    </select>
                </div>

                <!-- Campo para editar la fecha -->
                <div class="form-group">
                    <label>Fecha:</label>
                    <input type="datetime-local" name="fecha" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($TicketXPress['fecha'])); ?>" required>
                </div>
<br>
                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                <a href="/TicketXPress/admin/vender/list.php" class="btn btn-secondary">Volver</a>
            </form>
        </div>
    </div>
</section>
</div>

<?php incluirTemplate('footer'); ?>

<html>
    <link rel="stylesheet" href="/TicketXPress/build/css/tablas.css">
</html>
