<?php
require 'includes/config/database.php'; // Conexión a la BD
$db = conectarDB(); // Conectar a la base de datos
$errores = [];
$success = false; // Variable para manejar el éxito del registro

// Comprobar si el formulario ha sido enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'register') {
        // Registro de cliente
        $nombre = mysqli_real_escape_string($db, $_POST['nombre'] ?? '');
        $apellido = mysqli_real_escape_string($db, $_POST['apellido'] ?? '');
        $email = mysqli_real_escape_string($db, $_POST['email'] ?? '');
        $password = mysqli_real_escape_string($db, $_POST['password'] ?? '');
        $rol = 'cliente'; // Por defecto, rol cliente

        // Si el email contiene '@admin.com' se asigna rol admin
        if (strpos($email, '@admin.com') !== false) {
            $rol = 'admin';
        }

        // Validación de campos
        if (!$nombre) $errores[] = "El nombre es obligatorio";
        if (!$apellido) $errores[] = "El apellido es obligatorio";
        if (!$email) $errores[] = "El email es obligatorio";
        if (!$password) $errores[] = "El password es obligatorio";

        // Verificar si ya existe el email en tabla cliente
        if (empty($errores)) {
            $query = "SELECT * FROM cliente WHERE email = '$email'";
            $resultado = mysqli_query($db, $query);
            if (mysqli_num_rows($resultado) > 0) {
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: 'Este correo ya está registrado. Intente iniciar sesión o use otro correo.'
                    }).then(() => {
                        window.location.href = 'Log.php';
                    });
                </script>";
            } else {
                // Si no existe, registramos al cliente
                $passwordHash = password_hash($password, PASSWORD_BCRYPT);
                $query = "INSERT INTO cliente (nombre, apellido, email, password, rol) VALUES ('$nombre', '$apellido', '$email', '$passwordHash', '$rol')";
                $resultado = mysqli_query($db, $query);

                if ($resultado) {
                    $success = true;
                    echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>";
                    echo "<script>
                        Swal.fire({
                            position: 'top-end',
                            icon: 'success',
                            title: 'Se registró correctamente',
                            showConfirmButton: false,
                            timer: 1500
                        }).then(() => {
                            window.location.href = 'Log.php';
                        });
                    </script>";
                } else {
                    $errores[] = "Hubo un problema al registrar el cliente. Contacte al administrador.";
                }
            }
        }
    } elseif ($action === 'login') {
        // Login de cliente
        $email = mysqli_real_escape_string($db, $_POST['email'] ?? '');
        $password = mysqli_real_escape_string($db, $_POST['password'] ?? '');

        // Validación
        if (!$email) $errores[] = "El email es obligatorio";
        if (!$password) $errores[] = "El password es obligatorio";

        if (empty($errores)) {
            $query = "SELECT * FROM cliente WHERE email = '$email'";
            $resultado = mysqli_query($db, $query);

            if ($resultado && mysqli_num_rows($resultado) === 1) {
                $cliente = mysqli_fetch_assoc($resultado);
                if (password_verify($password, $cliente['password'])) {
                    session_start();
                    $_SESSION['cliente'] = $cliente['email'];
                    $_SESSION['nombre'] = $cliente['nombre'];
                    $_SESSION['rol'] = $cliente['rol'];
                    $_SESSION['login'] = true;
                    $_SESSION['id_cliente'] = $cliente['id'];
                    $_SESSION['id_usuario'] = $cliente['id']; // Agregado para compatibilidad con index.php

                    // Redirigir a la página principal
                    header('Location: /TicketXPress/index.php');
                    exit;
                } else {
                    $errores[] = "El password es incorrecto";
                }
            } else {
                $errores[] = "El cliente no existe";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://kit.fontawesome.com/869dc8f5ef.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="/TicketXPress/build/css/log.css?v=1.7" />
    <title>Login / Registro</title>
</head>
<body>
    <button id="backButton" onclick="goBack()">VOLVER</button>
    <div class="container" id="container">
        <!-- Formulario de Registro -->
        <div class="form-container sign-up-container">
            <form action="log.php" method="POST">
                <h1>Crea tu Cuenta</h1>

                <?php if ($success): ?>
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                    Swal.fire({
                        position: "top-end",
                        icon: "success",
                        title: "¡Te has registrado exitosamente! Ahora puedes iniciar sesión.",
                        showConfirmButton: false,
                        timer: 1500
                    });
                </script>
                <?php endif; ?>

                <?php foreach ($errores as $error): ?>
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <script>
                        Swal.fire({
                            position: "top-end",
                            icon: "error",
                            title: "<?php echo $error; ?>",
                            showConfirmButton: false,
                            timer: 1500
                        });
                    </script>
                <?php endforeach; ?>

                <div class="social-container">
                    <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social"><i class="fab fa-google" id="red"></i></a>
                    <a href="#" class="social"><i class="fab fa-apple" id="black"></i></a>
                </div>
                <span>o usa tu email como registro</span>
                <input type="text" name="nombre" placeholder="Nombres" required />
                <input type="text" name="apellido" placeholder="Apellidos" required />
                <input type="email" name="email" placeholder="Email" required />
                <input type="password" name="password" placeholder="Contraseña" required />
                
                <button id="lila" type="submit">Registrar</button>
                <input type="hidden" name="action" value="register">
            </form>
        </div>

        <!-- Formulario de Login -->
        <div class="form-container sign-in-container">
            <form action="log.php" method="POST">
                <h1>Iniciar Sesión</h1>

                <?php foreach ($errores as $error): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endforeach; ?>

                <div class="social-container">
                    <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social"><i class="fab fa-google" id="red"></i></a>
                    <a href="#" class="social"><i class="fab fa-apple" id="black"></i></a>
                </div>
                <span>o usa tu email</span>
                <input type="email" name="email" placeholder="Email" required />
                <input type="password" name="password" placeholder="Password" required />
                <a href="#">Olvidaste tu contraseña?</a>
                <button type="submit">Iniciar sesión</button>
                <input type="hidden" name="action" value="login">
            </form>
        </div>

        <!-- Overlay para cambiar entre formularios -->
        <div class="overlay-container">
            <div class="overlay">
                <div class="overlay-panel overlay-left">
                    <h1>¡Bienvenido!</h1>
                    <p>Inicia sesión con tu cuenta</p>
                    <button class="ghost" id="signIn">Inicia sesión</button>
                </div>
                <div class="overlay-panel overlay-right">
                    <h1>Bienvenido a Ticket X Press</h1>
                    <p>Crea tu cuenta</p>
                    <button class="ghost" id="signUp">Registrar</button>
                </div>
            </div>
        </div>
    </div>
    <script src="./build/js/log.js"></script>
    <script>
      function goBack() {
        window.history.back();
      }
    </script>
    <script src="/TicketXPress/build/js/log.js"></script>
</body>
</html>

