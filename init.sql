-- Script de inicialización de la base de datos
-- Se ejecuta automáticamente al crear el contenedor MySQL

CREATE DATABASE IF NOT EXISTS holamundo
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE holamundo;

-- Tabla de mensajes
CREATE TABLE IF NOT EXISTS mensajes (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    texto      VARCHAR(255) NOT NULL,
    creado_en  TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Datos iniciales
INSERT INTO mensajes (texto) VALUES
    ('¡Hola Mundo desde MySQL!'),
    ('Aplicación PHP + MySQL corriendo con Docker Compose 🐳'),
    ('Base de datos conectada exitosamente ✅');
