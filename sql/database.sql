CREATE DATABASE IF NOT EXISTS gestion_pedidos;
USE gestion_pedidos;

CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    borrado TINYINT(1) DEFAULT 0
);

CREATE TABLE productos (
    id_producto INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    borrado TINYINT(1) DEFAULT 0
);

CREATE TABLE pedidos (
    id_pedido INT AUTO_INCREMENT PRIMARY KEY,
    id_cliente INT NOT NULL,
    id_producto INT NOT NULL,
    fecha DATE NOT NULL,
    FOREIGN KEY (id_cliente) REFERENCES clientes(id_cliente),
    FOREIGN KEY (id_producto) REFERENCES productos(id_producto)
);

INSERT INTO clientes (nombre, email, telefono) VALUES
('Juan Pérez García', 'juan.perez@email.com', '600123456'),
('María López Martínez', 'maria.lopez@email.com', '600234567'),
('Carlos Sánchez Ruiz', 'carlos.sanchez@email.com', '600345678'),
('Ana Fernández Torres', 'ana.fernandez@email.com', '600456789'),
('Pedro González Díaz', 'pedro.gonzalez@email.com', '600567890'),
('Laura Martínez Gómez', 'laura.martinez@email.com', '600678901'),
('Javier Rodríguez Pérez', 'javier.rodriguez@email.com', '600789012'),
('Carmen Jiménez López', 'carmen.jimenez@email.com', '600890123'),
('Miguel Moreno García', 'miguel.moreno@email.com', '600901234'),
('Isabel Navarro Ruiz', 'isabel.navarro@email.com', '600012345');

INSERT INTO productos (nombre, precio) VALUES
('Portátil HP Pavilion', 799.99),
('Ratón Logitech MX Master', 89.99),
('Teclado Mecánico Corsair', 129.99),
('Monitor Samsung 27"', 299.99),
('Webcam Logitech HD', 69.99),
('Auriculares Sony WH-1000XM4', 279.99),
('Disco Duro SSD 1TB', 119.99),
('Impresora HP LaserJet', 199.99),
('Router WiFi TP-Link', 59.99),
('Cable HDMI 2m', 12.99);

INSERT INTO pedidos (id_cliente, id_producto, fecha) VALUES
(1, 1, '2024-01-15'),
(2, 3, '2024-01-18'),
(3, 5, '2024-01-22'),
(5, 2, '2024-02-01'),
(7, 4, '2024-02-10');
