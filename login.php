<?php
// Manejo de errores si el parámetro 'error' está presente
$error = isset($_GET['error']) && $_GET['error'] == 'true';
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- CSS -->
    <link rel="stylesheet" href="css/Login.css?v=1.1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.0.0/animate.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <!-- Encabezado -->
    <header class="text-center py-4">
        <div class = "btn-div">
            <button class="button-return" onclick="window.location.href='home.html'">HOME</button>
        </div>
        <table class="mx-auto">
            <tr>
                <td><img src="img/logoLogin1.png" alt="Logo UTA" /></td>
                <td class="header-text">Plant Disease Detector IA</td>
                <td><img src="img/logoLogin2.png" alt="Logo FISEI" /></td>
            </tr>
        </table>
    </header>

    <!-- Contenido principal -->
    <main>
        <div class="Caja">
            <form action="config.php" method="post" class="text-center">
                <h1 class="animate__animated animate__backInLeft text-white">Sistema de Login</h1>

                <!-- Mostrar mensaje de error si el parámetro error=true está presente -->
                <?php if ($error): ?>
                    <h1 class='bad'>ERROR DE AUTENTICACIÓN</h1>
                <?php endif; ?>

                <div class="mb-3">
                    <label for="usuario" class="blanco">Usuario:</label>
                    <input type="text" id="usuario" name="usuario" placeholder="Ingrese su nombre" class="form-control"
                        required>
                </div>
                <div class="mb-3">
                    <label for="password" class="blanco">Contraseña:</label>
                    <input type="password" id="password" name="password" placeholder="Ingrese su contraseña"
                        class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success">Ingresar</button>
            </form>
        </div>
    </main>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>