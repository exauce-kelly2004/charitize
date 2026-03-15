-- Base de données pour la plateforme Charitize (v2)
-- Cette version sert de point de départ "propre" pour redémarrer le projet.

CREATE DATABASE IF NOT EXISTS charitize_v2
    DEFAULT CHARACTER SET utf8mb4
    DEFAULT COLLATE utf8mb4_unicode_ci;
USE charitize_v2;

-- Table des administrateurs
CREATE TABLE administrateur (
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    telephone VARCHAR(20),
    photo VARCHAR(255),
    role ENUM('Super Admin', 'Modérateur', 'Admin') NOT NULL DEFAULT 'Admin',
    statut ENUM('Actif', 'Désactivé') NOT NULL DEFAULT 'Actif',
    date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des ONG
CREATE TABLE ong (
    id_ong INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(150) NOT NULL,
    nom_officiel VARCHAR(200),
    adresse TEXT,
    localisation VARCHAR(100),
    telephone VARCHAR(20),
    email VARCHAR(150) UNIQUE NOT NULL,
    mot_de_passe VARCHAR(255) NOT NULL,
    domaine VARCHAR(100),
    responsable VARCHAR(150),
    description TEXT,
    logo_image VARCHAR(255),
    statut ENUM('En attente', 'Validé', 'Rejeté') NOT NULL DEFAULT 'En attente',
    date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Table des projets
CREATE TABLE projet (
    id_projet INT AUTO_INCREMENT PRIMARY KEY,
    id_ong INT NOT NULL,
    titre_projet VARCHAR(200) NOT NULL,
    description TEXT,
    domaine VARCHAR(100),
    zone_intervention VARCHAR(100),
    date_debut DATE,
    date_fin DATE,
    budget DECIMAL(15,2),
    statut ENUM('En préparation', 'En cours', 'Terminé', 'Annulé') NOT NULL DEFAULT 'En préparation',
    image_projet VARCHAR(255),
    date_creation TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    date_modification TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_projet_ong FOREIGN KEY (id_ong) REFERENCES ong(id_ong) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Index pour améliorer les recherches
CREATE INDEX idx_ong_domaine ON ong(domaine);
CREATE INDEX idx_ong_localisation ON ong(localisation);
CREATE INDEX idx_projet_domaine ON projet(domaine);
CREATE INDEX idx_projet_zone ON projet(zone_intervention);
CREATE INDEX idx_projet_statut ON projet(statut);

-- Aucun administrateur par défaut n'est créé ici.
-- Pour initialiser la plateforme, utilisez :
--   http://localhost/charitize/admin/admin_register.php
