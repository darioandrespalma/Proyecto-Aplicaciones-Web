// Funcion para establecer el idioma seleccionado
function setLanguage(language) {
    // Guardar el idioma seleccionado en el local storage
    localStorage.setItem('language', language);
    // Traducir la página al idioma seleccionado
    translatePage(language);
}

// Funcion para traducir la página al idioma seleccionado
function translatePage(language) {
    if (language === 'en') {
        // Traducir al inglés
        document.getElementById('title-1').innerText = 'PLANT';
        document.getElementById('title-2').innerText = 'DISEASE';
        document.getElementById('title-3').innerText = 'DETECTOR AI';
        document.getElementById('language-button').innerText = 'English';
        document.getElementById('login-button').innerText = 'Login';
        document.getElementById('welcome-text').innerText = 'Welcome to Plant Disease Detector AI! Simplify the care of your crops with our advanced technology.';
        document.getElementById('optimize-text').innerText = 'Optimize your crops with artificial intelligence: fast, accurate, and reliable.';
        document.getElementById('more-info-button').innerText = 'Want to know more about us?';
    } else {
        // traducir al español
        document.getElementById('title-1').innerText = 'PLANT';
        document.getElementById('title-2').innerText = 'DISEASE';
        document.getElementById('title-3').innerText = 'DETECTOR IA';
        document.getElementById('language-button').innerText = 'Español';
        document.getElementById('login-button').innerText = 'Iniciar sesión';
        document.getElementById('welcome-text').innerText = '¡Bienvenido a Plant Disease Detector IA! Simplifica el cuidado de tus cultivos con nuestra tecnología avanzada.';
        document.getElementById('optimize-text').innerText = 'Optimiza tus cultivos con inteligencia artificial: rápido, preciso y confiable.';
        document.getElementById('more-info-button').innerText = '¿Quieres saber más de nosotros?';
    }
}

// Evento que se ejecuta cuando el contenido del DOM ha sido cargado
document.addEventListener('DOMContentLoaded', (event) => {
    // Obtiene el idioma guardado en local storage o establece español por defecto
    const language = localStorage.getItem('language') || 'es';
    translatePage(language);
});