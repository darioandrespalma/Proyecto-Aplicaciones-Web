<?php
// Definir el directorio de carga
$upload_dir = 'uploads/';

// Verificar si el directorio existe, si no, crearlo
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true); // Crear el directorio con permisos de lectura y escritura
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        // Obtener el archivo subido
        $file = $_FILES['file'];

        // Ruta temporal donde se almacenará el archivo
        $tmp_name = $file['tmp_name'];
        $filename = $upload_dir . basename($file['name']); // Ruta donde se guardará el archivo

        // Intentar mover el archivo al directorio de destino
        if (move_uploaded_file($tmp_name, $filename)) {
            echo "Archivo subido exitosamente.<br>";

            // Preparar la solicitud cURL para enviar la imagen a la API de Python
            $url = 'http://localhost:5000/banana-disease';  // URL de la API de Python
            $data = array('file' => new CURLFile($filename));  // Crear el archivo para enviar

            // Usar cURL para hacer la solicitud POST a la API de Python
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);  // Enviar la imagen
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

            // Ejecutar la solicitud y recibir la respuesta
            $response = curl_exec($ch);
            curl_close($ch);

            // Verificar la respuesta de la API
            if ($response) {
                $prediction = json_decode($response, true);  // Decodificar la respuesta JSON
                // Mostrar el resultado de la predicción
                echo "Predicción: " . $prediction['prediction'];
            } else {
                echo "Error en la solicitud a la API.";
            }
        } else {
            echo "Error al mover el archivo al directorio de carga.";
        }
    } else {
        echo "No se ha seleccionado ningún archivo o error al subir el archivo.";
    }
}
?>