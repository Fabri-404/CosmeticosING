<?php
// Iniciar la sesión si aún no está iniciada
session_start();

// Verificar si el id_usuario está en la sesión
$id_usuario = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : null;

// Conectar a la base de datos
require 'includes/config/database.php';
$db = conectarDB();

// Verificar si los datos del formulario se han enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Capturar los datos enviados desde el formulario
    $id_evento = isset($_POST['id_evento']) ? $_POST['id_evento'] : null;
    $id_servicio = isset($_POST['id_servicio']) ? $_POST['id_servicio'] : null;
    $cantidad = isset($_POST['cantidad']) ? $_POST['cantidad'] : 0;

    if ($id_usuario && $id_evento && $id_servicio !== null) {
        // SQL para verificar si ya existe una fila para ese evento
        $query = "SELECT * FROM carrito_eventos WHERE id_evento = ? AND id_usuario = ?";
        $stmt = mysqli_prepare($db, $query);
        mysqli_stmt_bind_param($stmt, "ii", $id_evento, $id_usuario);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        // Si existe una fila, actualizar el id_servicio
        if (mysqli_num_rows($result) > 0) {
            $updateQuery = "UPDATE carrito_eventos SET id_servicio = ?, cantidad = ? WHERE id_evento = ? AND id_usuario = ?";
            $updateStmt = mysqli_prepare($db, $updateQuery);
            mysqli_stmt_bind_param($updateStmt, "iiii", $id_servicio, $cantidad, $id_evento, $id_usuario);
            $updateResult = mysqli_stmt_execute($updateStmt);

            if ($updateResult) {
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: '¡Éxito!',
                        text: 'Carrito actualizado correctamente.',
                        showConfirmButton: true,
                        confirmButtonText: 'Aceptar'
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
                        text: 'Error al actualizar el carrito.',
                        showConfirmButton: true,
                        confirmButtonText: 'Aceptar'
                    });
}); 
                </script>";
            }
        } else {
            $insertQuery = "INSERT INTO carrito_eventos (id_usuario, id_evento, id_servicio, cantidad) VALUES (?, ?, ?, ?)";
            $insertStmt = mysqli_prepare($db, $insertQuery);
            mysqli_stmt_bind_param($insertStmt, "iiii", $id_usuario, $id_evento, $id_servicio, $cantidad);
            $insertResult = mysqli_stmt_execute($insertStmt);

            if ($insertResult) {
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                        Swal.fire({
                            icon: 'success',
                            title: '¡Éxito!',
                            text: 'Nuevo servicio añadido al carrito.',
                            showConfirmButton: true,
                            confirmButtonText: 'Aceptar'
                        }).then(() => {
                            window.location.href = 'index.php';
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
                            text: 'Error al añadir el servicio al carrito.',
                            showConfirmButton: true,
                            confirmButtonText: 'Aceptar'
                        }).then(() => {
                            window.location.href = 'index.php';
                        });
                        });
                      </script>";
            }
        }

        mysqli_stmt_close($stmt);
        mysqli_stmt_close($updateStmt);
    } else {
        echo "<script>alert('Por favor selecciona un servicio y un evento válidos.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beauty x Care</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="/TicketXPress/build/css/app.css?v=3.0">
    <link rel="stylesheet" href="/TicketXPress/build/css/index.css?v=4.0">
</head>

<body>
    <?php
    include "includes/templates/navbar.php";
    include "includes/templates/header.php";
    ?>

    <div class='contenido'>
        <h1>- - - PRODUCTOS POPULARES - - -</h1>
        <div class="bannerevento">
            <div class="card mb-3">
                <img src="/TicketXPress/build/img/BAN.png" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title">Ciuda tu piel con Essencial para el verano</h5>
                    <p class="card-text">convirtiendo tu rutina en una experiencia de spa. Ideal para quienes buscan resultados visibles y un brillo saludable al instante.</p>
                    <p class="card-text"><small class="text-body-secondary">Actualizada hace 3 minutos</small></p>
                </div>
            </div>
        </div>
        <div class="tarjetas">
            <div class="row row-cols-1 row-cols-md-3 g-4">
                <div class="col">
                    <div class="card h-100 tarjeta-espacio">
                        <img src="/TicketXPress/build/img/lips.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Volumen Extremo para una Mirada Impactante</h5>
                            <p class="card-text">Descubre la máscara de pestañas que transforma tu mirada desde la primera pasada. Su fórmula ultranegra y su cepillo de cerdas densas aportan un volumen espectacular, dejando tus pestañas más largas, definidas y llenas de intensidad.
                            </p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">Actualizada hace 3 minutos</small>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card h-100 tarjeta-espacio">
                        <img src="/TicketXPress/build/img/lips1.png" class="card-img-top" alt="...">
                        <div class="card-body">
                            <h5 class="card-title">Cuidado Facial Premium para una Piel Radiante</h5>
                            <p class="card-text">Descubre nuestra línea de cuidado facial diseñada para nutrir, hidratar y revitalizar tu piel. Con ingredientes naturales y tecnología avanzada, lograrás un cutis radiante y saludable.</p>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary">Actualizada hace 10 minutos</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <h1> - - - ¿QUIENES SOMOS? - - - </h1>
        <div class="timeline">
            <div class="timeline-line"></div> <!-- Línea amarilla central -->
            <div class="timeline-container left">
                <div class="content">
                    <h3>Nuestros inicios</h3>
                    <p>Beauty X Care de Bolivia nació con la visión de ofrecer productos de belleza accesibles, seguros y de alta calidad, enfocándose en el cuidado personal y el bienestar de la piel. Desde el principio, buscamos acercar las mejores tendencias en cosmética a todas las personas, sin importar dónde se encuentren.</p>
                </div>
                <div class="circle">
                    <img src="./build/img/som1">
                </div>
            </div>

            <div class="timeline-container right">
                <div class="circle">
                    <img src="./build/img/somos2.png">
                </div>
                <div class="content">
                    <h3>Confianza</h3>
                    <p>A medida que crecía la confianza en Beauty X Care, más personas comenzaron a elegirnos como su marca de productos de belleza, confiando en nosotros para cuidar y resaltar su piel.</p>
                </div>
            </div>
            <div class="timeline-container left">
                <div class="content">
                    <h3>Interfaz</h3>
                    <p>Beauty X Care se enfocó en mejorar la experiencia de compra, introduciendo características como boletos electrónicos seguros y opciones de pago rápidas, lo que hizo que asistir a eventos fuera más fácil para todos.</p>
                </div>
                <div class="circle">
                    <img src="./build/img/somos3.png">
                </div>
            </div>
            <div class="timeline-container right">
                <div class="circle">
                    <img src="./build/img/somos4">
                </div>
                <div class="content">
                    <h3>Bolivia</h3>
                    <p>Hoy en día, Beauty X Care se ha convertido en una de las principales opciones de productos de belleza en Bolivia, conectando a miles de personas con experiencias inolvidables.</p>
                </div>
            </div>
        </div>
        <br><br><br><br><br><br><br>

        <h1>- - - PUNTOS EN TU CIUDAD - - -</h1>
        <div class="cuidades">
            <div id="carouselExampleFade" class="carousel slide carousel-fade">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <img src="/TicketXPress/build/img/santa.jpg" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="/TicketXPress/build/img/cocha.jpg" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="/TicketXPress/build/img/potosi.jpg" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="/TicketXPress/build/img/beni.jpg" class="d-block w-100" alt="...">
                    </div>
                    <div class="carousel-item">
                        <img src="/TicketXPress/build/img/oruro.jpg" class="d-block w-100" alt="...">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
        <br><br><br><br>
        <h1>- - - SERVICIOS ADICIONALES - - - </h1>
        <div class="servicios">
            <div class="row row-cols-1 row-cols-md-2 g-4">
                <?php
                // Consulta para obtener los servicios
                $query = "SELECT * FROM servicio_adicional";
                $res = mysqli_query($db, $query);

                // Generar dinámicamente las tarjetas de servicios
                while ($servicio = mysqli_fetch_assoc($res)) {
                ?>
                    <div class="col">
                        <div class="card">
                            <img src="/TicketXPress/admin/servicios/imagenes/<?php echo $servicio['img']; ?>" class="card-img-top" alt="<?php echo $servicio['servicio']; ?>">

                            <div class="card-body">
                                <h5 class="card-title"><?php echo $servicio['servicio']; ?></h5>

                                <!-- Botón para abrir el modal "Mas Información" -->
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalServicio<?php echo $servicio['id']; ?>">
                                    Mas Informacion
                                </button>

                                <!-- Modal "Mas Información" -->
                                <div class="modal fade" id="modalServicio<?php echo $servicio['id']; ?>" tabindex="-1" aria-labelledby="modalServicioLabel<?php echo $servicio['id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h1 class="modal-title fs-5 black-text" id="modalServicioLabel<?php echo $servicio['id']; ?>">
                                                    <?php echo $servicio['servicio']; ?>
                                                </h1>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                            </div>
                                            <div class="modal-body">
                                                <h3>Características</h3>
                                                <p><?php echo nl2br($servicio['caracteristicas']); ?></p>

                                                <h3>Precio y Detalles</h3>
                                                <p>Precio del Servicio: Bs <?php echo number_format($servicio['precio'], 2, ',', '.'); ?></p>
                                                <p><?php echo nl2br($servicio['detalle']); ?></p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Botón para abrir el modal "Tomar Pedido" -->
                                <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTomarPedido<?php echo $servicio['id']; ?>">
                                    Tomar Pedido
                                </button>

                                <!-- Modal para "Tomar Pedido" -->
                                <div class="modal fade" id="modalTomarPedido<?php echo $servicio['id']; ?>" tabindex="-1" aria-labelledby="modalTomarPedidoLabel<?php echo $servicio['id']; ?>" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalTomarPedidoLabel<?php echo $servicio['id']; ?>">Tomar Pedido</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                                            </div>
                                            <div class="modal-body">
                                                <!-- Formulario de selección de evento -->
                                                <form action="index.php" method="post">
                                                    <label>Producto:</label>
                                                    <select name="id_evento" class="form-control" required>
                                                        <?php 
                                                        $productosQuery = "SELECT id, nombre_producto as titulo FROM producto";
                                                        $productosResult = mysqli_query($db, $productosQuery);
                                                        while ($producto = mysqli_fetch_assoc($productosResult)): 
                                                        ?>
                                                            <option value="<?php echo $producto['id']; ?>"><?php echo $producto['titulo']; ?></option>
                                                        <?php endwhile; ?>
                                                    </select>
                                                    
                                                    <input type="hidden" name="id_servicio" value="<?php echo $servicio['id']; ?>"> <!-- ID del servicio -->
                                                    <input type="hidden" name="cantidad" value="1"> <!-- Suponiendo una cantidad por defecto -->

                                                    <br>
                                                    <button type="submit" class="btn btn-primary">Tomar Pedido</button>
                                                </form>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php
                }
                ?>
            </div>
        </div>
    </div>
    <!-- Fin del contenido principal -->

    <?php
    include "includes/templates/footer.php";
    ?>
</body>

</html>
