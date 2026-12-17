-- Base de données EsuProgress
-- Recréée à partir de la documentation technique et du code du site

CREATE DATABASE IF NOT EXISTS esuprogress CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE esuprogress;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('client', 'gestionnaire') NOT NULL DEFAULT 'client'
);

CREATE TABLE demandes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_client INT NOT NULL,
    matiere VARCHAR(100) NOT NULL,
    creneau VARCHAR(100) NOT NULL,
    message TEXT,
    statut ENUM('en_attente', 'validee', 'refusee') NOT NULL DEFAULT 'en_attente',
    date_demande DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_client) REFERENCES utilisateurs(id) ON DELETE CASCADE
);

CREATE TABLE parametres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    mode_maintenance TINYINT(1) NOT NULL DEFAULT 0,
    message_accueil TEXT
);

INSERT INTO parametres (mode_maintenance, message_accueil)
VALUES (0, 'Bienvenue sur EsuProgress, votre plateforme de soutien scolaire.');
