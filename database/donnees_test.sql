-- Projet M207 - Données de test
-- À lancer après la création des tables. Mot de passe de tous les comptes : 123456
USE gestion_conges;
SET NAMES utf8mb4;

-- Nettoyer les anciens tests, dans l'ordre inverse
DELETE FROM historique_conge;
DELETE FROM solde_conge;
DELETE FROM conge;
DELETE FROM employe;
DELETE FROM type_conge;
DELETE FROM type_employe;
DELETE FROM service;

INSERT INTO service (id_service, nom_service, fonctionnalite) VALUES
(1, 'Informatique', 'Développement'),
(2, 'Ressources humaines', 'Gestion du personnel');

-- nb_par_mois : valeur de test, à confirmer
INSERT INTO type_employe (id_type_emp, type_emp, nb_par_mois) VALUES
(1, 'Cadre', 2),
(2, 'Employé', 2);

INSERT INTO type_conge (id_type, libelle_type, description) VALUES
(1, 'Annuel', 'Congé annuel'),
(2, 'Maladie', 'Congé maladie avec justificatif'),
(3, 'Exceptionnel', 'Congé pour un événement familial');

INSERT INTO employe (cin, nom, prenom, login, password, role, adresse, date_naiss, date_deb, nom_entite, id_service, id_type_emp) VALUES
('AA111111', 'Hamdach', 'Oumaima', 'oumaima.hamdach', '$2y$10$iPztKS.gNQOn6H4/T7Iw..19dph9bVi/vzEeyJJEuiTdNuzDz5SVK', 'employe', 'Casablanca', '2004-01-01', '2026-12-23', 'Siege', 1, 2),
('AA222222', 'Alalou', 'Aya', 'aya.alalou', '$2y$10$iPztKS.gNQOn6H4/T7Iw..19dph9bVi/vzEeyJJEuiTdNuzDz5SVK', 'employe', 'Casablanca', '2004-01-01', '2026-12-23', 'Siege', 1, 2),
('AA333333', 'Haoun', 'Youssra', 'youssra.haoun', '$2y$10$iPztKS.gNQOn6H4/T7Iw..19dph9bVi/vzEeyJJEuiTdNuzDz5SVK', 'employe', 'Casablanca', '2004-01-01', '2026-12-23', 'Siege', 1, 2),
('AA444444', 'Rhazali', 'Anas', 'anas.rhazali', '$2y$10$iPztKS.gNQOn6H4/T7Iw..19dph9bVi/vzEeyJJEuiTdNuzDz5SVK', 'admin', 'Casablanca', '2004-01-01', '2026-12-23', 'Siege', 1, 2),
('AA555555', 'Arjaoui', 'Meryem', 'meryem.arjaoui', '$2y$10$iPztKS.gNQOn6H4/T7Iw..19dph9bVi/vzEeyJJEuiTdNuzDz5SVK', 'rh', 'Casablanca', '2004-01-01', '2026-12-23', 'Siege', 2, 2),
('AA666666', 'Bouskine', 'Ismail', 'ismail.bouskine', '$2y$10$iPztKS.gNQOn6H4/T7Iw..19dph9bVi/vzEeyJJEuiTdNuzDz5SVK', 'responsable', 'Casablanca', '2004-01-01', '2026-12-23', 'Siege', 1, 1);

INSERT INTO conge (nbj_dem, date_debut, date_fin, motif, cin_employe, id_type) VALUES
(5, '2027-01-04', '2027-01-08', 'Congé annuel', 'AA111111', 1);

INSERT INTO solde_conge (nbj, annee, date_dernier_mise_a_jour, cin_employe) VALUES
(22, 2027, '2026-12-24', 'AA111111'),
(22, 2027, '2026-12-24', 'AA222222'),
(22, 2027, '2026-12-24', 'AA333333'),
(22, 2027, '2026-12-24', 'AA444444'),
(22, 2027, '2026-12-24', 'AA555555'),
(22, 2027, '2026-12-24', 'AA666666');
