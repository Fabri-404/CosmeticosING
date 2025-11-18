<?php
require 'includes/config/database.php';
$db = conectarDB();
require 'includes/funciones.php';



// Verificar si la conexión a la base de datos es exitosa
if (!$db) {
    die("Error de conexión a la base de datos: " . mysqli_connect_error());
}

// Verificar si el usuario está logueado
session_start();
if (!isset($_SESSION['login']) || !$_SESSION['login']) {
    header('Location: /TicketXPress/index.php');
    exit;
}

// Obtener el ID del usuario logueado desde la sesión
$id_usuario = $_SESSION['id_usuario']; // Asegúrate de tener este dato en la sesión al iniciar sesión

?>
<!-- Formulario para seleccionar evento -->
<form method="POST" action="procesar_evento.php">
                                <div class="form-group">
                                    <label for="evento">Selecciona un evento:</label>
                                    <select name="id_evento" id="evento" class="form-control" required>
                                        <option value="">Seleccione un evento</option>
                                        <?php
                                        // Consulta SQL con filtro para el usuario logueado, y solo seleccionando el evento
                                        $con_sql = '
                                            SELECT e.id, e.titulo AS evento
                                            FROM carrito c
                                            JOIN evento e ON c.id_evento = e.id
                                            WHERE c.id_usuario = ' . $id_usuario;  // Filtro para el usuario logueado

                                        // Ejecutar la consulta
                                        $res = mysqli_query($db, $con_sql);

                                        // Comprobar si la consulta fue exitosa
                                        if (!$res) {
                                            die("Error en la consulta: " . mysqli_error($db));
                                        }

                                        // Verificar si hay resultados
                                        if (mysqli_num_rows($res) > 0) {
                                            // Mostrar los datos en el select
                                            while ($reg = $res->fetch_assoc()) {
                                        ?>
                                                <option value="<?php echo $reg['id']; ?>"><?php echo $reg['evento']; ?></option>
                                        <?php
                                            }
                                        } else {
                                            // Si no hay resultados, mostrar un mensaje
                                            echo "<option value=''>No hay eventos disponibles</option>";
                                        }
                                        ?>
                                    </select>
                                </div>

                                <button type="submit" class="btn btn-primary">Seleccionar Evento</button>
                            </form>

