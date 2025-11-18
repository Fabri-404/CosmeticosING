<?php
require 'includes/config/database.php';
$db = conectarDB();

// Datos del usuario de prueba
$nombre = 'Admin';
$apellido = 'Sistema';
$email = 'admin@ticketxpress.com';
$password = 'admin123';
$rol = 'admin';

// Generar hash del password
$password_hash = password_hash($password, PASSWORD_BCRYPT);

// Verificar si el usuario ya existe
$checkQuery = "SELECT id FROM cliente WHERE email = '$email'";
$checkResult = mysqli_query($db, $checkQuery);

if (mysqli_num_rows($checkResult) > 0) {
    // Si existe, actualizar el password
    $updateQuery = "UPDATE cliente SET password = '$password_hash' WHERE email = '$email'";
    if (mysqli_query($db, $updateQuery)) {
        echo "<div style='padding: 20px; font-family: Arial;'>";
        echo "<h2 style='color: green;'>✅ Password actualizado correctamente</h2>";
        echo "<p>El usuario ya existía y se actualizó su contraseña.</p>";
    } else {
        echo "<div style='padding: 20px; font-family: Arial;'>";
        echo "<h2 style='color: red;'>❌ Error al actualizar: " . mysqli_error($db) . "</h2>";
    }
} else {
    // Si no existe, crear nuevo usuario
    $insertQuery = "INSERT INTO cliente (nombre, apellido, email, password, rol) 
                    VALUES ('$nombre', '$apellido', '$email', '$password_hash', '$rol')";
    if (mysqli_query($db, $insertQuery)) {
        echo "<div style='padding: 20px; font-family: Arial;'>";
        echo "<h2 style='color: green;'>✅ Usuario creado correctamente</h2>";
        echo "<p>Se ha creado un nuevo usuario administrador.</p>";
    } else {
        echo "<div style='padding: 20px; font-family: Arial;'>";
        echo "<h2 style='color: red;'>❌ Error al crear: " . mysqli_error($db) . "</h2>";
    }
}

echo "<hr>";
echo "<h3>Credenciales de acceso:</h3>";
echo "<p><strong>Email:</strong> $email</p>";
echo "<p><strong>Password:</strong> $password</p>";
echo "<p><strong>Rol:</strong> $rol</p>";
echo "<br>";
echo "<a href='Log.php' style='background: #512da8; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Ir al Login</a>";
echo "</div>";

mysqli_close($db);
?>
