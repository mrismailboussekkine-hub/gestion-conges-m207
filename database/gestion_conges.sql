-- Projet M207 - Gestion des congés
-- Les 7 tables du document « Tables BD » de Mme BAKHT SAIDA.
-- « Ajouté » : champ nécessaire pour respecter le sujet M207.
-- Attention : ce script efface l'ancienne base.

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
    nb_par_mois DECIMAL(4,1) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE type_conge (
    id_type INT PRIMARY KEY AUTO_INCREMENT,
    libelle_type VARCHAR(100) NOT NULL,
    description VARCHAR(255),
    prix_type DECIMAL(10,2),
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);

CREATE TABLE employe (
    cin VARCHAR(8) PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    responsable VARCHAR(3) NOT NULL DEFAULT 'non',
    login VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    adresse VARCHAR(150),
    date_naiss DATE,
    date_deb DATE,
    nom_entite VARCHAR(50),
    role VARCHAR(30) NOT NULL DEFAULT 'employe', -- Ajouté : employe, rh ou admin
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
    date_debut DATE NOT NULL,                    -- Ajouté
    date_fin DATE NOT NULL,                      -- Ajouté
    motif TEXT,                                  -- Ajouté
    piece_justificative VARCHAR(255),            -- Ajouté
    statut VARCHAR(30) NOT NULL DEFAULT 'En attente', -- Ajouté : En attente, Acceptée ou Refusée
    cin_employe VARCHAR(8) NOT NULL,
    id_type INT NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (cin_employe) REFERENCES employe(cin),
    FOREIGN KEY (id_type) REFERENCES type_conge(id_type)
);

CREATE TABLE solde_conge (
    id_solde INT PRIMARY KEY AUTO_INCREMENT,
    nbj DECIMAL(5,1) NOT NULL DEFAULT 0,
    DateDernier_Mise_Jour DATE,
    annee INT NOT NULL,                          -- Ajouté
    cin_employe VARCHAR(8) NOT NULL,
    id_type INT NOT NULL,                        -- Relation « concerne » du diagramme
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (cin_employe) REFERENCES employe(cin),
    FOREIGN KEY (id_type) REFERENCES type_conge(id_type),
    UNIQUE (cin_employe, id_type, annee)
);

CREATE TABLE historique_conge (
    id_historique INT PRIMARY KEY AUTO_INCREMENT,
    cin_employe VARCHAR(8) NOT NULL,
    type_conge VARCHAR(100) NOT NULL,
    nbj_conge DECIMAL(5,1) NOT NULL,
    date_deb_conge DATE NOT NULL,
    decision VARCHAR(30),                        -- Ajouté
    commentaire TEXT,                            -- Ajouté
    date_decision DATETIME,                      -- Ajouté
    cin_validateur VARCHAR(8),                   -- Ajouté : le RH qui a décidé
    id_demande INT NOT NULL UNIQUE,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (id_demande) REFERENCES conge(id_demande),
    FOREIGN KEY (cin_validateur) REFERENCES employe(cin)
);
