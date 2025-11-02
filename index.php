<?php
// Iniciar sesión
session_start();

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Plant Disease Detector</title>
    <link rel="stylesheet" href="css/styles.css" />
</head>

<body>
    <header>
        <h1>Detector de enfermedades de plantas</h1>
        <p>Identifique enfermedades en plantas de banano, arroz y café con nuestros modelos neuronales y obtenga
            resultados instantáneos. </p>
        <nav>
            <ul>
                <li><a href="#home" onclick="loadContent('home')">Home</a></li>
                <li><a href="#about" onclick="loadContent('about')">Acereca de nosotros</a></li>
                <li><a href="#contact" onclick="loadContent('contact')">Contactenos</a></li>
                <li><a href="#guide" onclick="loadContent('guide')">Guia</a></li>
            </ul>
        </nav>
    </header>

    <main id="content">
        <!-- El contenido inicial aquí -->
        <section id="home">
            <h2>Detección de enfermedades del banano</h2>
            <!-- Asegúrate de que las imágenes estén en la carpeta 'static/images' -->
            <img src="img/bananaPlants.webp" alt="Banana Disease Detection">
            <p>Detecta enfermedades comunes en cultivos de plátano como el sigatoka negra y
                el moko bacteriano.</p>
            <button class="boton-enfermedad" onclick="window.location.href='banana.html'"><strong>Explorar</strong></button>
        </section>
        <section>
            <h2>Detección de enfermedades del arroz</h2>
            <img src="img/ricePlants.webp" alt="Rice Disease Detection">
            <p>Identifica problemas como el tizón del arroz o la mancha marrón.</p>
            <button class="boton-enfermedad" onclick="window.location.href='arroz.html'"><strong>Explorar</strong></button>
        </section>
        <section>
            <h2>Detección de enfermedades del cafe</h2>
            <img src="img/coffeePlants.webp" alt="Coffee Disease Detection">
            <p>Diagnóstico de enfermedades del café, incluyendo la roya del café y la antracnosis.</p>
            <button class="boton-enfermedad" onclick="window.location.href='cafe.html'"><strong>Explorar</strong></button>
        </section>
    </main>

    <footer>
        <p>&copy; 2024 Plant Disease Detector</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
        crossorigin="anonymous"></script>
    <script src="js/script.js"></script>

</body>

</html>