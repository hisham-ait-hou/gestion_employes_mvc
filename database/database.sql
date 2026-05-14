CREATE DATABASE IF NOT EXISTS gestion_employes
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE gestion_employes;

CREATE TABLE IF NOT EXISTS employes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(50) NOT NULL UNIQUE,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    salaire DECIMAL(10,2) NOT NULL DEFAULT 0,
    status VARCHAR(50) NOT NULL DEFAULT 'Actif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS vehicules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricule VARCHAR(50) NOT NULL UNIQUE,
    marque VARCHAR(100) NOT NULL,
    modele VARCHAR(100) NOT NULL,
    kilometrage INT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT IGNORE INTO employes (matricule, nom, prenom, salaire, status) VALUES
('EMP001', 'Ait Hou', 'Hisham', 8000, 'Actif'),
('EMP002', 'Alami', 'Youssef', 6500, 'Actif'),
('EMP003', 'Benali', 'Karim', 7000, 'Inactif');

INSERT IGNORE INTO vehicules (matricule, marque, modele, kilometrage) VALUES
('VH-001', 'Toyota', 'Hilux', 125000),
('VH-002', 'Dacia', 'Duster', 86000),
('VH-003', 'Renault', 'Kangoo', 142000);
