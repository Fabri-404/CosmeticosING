<?php
require '../../includes/config/database.php';
require '../../includes/funciones.php';

$db = conectarDB();

if (isset($_GET['cod'])) {
    $id = intval($_GET['cod']); // Asegúrate de que 'cod' es un ID válido

    // Consulta para obtener el registro
    $query = "SELECT * FROM cliente WHERE id = $id";
    $result = mysqli_query($db, $query);
    
    if ($result && mysqli_num_rows($result) > 0) {
        // Si se encuentra el usuario
        $reg = mysqli_fetch_assoc($result);
    } else {
        // Si no se encuentra el usuario, muestra un mensaje y detiene la ejecución
        echo "<script>alert('Usuario no encontrado.'); window.location.href = '/TicketXPress/admin/usuarios/list.php';</script>";
        exit;
    }
} else {
    echo "<script>alert('ID no válido.'); window.location.href = '/TicketXPress/admin/usuarios/list.php';</script>";
    exit;
}

// Procesar la actualización del usuario si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos del formulario
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $rol = $_POST['rol'];

    // Evitar inyecciones SQL utilizando mysqli_real_escape_string
    $nombre = mysqli_real_escape_string($db, $nombre);
    $apellido = mysqli_real_escape_string($db, $apellido);
    $email = mysqli_real_escape_string($db, $email);
    $rol = mysqli_real_escape_string($db, $rol);

    // Actualizar el usuario en la base de datos
    $query = "UPDATE cliente SET 
              nombre = '$nombre', 
              apellido = '$apellido', 
              email = '$email', 
              rol = '$rol' 
              WHERE id = $id";

    if (mysqli_query($db, $query)) {
        // Si la actualización es exitosa, redirigir a la lista de usuarios
        header('Location: /TicketXPress/admin/usuarios/list.php');
        exit;
    } else {
        // Si hay un error al actualizar, mostrar mensaje de error
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: 'Error al actualizar el usuario.',
                    showConfirmButton: true,
                    confirmButtonText: 'Aceptar'
                });
                </script>";
    }
}

incluirTemplate('navbar');
?>

<div class="tablas">
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Editar Usuario</h1>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Editar Usuario</h3>
                    </div>
                    <form method="post">
                        <div class="card-body">
                            <!-- ID -->
                            <div class="form-group">
                                <label for="id">ID</label>
                                <input type="hidden" class="form-control" name="id" value="<?php echo $reg['id']; ?>">
                                <input type="text" class="form-control" value="<?php echo $reg['id']; ?>" disabled>
                            </div>

                            <!-- Nombre -->
                            <div class="form-group">
                                <label for="nombre">Nombre</label>
                                <input type="text" class="form-control" name="nombre" value="<?php echo htmlspecialchars($reg['nombre'], ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>

                            <!-- Apellido -->
                            <div class="form-group">
                                <label for="apellido">Apellido</label>
                                <input type="text" class="form-control" name="apellido" value="<?php echo htmlspecialchars($reg['apellido'], ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>

                            <!-- Email -->
                            <div class="form-group">
                                <label for="email">Correo Electrónico</label>
                                <input type="email" class="form-control" name="email" value="<?php echo htmlspecialchars($reg['email'], ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>

                            <!-- Rol -->
                            <div class="form-group">
                                <label for="rol">Rol</label>
                                <input type="text" class="form-control" name="rol" value="<?php echo htmlspecialchars($reg['rol'], ENT_QUOTES, 'UTF-8'); ?>" required>
                            </div>

                        </div>

                        <!-- Confirmación de actualización -->
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Actualizar</button>
                            <a href="/TicketXPress/admin/usuarios/list.php" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
</div>

<?php incluirTemplate('footer'); ?>
<html>
    <link rel="stylesheet" href="/TicketXPress/build/css/tablas.css">
</html>
