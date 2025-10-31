CREATE DATABASE IF NOT EXISTS base2;
USE base2;

CREATE TABLE alumnos (
  codigo INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50),
  codigocurso INT,
  mail VARCHAR(50)
);

INSERT INTO alumnos (nombre, codigocurso, mail) VALUES
('Facundo Sosa', 1, 'facundo@mail.com'),
('Ana López', 2, 'ana@mail.com'),
('Carlos Díaz', 3, 'carlos@mail.com');
