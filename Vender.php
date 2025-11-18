<?php
session_start();
require 'includes/config/database.php'; // Conexión a la base de datos
$db = conectarDB();

// Verificar que el usuario esté logueado
if (!isset($_SESSION['id_usuario']) && !isset($_SESSION['id_cliente'])) {
    header('Location: /TicketXPress/log.php'); // Redirigir si no está logueado
    exit;
}

// Compatibilidad: usar id_cliente si existe
if (!isset($_SESSION['id_usuario']) && isset($_SESSION['id_cliente'])) {
    $_SESSION['id_usuario'] = $_SESSION['id_cliente'];
}

// Obtener datos del usuario logueado
$nombre_usuario = $_SESSION['nombre'] ?? 'Invitado';
$email_usuario = $_SESSION['email'] ?? $_SESSION['cliente'] ?? 'No disponible';
$id_usuario = $_SESSION['id_usuario']; // ID del usuario logueado

// Si el formulario ha sido enviado, procesamos los datos.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $telefono = $_POST['telefono'];
    $evento_mensaje = $_POST['evento_mensaje'];

    // Preparar la consulta SQL para insertar los datos en proveedor
    // Necesitamos nombre_proveedor, email, telefono, id_producto y mensaje_producto
    $nombre_proveedor = $nombre_usuario;
    $email = $email_usuario;
    $id_producto = 1; // Por defecto, o podrías pedirlo en el formulario
    
    $con_sql = "INSERT INTO proveedor (nombre_proveedor, email, telefono, id_producto, mensaje_producto)
                VALUES ('$nombre_proveedor', '$email', '$telefono', $id_producto, '$evento_mensaje')";
    
    // Ejecutar la consulta
    $res = mysqli_query($db, $con_sql);

    // Comprobar si la inserción fue exitosa
    if ($res) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        
        echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: 'Ticket registrado correctamente.',
                showConfirmButton: true,
                confirmButtonText: 'Aceptar'
            }).then(() => {
                window.location.href = '/TicketXPress/Vender.php';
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

// Consulta SQL para obtener solo las solicitudes del proveedor logueado (por email)
$con_sql = "SELECT id, 'pendiente' as estado, NOW() as fecha 
            FROM proveedor 
            WHERE email = '$email_usuario'"; // Filtrar por email ya que proveedor no tiene id_usuario
$res = mysqli_query($db, $con_sql);
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vender con Ticket X Press</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/TicketXPress/build/css/vender.css?v=1.5">
</head>

<body>
    <?php
    include "includes/templates/navbar.php";
    ?>
    <!-- Form Container -->
    <div class="form-container">
        <div class="form-header text-center">
            <img src="/TicketXPress/build/img/logo.png?v=2.0" alt="Your Logo">
            <h5>¿Quieres vender con Beauty X Care? Déjanos tus datos para contactarte.</h5>
        </div>
        <form method="POST">
            <div class="form-group mb-3">
                <label for="nombre_usuario">Organizador:</label>
                <input type="text" name="nombre_usuario" class="form-control" value="<?php echo htmlspecialchars($nombre_usuario); ?>" disabled>
            </div>
           
            <div class="form-group mb-3">
                <label for="telefono">Teléfono: <span class="text-danger">*</span></label>
                <input type="text" name="telefono" class="form-control" placeholder="Teléfono" required>
            </div>
            <div class="form-group mb-3">
                <label for="evento_mensaje">Detalles del producto: <span class="text-danger">*</span></label>
                <textarea name="evento_mensaje" class="form-control" placeholder="Escribe el mensaje del producto aquí" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Guardar Cambios</button>
            <a href="/TicketXPress/admin/vender/list.php" class="btn btn-secondary">Volver</a>
        </form>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="venderModal" tabindex="-1" aria-labelledby="venderModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="venderModalLabel">Vender con Beauty X Care</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Información y detalles sobre cómo vender con Beauty X Care.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
    <!--BOTON DE SOLICITUD-->
    <a href="#" data-bs-toggle="offcanvas" data-bs-target="#offcanvasWithBothOptions" aria-controls="offcanvasWithBothOptions" class="btn-top-right">
        <img src="/TicketXPress/build/img/pendiente.png" alt="Abrir offcanvas" style="width: 50px; height: auto;">
    </a>

    <div class="offcanvas offcanvas-start" data-bs-scroll="true" tabindex="-1" id="offcanvasWithBothOptions" aria-labelledby="offcanvasWithBothOptionsLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="offcanvasWithBothOptionsLabel">SEGUIMIENTO DE LA SOLICITUD</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <p><strong>¡Hola!</strong></p>
            <p>Aquí puedes consultar el estado de tu solicitud:</p>
            <ul>
            <p>¡Revisa el estado de tu solicitud! Aquí encontrarás información sobre el proceso.</p>
            <br><br><br>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Solicitud</th>
                        <th>Estado</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // Mostrar solo las solicitudes del usuario logueado
                    while ($reg = mysqli_fetch_assoc($res)) {
                        echo "<tr>";
                        echo "<td>#".$reg['id']."</td>";
                        echo "<td><span class='badge ".getBadgeClass($reg['estado'])."'>".$reg['estado']."</span></td>";
                        echo "<td>".date('Y-m-d', strtotime($reg['fecha']))."</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
            <br><br><br>
            <p class="mt-3">
                <strong>Si no obtienes una actualización dentro de las próximas 24-48 horas, no dudes en contactarnos a través de nuestro correo:  
                <a href="mailto:soporte@ticketxpress.com">beauty@beautyxcare.com</a>
            </p>
        </div>
    </div>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/js/bootstrap.bundle.min.js"></script>
</body>

</html>

<?php
include "includes/templates/footer.php";

// Función para obtener el color de la etiqueta según el estado
function getBadgeClass($estado) {
    switch ($estado) {
        case 'aceptado':
            return 'bg-success';
        case 'rechazado':
            return 'bg-danger';
        case 'pendiente':
            return 'bg-warning text-dark';
        default:
            return 'bg-secondary'; // Por defecto
    }
}
?>
