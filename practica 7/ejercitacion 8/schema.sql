CREATE DATABASE IF NOT EXISTS prueba;
USE prueba;

CREATE TABLE buscador (
  id INT AUTO_INCREMENT PRIMARY KEY,
  canciones VARCHAR(100) NOT NULL
);

INSERT INTO buscador (canciones) VALUES
('Bohemian Rhapsody'),
('Shape of You'),
('Hotel California'),
('Imagine'),
('Billie Jean'),
('Smells Like Teen Spirit'),
('Hey Jude'),
('Stairway to Heaven'),
('Like a Rolling Stone'),
('Wonderwall');
