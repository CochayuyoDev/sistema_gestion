CREATE DATABASE IF NOT EXISTS gestion_productos CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE gestion_productos;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    creado_en DATETIME DEFAULT CURRENT_TIMESTAMP,
    actualizado_en DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(200) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    stock INT NOT NULL DEFAULT 0,
    estado ENUM('activo','inactivo') NOT NULL DEFAULT 'activo',
    creado_en DATETIME DEFAULT CURRENT_TIMESTAMP,
    actualizado_en DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_estado (estado),
    INDEX idx_nombre (nombre)
);

INSERT INTO usuarios (nombre, correo, contrasena) VALUES 
('Administrador Principal', 'admin@sistema.pe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

INSERT INTO productos (nombre, descripcion, precio, stock, estado) VALUES
('Laptop HP Pavilion', 'Laptop de 15.6 pulgadas con procesador Intel Core i5, 8GB RAM, 512GB SSD', 2499.90, 15, 'activo'),
('Mouse Logitech G502', 'Mouse gaming con sensor HERO 25K, 11 botones programables, peso ajustable', 299.90, 42, 'activo'),
('Teclado Mecanico Redragon', 'Teclado mecanico con switches red, iluminacion RGB, anti-ghosting', 189.90, 28, 'activo'),
('Monitor Samsung 27"', 'Monitor curvo de 27 pulgadas, resolucion Full HD 1920x1080, 75Hz', 899.00, 8, 'activo'),
('Audifonos Sony WH-1000XM4', 'Audifonos con cancelacion de ruido, 30 horas de bateria, conexion Bluetooth', 1299.00, 0, 'inactivo'),
('Disco Duro Externo 1TB', 'Disco duro portatil USB 3.0, compatible con Windows y Mac', 249.00, 55, 'activo');
