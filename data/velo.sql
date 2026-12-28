-- Base d'entraînement : location de vélos à Nador
-- Recharge ce fichier au début de chaque atelier pour repartir des mêmes données.
-- Montants en centimes (8000 = 80 MAD), comme dans Kari.

CREATE DATABASE IF NOT EXISTS velo_nador CHARACTER SET utf8mb4;
USE velo_nador;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS paiements;
DROP TABLE IF EXISTS locations;
DROP TABLE IF EXISTS velos;

CREATE TABLE velos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  modele VARCHAR(50) NOT NULL,
  reference VARCHAR(10) NOT NULL UNIQUE,
  prix_jour INT NOT NULL
);

CREATE TABLE locations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  velo_id INT NOT NULL,
  client VARCHAR(50) NOT NULL,
  date_debut DATE NOT NULL,
  date_fin DATE NOT NULL,
  prix_total INT NOT NULL,
  FOREIGN KEY (velo_id) REFERENCES velos(id)
);

CREATE TABLE paiements (
  id INT AUTO_INCREMENT PRIMARY KEY,
  location_id INT NOT NULL,
  montant INT NOT NULL,
  date_paiement DATE NOT NULL,
  FOREIGN KEY (location_id) REFERENCES locations(id)
);

INSERT INTO velos (modele, reference, prix_jour) VALUES
('VTT Rockrider', 'VEL-001', 8000),
('Vélo de ville', 'VEL-002', 5000),
('Vélo électrique', 'VEL-003', 15000),
('Vélo enfant', 'VEL-004', 3000),
('VTT Trek', 'VEL-005', 12000);

INSERT INTO locations (velo_id, client, date_debut, date_fin, prix_total) VALUES
(1, 'Amine', '2026-12-20', '2026-12-22', 24000),
(3, 'Sara', '2026-12-26', '2026-12-27', 30000),
(1, 'Yassine', '2026-12-28', '2026-12-28', 8000),
(2, 'Salma', '2027-01-02', '2027-01-04', 15000);

INSERT INTO paiements (location_id, montant, date_paiement) VALUES
(1, 10000, '2026-12-20'),
(1, 14000, '2026-12-22'),
(2, 10000, '2026-12-26');
