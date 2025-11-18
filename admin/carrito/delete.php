<?php
require '../../includes/config/database.php';
require '../../includes/funciones.php';
$db = conectarDB();

incluirTemplate('navbar');

// Verifica si el parámetro "cod" existe en la URL y es un ID válido
if (isset($_GET['cod'])) {
    $id = intval($_GET['cod']);
    
    // Consulta para obtener los datos del carrito, usando LEFT JOIN
    $query = "
        SELECT c.id, u.nombre AS usuario, e.nombre_producto AS evento, s.servicio AS servicio, c.cantidad
        FROM carrito c
        LEFT JOIN cliente u ON c.id_cliente = u.id
        LEFT JOIN producto e ON c.id_producto = e.id
        LEFT JOIN servicio_adicional s ON c.id_servicio = s.id
        WHERE c.id = $id
    ";
    $result = mysqli_query($db, $query);
    $record = mysqli_fetch_assoc($result);

    // Si no se encuentra el carrito, mostrar un mensaje de error
    if (!$record) {
        echo "Carrito no encontrado.";
        exit;
    }

    // Ejecuta la eliminación si se envía el formulario (método POST)
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Eliminar el registro del carrito
        $deleteQuery = "DELETE FROM carrito WHERE id = $id";
        $deleteResult = mysqli_query($db, $deleteQuery);

        if ($deleteResult) {
            // Redirección y alerta con JavaScript
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: 'Carrito eliminado correctamente.',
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
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Eliminar Carrito</h1>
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
                        <h3 class="card-title">Eliminar Carrito</h3>
                    </div>
                    <form action="" method="post" id="deleteForm">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="id">ID</label>
                                <input type="hidden" class="form-control" name="id" value="<?php echo $record['id']; ?>">
                                <input type="text" class="form-control" value="<?php echo $record['id']; ?>" disabled>
                            </div>
                            <div class="form-group">
                                <label for="usuario">Usuario</label>
                                <input type="text" class="form-control" name="usuario" required value="<?php echo $record['usuario']; ?>" disabled>
                            </div>
                            <div class="form-group">
                                <label for="evento">Producto</label>
                                <input type="text" class="form-control" name="evento" required value="<?php echo $record['evento']; ?>" disabled>
                            </div>
                            <div class="form-group">
                                <label for="servicio">Servicio</label>
                                <input type="text" class="form-control" name="servicio" required value="<?php echo $record['servicio']; ?>" disabled>
                            </div>
                            <div class="form-group">
                                <label for="cantidad">Cantidad</label>
                                <input type="number" class="form-control" name="cantidad" required value="<?php echo $record['cantidad']; ?>" disabled>
                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="button" class="btn btn-danger" id="confirmDelete">Confirmar Eliminar</button>
                            <a href="/TicketXPress/admin/carrito/list.php" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Cuando el botón de eliminación es presionado
    document.getElementById('confirmDelete').addEventListener('click', function() {
        Swal.fire({
            title: "¿Estás seguro?",
            text: "¡No podrás revertir esta acción!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Sí, eliminarlo"
        }).then((result) => {
            if (result.isConfirmed) {
                // Si el usuario confirma la eliminación, se envía el formulario
                document.getElementById('deleteForm').submit();
            }
        });
    });
</script>

<?php incluirTemplate('footer'); ?>

<html>
    <link rel="stylesheet" href="/TicketXPress/build/css/tablas.css">
</html>
