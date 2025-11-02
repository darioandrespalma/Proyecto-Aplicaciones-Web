-- Crear la base de datos
CREATE DATABASE plant_disease_detector;

-- Seleccionar la base de datos
USE plant_disease_detector;

-- Crear la tabla de usuarios
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL, -- Almacenaremos la contraseña encriptada
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar un usuario de prueba
INSERT INTO usuarios (usuario, password)
VALUES ('admin', MD5('admin123')); -- Usando MD5 como ejemplo de hash para contraseñas



-- Comando para inserta nuevos clientes
USE plant_disease_detector;

INSERT INTO usuarios (usuario, password)
VALUES ('dario', MD5('dario123'));