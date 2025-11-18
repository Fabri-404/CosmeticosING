<?php
require '../../includes/config/database.php';
$db = conectarDB();
require '../../includes/funciones.php';
incluirTemplate('navbar');

// Verificar si se ha enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener los datos del formulario
    $id = $_POST['id'];
    $id_usuario = $_POST['id_usuario'];
    $id_evento = $_POST['id_evento'];
    $id_servicio = $_POST['id_servicio'];
    $cantidad = $_POST['cantidad'];

    // Si el servicio es "Ninguno" (NULL), asignar NULL
    if ($id_servicio == 'NULL') {
        $id_servicio = NULL;
    }

    // Actualizar el carrito en la base de datos
    $updateQuery = "UPDATE carrito SET 
                    id_cliente = '$id_usuario', 
                    id_producto = '$id_evento', 
                    id_servicio = " . ($id_servicio ? "'$id_servicio'" : "NULL") . ", 
                    cantidad = '$cantidad' 
                    WHERE id = $id";

    if (mysqli_query($db, $updateQuery)) {
        // Al actualizar con éxito, redirigir a la lista de carritos con mensaje
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: 'Carrito actualizado con éxito.',
                    showConfirmButton: true,
                    confirmButtonText: 'Aceptar'
                }).then(() => {
                    window.location.href = '/TicketXPress/admin/carrito/list.php';
                });
                </script>";
    } else {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Error al actualizar el carrito: " . mysqli_error($db) . "',
                showConfirmButton: true,
                confirmButtonText: 'Aceptar'
            });
            </script>";
        // echo "Error al actualizar el carrito: " . mysqli_error($db);
    }
}

// Obtener el ID del carrito a editar
if (isset($_GET['cod'])) {
    $carritoId = $_GET['cod'];

    // Consultar el carrito en la base de datos
    $carritoQuery = "SELECT * FROM carrito WHERE id = $carritoId";
    $carritoResult = mysqli_query($db, $carritoQuery);
    $carrito = mysqli_fetch_assoc($carritoResult);

    if (!$carrito) {
        die("Carrito no encontrado.");
    }

    // Consultar los clientes, productos y servicios para el formulario
    $usuariosQuery = "SELECT id, nombre FROM cliente";
    $usuariosResult = mysqli_query($db, $usuariosQuery);

    $eventosQuery = "SELECT id, nombre_producto as titulo FROM producto";
    $eventosResult = mysqli_query($db, $eventosQuery);

    $serviciosQuery = "SELECT id, servicio as servicios_adicionales FROM servicio_adicional";
    $serviciosResult = mysqli_query($db, $serviciosQuery);
} else {
    die("ID de carrito no proporcionado.");
}

?>

<div class="tablas">
<section class="content-header">
    <div class="col-sm-6">
    <h1>Editar Carrito</h1>
    </div>
</section>
<section class="content">
    <div class="card">
        <div class="card-body">
            <form method="POST" action="edit.php">
                <!-- ID del carrito (oculto) -->
                <input type="hidden" name="id" value="<?php echo $carrito['id']; ?>">

                <!-- Usuario -->
                <div class="form-group">
                    <label>Usuario:</label>
                    <select name="id_usuario" class="form-control" required>
                        <?php while($usuario = mysqli_fetch_assoc($usuariosResult)): ?>
                            <option value="<?php echo $usuario['id']; ?>" <?php echo ($usuario['id'] == $carrito['id_cliente']) ? 'selected' : ''; ?>>
                                <?php echo $usuario['nombre']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Evento -->
                <div class="form-group">
                    <label>Producto:</label>
                    <select name="id_evento" class="form-control" required>
                        <?php while($evento = mysqli_fetch_assoc($eventosResult)): ?>
                            <option value="<?php echo $evento['id']; ?>" <?php echo ($evento['id'] == $carrito['id_producto']) ? 'selected' : ''; ?>>
                                <?php echo $evento['titulo']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Servicio -->
                <div class="form-group">
                    <label>Servicio Adicional:</label>
                    <select name="id_servicio" class="form-control" required>
                        <!-- Opción "Ninguno" -->
                        <option value="NULL" <?php echo (is_null($carrito['id_servicio'])) ? 'selected' : ''; ?>>Ninguno</option>
                        <?php while($servicio = mysqli_fetch_assoc($serviciosResult)): ?>
                            <option value="<?php echo $servicio['id']; ?>" <?php echo ($servicio['id'] == $carrito['id_servicio']) ? 'selected' : ''; ?>>
                                <?php echo $servicio['servicios_adicionales']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <!-- Cantidad -->
                <div class="form-group">
                    <label>Cantidad:</label>
                    <input type="number" name="cantidad" class="form-control" placeholder="Cantidad" value="<?php echo $carrito['cantidad']; ?>" required>
                </div>
                <br>

                <button type="submit" class="btn btn-primary">Actualizar Carrito</button>
                <a href="/TicketXPress/admin/carrito/list.php" class="btn btn-secondary">Volver</a>
            </form>
        </div>
    </div>
</section>
</div>

<?php incluirTemplate('footer'); ?>
<html>
    <link rel="stylesheet" href="/TicketXPress/build/css/tablas.css">
</html>
