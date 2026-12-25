-- Projet M207 - Gestion des congés
-- Version finale - Attention : ce script efface l'ancienne base

DROP DATABASE IF EXISTS gestion_conges;
CREATE DATABASE gestion_conges CHARACTER SET utf8mb4;
USE gestion_conges;

-- InnoDB est nécessaire pour les clés étrangères (Wamp utilise MyISAM par défaut)
SET default_storage_engine = InnoDB;

CREATE TABLE service (
    id_service INT PRIMARY KEY AUTO_INCREMENT,
    nom_service VARCHAR(100) NOT NULL,
    fonctionnalite VARCHAR(150),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE type_employe (
    id_type_emp INT PRIMARY KEY AUTO_INCREMENT,
    type_emp VARCHAR(50) NOT NULL,
    nb_par_mois INT NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE type_conge (
    id_type INT PRIMARY KEY AUTO_INCREMENT,
    libelle_type VARCHAR(100) NOT NULL,
    description VARCHAR(255),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE employe (
    cin VARCHAR(8) PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    login VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(30) DEFAULT 'employe',
    adresse VARCHAR(150),
    date_naiss DATE,
    date_deb DATE,
    nom_entite VARCHAR(50),
    id_service INT NOT NULL,
    id_type_emp INT NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (id_service) REFERENCES service(id_service),
    FOREIGN KEY (id_type_emp) REFERENCES type_employe(id_type_emp)
);

CREATE TABLE conge (
    id_demande INT PRIMARY KEY AUTO_INCREMENT,
    nbj_dem INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    motif TEXT,
    piece_justificative VARCHAR(255),
    statut VARCHAR(30) DEFAULT 'En attente',
    cin_employe VARCHAR(8) NOT NULL,
    id_type INT NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (cin_employe) REFERENCES employe(cin),
    FOREIGN KEY (id_type) REFERENCES type_conge(id_type)
);

CREATE TABLE solde_conge (
    id_solde INT PRIMARY KEY AUTO_INCREMENT,
    nbj INT DEFAULT 22,
    annee INT NOT NULL,
    date_dernier_mise_a_jour DATE,
    cin_employe VARCHAR(8) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (cin_employe) REFERENCES employe(cin),
    UNIQUE (cin_employe, annee)
);

CREATE TABLE historique_conge (
    id_historique INT PRIMARY KEY AUTO_INCREMENT,
    nbj_conge INT,
    date_deb_conge DATE,
    decision VARCHAR(30),
    commentaire TEXT,
    date_decision DATETIME,
    cin_validateur VARCHAR(8),
    id_demande INT NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (id_demande) REFERENCES conge(id_demande),
    FOREIGN KEY (cin_validateur) REFERENCES employe(cin)
);
