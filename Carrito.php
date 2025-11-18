<?php
session_start();
require 'includes/config/database.php';
$db = conectarDB();

// Verificar si el usuario está logueado
if (!isset($_SESSION['login']) || !$_SESSION['login']) {
    header('Location: /TicketXPress/index.php');
    exit;
}

// Compatibilidad: usar id_cliente si existe
if (!isset($_SESSION['id_usuario']) && isset($_SESSION['id_cliente'])) {
    $_SESSION['id_usuario'] = $_SESSION['id_cliente'];
}

// Obtener el ID del usuario logueado desde la sesión
$id_usuario = $_SESSION['id_usuario'];

// Consulta para obtener los datos del carrito del usuario logueado
$query = "
    SELECT c.id, u.nombre AS usuario, e.nombre_producto AS evento, e.imagen, 
           s.servicio AS servicio, c.cantidad
    FROM carrito c
    JOIN cliente u ON c.id_cliente = u.id
    JOIN producto e ON c.id_producto = e.id
    LEFT JOIN servicio_adicional s ON c.id_servicio = s.id
    WHERE c.id_cliente = $id_usuario
";
$resultado = mysqli_query($db, $query);

// Verificar si se envió el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $action = $_POST['action'];

    if ($id > 0) {
        if ($action === 'cancelar') {
            // Eliminar el producto del carrito
            $deleteQuery = "DELETE FROM carrito WHERE id = $id";
            mysqli_query($db, $deleteQuery);
        } elseif ($action === 'incrementar') {
            // Incrementar la cantidad
            $incrementQuery = "UPDATE carrito SET cantidad = cantidad + 1 WHERE id = $id";
            mysqli_query($db, $incrementQuery);
        } elseif ($action === 'decrementar') {
            // Decrementar la cantidad, pero no permitir valores negativos
            $decrementQuery = "UPDATE carrito SET cantidad = GREATEST(cantidad - 1, 1) WHERE id = $id";
            mysqli_query($db, $decrementQuery);
        }

        // Redirigir al carrito
        header('Location: carrito.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito</title>
    <link rel="stylesheet" href="/TicketXPress/build/css/carrito.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="background-class">
    <?php include 'includes/templates/navbar.php'; ?>

    <div class="container">
        <h1>- - - CARRITO DE COMPRAS - - - </h1>

        <!-- Tabla de carrito -->
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Imagen</th>
                    <th>Usuario</th>
                    <th>Producto</th>
                    <th>Servicio</th>
                    <th>Cantidad</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($resultado) > 0): ?>
                    <?php while ($row = mysqli_fetch_assoc($resultado)): ?>
                        <tr>
                            <td>
                                <img src="/TicketXPress/admin/evento/imagenes/<?php echo htmlspecialchars($row['imagen']); ?>" 
                                     alt="<?php echo htmlspecialchars($row['evento']); ?>" 
                                     style="width: 100px; height: auto;">
                            </td>
                            <td><?php echo htmlspecialchars($row['usuario']); ?></td>
                            <td><?php echo htmlspecialchars($row['evento']); ?></td>
                            <td><?php echo htmlspecialchars($row['servicio'] ?? 'Sin servicio'); ?></td>
                            <td><?php echo htmlspecialchars($row['cantidad']); ?></td>
                            <td>
                                <form method="post">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <button type="submit" name="action" value="decrementar">-</button>
                                    <button type="submit" name="action" value="incrementar">+</button>
                                    <button type="button" class="btn-cancelar" data-id="<?php echo $row['id']; ?>">Cancelar</button>
                                </form>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No tienes ningún producto en tu carrito.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php include 'includes/templates/footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Obtener todos los botones de cancelar
            const cancelButtons = document.querySelectorAll('.btn-cancelar');

            cancelButtons.forEach(button => {
                button.addEventListener('click', function () {
                    const id = this.dataset.id;
                    Swal.fire({
                        title: '¿Estás seguro?',
                        text: "Esto eliminará el producto del carrito.",
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Sí, eliminarlo',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Crear y enviar un formulario para cancelar
                            const form = document.createElement('form');
                            form.method = 'post';
                            form.innerHTML = `
                                <input type="hidden" name="id" value="${id}">
                                <input type="hidden" name="action" value="cancelar">
                            `;
                            document.body.appendChild(form);
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</body>
</html>

