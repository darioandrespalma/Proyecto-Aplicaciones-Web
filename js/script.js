let language = 'es';

document.querySelectorAll('.boton-enfermedad').forEach(button => {
    button.addEventListener('click', function () {
        const diseaseType = this.getAttribute('data-disease'); // Usar un atributo personalizado
        if (diseaseType === 'banana') {
            window.location.href = 'banana.html';
        } else if (diseaseType === 'arroz') {
            window.location.href = 'arroz.html';
        } else if (diseaseType === 'cafe') {
            window.location.href = 'cafe.html';
        }
    });
});

/**
 * Function to preview the selected image
 * @param {*} event - The event containing the selected image
 */

function previewImage(event) {
    var reader = new FileReader();
    reader.onload = function () {
        var output = document.getElementById('preview');
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}

/**
 * Function to load content dynamically based on the section
 * @param {string} section - The section to load
 */
function loadContent(section) {
    const content = document.getElementById('content');

    switch (section) {
        case 'home':
            content.innerHTML = `
                <section id="home">
                <h2>Detección de enfermedades del banano</h2>
                    <img src="img/bananaPlants.webp" alt="Banana Disease Detection" >
                    <p>Detecta enfermedades comunes en cultivos de plátano como el sigatoka negra y
                    el moko bacteriano.</p>
                    <button class="boton-enfermedad" onclick="window.location.href='banana.html'"><strong>Explorar</strong></button>
                </section>
                <section>
                    <h2>Detección de enfermedades del arroz</h2>
                    <img src="img/ricePlants.webp" alt="Rice Disease Detection" >
                    <p>Identifica problemas como el tizón del arroz o la mancha marrón.</p>
                    <button class="boton-enfermedad" onclick="window.location.href='arroz.html'"><strong>Explorar</strong></button>
                </section>
                <section>
                <h2>Detección de enfermedades del cafe</h2>
                    <img src="img/coffeePlants.webp" alt="Coffee Disease Detection" >
                    <p>Diagnóstico de enfermedades del café, incluyendo la roya del café y la antracnosis.</p>
                    <button class="boton-enfermedad" onclick="window.location.href='cafe.html'"><strong>Explorar</strong></button>
                </section>
            `;
            break
        case 'about':
            content.innerHTML = `
                <section id="about">
                    <h2>Sobre nosotros</h2>
                    <p>Nos dedicamos a ayudar a los agricultores a detectar y gestionar enfermedades de las plantas de manera eficiente 
                    y precisa. Para ello, hemos desarrollado una innovadora plataforma en línea que utiliza la inteligencia artificial
                    (IA) para identificar enfermedades en diferentes tipos de plantas, como banano, arroz y café. A través de nuestra 
                    página web, los usuarios pueden cargar imágenes de sus cultivos, y nuestra tecnología de IA analizará rápidamente 
                    las imágenes para identificar posibles enfermedades. Esto permite a los agricultores tomar decisiones informadas y 
                    oportunas para manejar los problemas de salud de sus cultivos, optimizando el uso de recursos y mejorando la 
                    productividad de sus fincas. Además, nuestro sistema está diseñado para ser fácil de usar y continuamente mejorado para adaptarse a las necesidades de los agricultores y a las nuevas amenazas 
                    de enfermedades de plantas.</p>
                </section>
            `;
            break;
        case 'contact':
            content.innerHTML = `
                <section id="contact">
                    <h2>Contactenos</h2>
                    
                        <div class = "centrar"> 
                        <p><strong>Name:</strong> Angel Cabezas<br>
                        <strong>Email:</strong> angel.cabezas@epn.edu.ec<br>
                        <strong>Phone:</strong> +593 98 581 9112<br><br>

                        <strong>Name:</strong> Dario Palma <br>
                        <strong>Email:</strong> dario.palma@epn.edu.ec<br>
                        <strong>Phone:</strong> +593 98 493 1545<br><br>

                        <strong>Name:</strong> Wilmer Guevara<br>
                        <strong>Email:</strong> wilmer.guevara@epn.edu.ec<br>
                        <strong>Phone:</strong> +593 96 209 4646</p>

                        <img src="img/logo-FIS.png" alt="Escuela Politécnica Nacional" >
                    </div>
                </section>
            `;
            break;
        case 'guide':
            content.innerHTML = `
                <section id="guide">
                    <h2>Guia</h2>
                    <p>Para utilizar el Detector hay que seguir los siguietes pasos:<p>
                        <p>1. Escoger el detector deseado.<p>
                        <p>2. Subir un archivo en formato de imagen (jpeg, png, webp).<p>
                        <p>3. Hacer click sobre el boton "Upload Image".<p>
                        <p>4. El resultado aparecera automaticamente debajo de dicho boton.<p>
                        <p>5. Para seguir probando con diferentes imagenes repetir desde el paso 2.<p>
                        <p>6. Para probar otro detector pulsar sobre el boton "Back Home".</p>
                </section>
            `;
            break;
        default:
            content.innerHTML = `<section><h2>Page not found</h2></section>`;
    }
}


