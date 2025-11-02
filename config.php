<?php
// Iniciar sesión
session_start();

// Conexión a la base de datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "plant_disease_detector";

$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Procesar el formulario
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $password = $_POST['password'];

    // Sanitizar las entradas
    $usuario = $conn->real_escape_string($usuario);
    $password = $conn->real_escape_string($password);

    // Verificar usuario y contraseña
    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND password = MD5('$password')";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Login exitoso, guardar el usuario en la sesión
        $_SESSION['usuario'] = $usuario;

        // Redirigir al dashboard
        header("Location: index.php");
        exit();
    } else {
        // Login fallido
        header("Location: login.php?error=true");
        exit();
    }
}

$conn->close();
?>
