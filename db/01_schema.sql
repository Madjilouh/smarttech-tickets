CREATE DATABASE gestion_g7 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gestion_g7;

CREATE TABLE technicien (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(80) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  specialite VARCHAR(60) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE ticket (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(120) NOT NULL,
  description TEXT NULL,
  priorite ENUM('basse','moyenne','haute','critique') NOT NULL DEFAULT 'moyenne',
  statut ENUM('ouvert','en_cours','resolu','clos') NOT NULL DEFAULT 'ouvert',
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  technicien_id INT UNSIGNED NULL,
  CONSTRAINT fk_ticket_technicien FOREIGN KEY (technicien_id)
    REFERENCES technicien(id) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB;
