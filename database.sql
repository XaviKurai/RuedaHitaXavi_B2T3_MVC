-- Preparació no destructiva: IF NOT EXISTS conserva la base de dades i les tasques existents.
CREATE DATABASE IF NOT EXISTS mini_mvc
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mini_mvc;

CREATE TABLE IF NOT EXISTS tasques (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Cada tasca d'exemple s'insereix només quan no hi ha cap fila amb el mateix nom.
-- Així es pot tornar a executar aquest fitxer sense duplicar les dades inicials.
INSERT INTO tasques (nom)
SELECT 'Comprar pa'
WHERE NOT EXISTS (SELECT 1 FROM tasques WHERE nom = 'Comprar pa');

INSERT INTO tasques (nom)
SELECT 'Estudiar PHP'
WHERE NOT EXISTS (SELECT 1 FROM tasques WHERE nom = 'Estudiar PHP');

INSERT INTO tasques (nom)
SELECT 'Fer exercici'
WHERE NOT EXISTS (SELECT 1 FROM tasques WHERE nom = 'Fer exercici');

INSERT INTO tasques (nom)
SELECT 'Fer una presentació'
WHERE NOT EXISTS (SELECT 1 FROM tasques WHERE nom = 'Fer una presentació');

INSERT INTO tasques (nom)
SELECT 'Preparar la defensa del projecte'
WHERE NOT EXISTS (SELECT 1 FROM tasques WHERE nom = 'Preparar la defensa del projecte');
