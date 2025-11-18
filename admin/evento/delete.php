<?php 
require '../../includes/config/database.php'; 
require '../../includes/funciones.php'; 
$db = conectarDB(); 
 
incluirTemplate('navbar'); 
 
// Verifica si el parámetro "id" existe en la URL y es un ID válido 
if (isset($_GET['cod'])) { 
    $id = intval($_GET['cod']); 
    $query = "SELECT * FROM producto WHERE id = $id"; 
    $result = mysqli_query($db, $query); 
    $record = mysqli_fetch_assoc($result); 
 
    if (!$record) { 
        echo "Evento no encontrada."; 
        exit; 
    } 
 
    // Ejecuta la eliminación si se envía el formulario (método POST) 
    if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
        $deleteQuery = "DELETE FROM producto WHERE id = $id"; 
        $deleteResult = mysqli_query($db, $deleteQuery); 
 
        if ($deleteResult) { 
            // Redirección y alerta con JavaScript 
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
            echo "<script>
            const swalWithBootstrapButtons = Swal.mixin({
                customClass: {
                    confirmButton: 'btn btn-success',
                    cancelButton: 'btn btn-danger'
                },
                buttonsStyling: false
            });
            swalWithBootstrapButtons.fire({
                title: '¿Estás seguro?',
                text: '¡No podrás revertir esto!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, ¡elimínalo!',
                cancelButtonText: 'No, ¡cancelar!',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    swalWithBootstrapButtons.fire({
                        title: '¡Eliminado!',
                        text: 'El evento ha sido eliminado.',
                        icon: 'success'
                    }).then(() => {
                        window.location.href = '/TicketXPress/admin/evento/list.php';
                    });
                } else if (result.dismiss === Swal.DismissReason.cancel) {
                    swalWithBootstrapButtons.fire({
                        title: 'Cancelado',
                        text: 'Tu evento está a salvo :)',
                        icon: 'error'
                    });
                }
            });
        </script>";
} else { 
    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
    echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Hubo un problema, contacta al administrador.'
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
                <h1>Eliminar EVENTO</h1> <!-- Cambiado a "Evento" -->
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
                        <h3 class="card-title">Eliminar Evento</h3> <!-- Cambiado a "Evento" -->
                    </div>
                    <form method="post">
                        <div class="card-body">
                            <!-- ID -->
                            <div class="form-group">
                                <label for="id">ID</label>
                                <input type="hidden" class="form-control" name="id" value="<?php echo $record['id']; ?>">
                                <input type="text" class="form-control" value="<?php echo $record['id']; ?>" disabled>
                            </div>

                            <!-- Título -->
                            <div class="form-group">
                                <label for="titulo">Título</label>
                                <input type="text" class="form-control" name="titulo" required value="<?php echo $record['nombre_producto']; ?>" disabled>
                            </div>

                            <!-- Precio -->
                            <div class="form-group">
                                <label for="precio">Precio</label>
                                <input type="text" class="form-control" name="precio" required value="<?php echo $record['precio']; ?>" disabled>
                            </div>

                            <!-- Ubicación -->
                            <div class="form-group">
                                <label for="ubicacion">Ubicación</label>
                                <input type="text" class="form-control" name="ubicacion" required value="<?php echo $record['categoria']; ?>" disabled>
                            </div>

                            <!-- Fecha del Evento -->
                            <div class="form-group">
                                <label for="fecha_evento">Fecha del Evento</label>
                                <input type="date" class="form-control" name="fecha_evento" required value="<?php echo $record['fecha_lanzamiento']; ?>" disabled>
                            </div>

                            <!-- Hora del Evento -->
                            <div class="form-group">
                                <label for="hora">Hora</label>
                                <input type="time" class="form-control" name="hora" required value="" disabled>
                            </div>

                            <!-- Imagen -->
                            <div class="form-group">
                                <label for="imagen">Imagen</label>
                                
                                <br>
                                <p>Imagen actual: <img src="/TicketXPress/admin/evento/imagenes/<?php echo htmlspecialchars($record['imagen']); ?>" width="200"></p>
                            </div>

                        <!-- Confirmación de Desactivación -->
                        <div class="card-footer">
                            <button type="submit" class="btn btn-danger" >Eliminar</button>
                            <a href="/TicketXPress/admin/evento/list.php" class="btn btn-secondary">Cancelar</a>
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