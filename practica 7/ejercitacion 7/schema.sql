CREATE DATABASE IF NOT EXISTS compras;
USE compras;

CREATE TABLE catalogo (
  id INT AUTO_INCREMENT PRIMARY KEY,
  producto VARCHAR(100) NOT NULL,
  precio DECIMAL(9,2) NOT NULL
);

INSERT INTO catalogo (producto, precio) VALUES
('Mouse inalámbrico', 3500.00),
('Teclado mecánico', 12500.00),
('Monitor 24 pulgadas', 88000.00),
('Auriculares Bluetooth', 15900.00),
('Pendrive 64GB', 5200.00);
