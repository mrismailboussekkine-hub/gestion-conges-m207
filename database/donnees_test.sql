-- Projet M207 - Données de test
-- À lancer après la création des tables. Mot de passe : 123456, et 12345678 pour ismail.boussekkine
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

-- nb_par_mois : valeurs de test, à confirmer
INSERT INTO type_employe (id_type_emp, type_emp, nb_par_mois) VALUES
(1, 'Cadre', 2),
(2, 'Employé', 1.5);

INSERT INTO type_conge (id_type, libelle_type, description) VALUES
(1, 'Annuel', 'Congé annuel'),
(2, 'Maladie', 'Congé maladie avec justificatif'),
(3, 'Exceptionnel', 'Congé pour un événement familial');

INSERT INTO employe (cin, nom, prenom, responsable, login, password, adresse, date_naiss, date_deb, nom_entite, role, id_service, id_type_emp) VALUES
('AA111111', 'Hamdach', 'Oumaima', 'non', 'oumaima.hamdach', '$2y$10$iPztKS.gNQOn6H4/T7Iw..19dph9bVi/vzEeyJJEuiTdNuzDz5SVK', 'Casablanca', '2004-01-01', '2026-12-23', 'Siege', 'employe', 1, 2),
('AA222222', 'Alalou', 'Aya', 'non', 'aya.alalou', '$2y$10$iPztKS.gNQOn6H4/T7Iw..19dph9bVi/vzEeyJJEuiTdNuzDz5SVK', 'Casablanca', '2004-01-01', '2026-12-23', 'Siege', 'employe', 1, 2),
('AA333333', 'Haoun', 'Youssra', 'non', 'youssra.haoun', '$2y$10$iPztKS.gNQOn6H4/T7Iw..19dph9bVi/vzEeyJJEuiTdNuzDz5SVK', 'Casablanca', '2004-01-01', '2026-12-23', 'Siege', 'employe', 1, 2),
('AA444444', 'Rhazali', 'Anas', 'non', 'anas.rhazali', '$2y$10$iPztKS.gNQOn6H4/T7Iw..19dph9bVi/vzEeyJJEuiTdNuzDz5SVK', 'Casablanca', '2004-01-01', '2026-12-23', 'Siege', 'admin', 1, 2),
('AA555555', 'Arjaoui', 'Meryem', 'non', 'meryem.arjaoui', '$2y$10$iPztKS.gNQOn6H4/T7Iw..19dph9bVi/vzEeyJJEuiTdNuzDz5SVK', 'Casablanca', '2004-01-01', '2026-12-23', 'Siege', 'rh', 2, 2),
('AA666666', 'Boussekkine', 'Ismail', 'oui', 'ismail.boussekkine', '$2y$10$2Y9gvDO.9rk4U5x0WC9Itu0okV1FyT3M7/1C5Vs/ZHuh.spboLIRC', 'Casablanca', '2004-01-01', '2026-12-23', 'Siege', 'admin', 1, 1);

INSERT INTO conge (id_demande, nbj_dem, date_debut, date_fin, motif, statut, cin_employe, id_type) VALUES
(1, 5, '2027-01-11', '2027-01-15', 'Voyage en famille', 'Acceptée', 'AA111111', 1),
(2, 1, '2027-03-04', '2027-03-04', 'Rendez-vous administratif', 'Refusée', 'AA111111', 3),
(3, 5, '2027-05-10', '2027-05-14', 'Repos', 'En attente', 'AA111111', 1),
(4, 12, '2027-08-02', '2027-08-13', 'Vacances d''été', 'En attente', 'AA222222', 1);

-- Solde annuel = nb_par_mois x 12, moins les congés acceptés
INSERT INTO solde_conge (nbj, DateDernier_Mise_Jour, annee, cin_employe, id_type) VALUES
(13, '2026-12-24', 2027, 'AA111111', 1),
(18, '2026-12-24', 2027, 'AA222222', 1),
(18, '2026-12-24', 2027, 'AA333333', 1),
(18, '2026-12-24', 2027, 'AA444444', 1),
(18, '2026-12-24', 2027, 'AA555555', 1),
(24, '2026-12-24', 2027, 'AA666666', 1);

INSERT INTO historique_conge (cin_employe, type_conge, nbj_conge, date_deb_conge, decision, commentaire, date_decision, cin_validateur, id_demande) VALUES
('AA111111', 'Annuel', 5, '2027-01-11', 'Acceptée', 'Bon congé', '2026-12-24 10:00:00', 'AA555555', 1),
('AA111111', 'Exceptionnel', 1, '2027-03-04', 'Refusée', 'Justificatif manquant', '2026-12-24 10:05:00', 'AA555555', 2);
