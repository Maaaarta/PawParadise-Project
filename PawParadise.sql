-- base de datos
CREATE DATABASE IF NOT EXISTS PawParadise;
USE PawParadise;

-- tabla
CREATE TABLE IF NOT EXISTS contactos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    correo VARCHAR(50) NOT NULL,
    telefono VARCHAR(15) NOT NULL,
    mensaje VARCHAR(500) NOT NULL
);



