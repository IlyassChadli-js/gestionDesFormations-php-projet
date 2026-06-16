USE formation_app;

-- Pays
INSERT INTO pays (nom) VALUES
('Maroc'),
('Belgique'),
('France');

-- Villes
INSERT INTO villes (nom, id_pays) VALUES
('Casablanca', 1),
('Rabat', 1),
('Bruxelles', 2),
('Anvers', 2),
('Paris', 3),
('Lyon', 3);

-- Domaines
INSERT INTO domaines (nom) VALUES
('Management'),
('Informatique');

-- Sujets
INSERT INTO sujets (nom, id_domaine) VALUES
('Management de Projet', 1),
('Management des Services', 1),
('Développement Web', 2),
('Big Data', 2),
('Réseaux', 2);

-- Cours
INSERT INTO cours (nom, id_sujet) VALUES
('Scrum', 1),
('Prince 2', 1),
('ITIL', 2),
('COBIT', 2),
('HTML/CSS', 3),
('PHP/MySQL', 3),
('Hadoop', 4),
('Spark', 4),
('Cisco CCNA', 5);

-- Formateurs
INSERT INTO formateurs (nom, mode) VALUES
('Mohamed El Amrani', 'présentiel'),
('Sophie Lambert', 'distanciel');

-- Formations (1 formation = 1 combinaison cours + ville + formateur + prix)
INSERT INTO formations (id_cours, id_ville, id_formateur, prix) VALUES
(1, 1, 1, 1500.00), -- Scrum à Casablanca
(3, 3, 2, 1200.00), -- ITIL à Bruxelles
(6, 5, 1, 1800.00), -- PHP/MySQL à Paris
(9, 4, 2, 1300.00); -- Cisco à Anvers

-- Dates des formations (chaque formation peut avoir plusieurs dates)
INSERT INTO dates_formations (id_formation, date) VALUES
(1, '2025-06-10'),
(1, '2025-07-15'),
(2, '2025-07-05'),
(3, '2025-08-15'),
(4, '2025-09-01'),
(4, '2025-09-20');

-- Utilisateurs (mot de passe = test1234)
-- Hashed using password_hash('test1234', PASSWORD_DEFAULT)

INSERT INTO utilisateurs (nom_utilisateur, email, mot_de_passe, role) VALUES
('admin', 'admin@formation.com', '$2y$10$Qp8ESb2B8bSk.AkAt96A1W.N6uI5hlydP5vb8w4gdfO1D9pKQ6VSq', 'admin'),
('client1', 'client1@mail.com', '$2y$10$Qp8ESb2B8bSk.AkAt96A1W.N6uI5hlydP5vb8w4gdfO1D9pKQ6VSq', 'client'),
('client2', 'client2@mail.com', '$2y$10$Qp8ESb2B8bSk.AkAt96A1W.N6uI5hlydP5vb8w4gdfO1D9pKQ6VSq', 'client'),
('client3', 'client3@mail.com', '$2y$10$Qp8ESb2B8bSk.AkAt96A1W.N6uI5hlydP5vb8w4gdfO1D9pKQ6VSq', 'client'),
('client4', 'client4@mail.com', '$2y$10$Qp8ESb2B8bSk.AkAt96A1W.N6uI5hlydP5vb8w4gdfO1D9pKQ6VSq', 'client'),
('client5', 'client5@mail.com', '$2y$10$Qp8ESb2B8bSk.AkAt96A1W.N6uI5hlydP5vb8w4gdfO1D9pKQ6VSq', 'client');

-- Inscriptions
INSERT INTO inscriptions (id_utilisateur, id_date_formation) VALUES
(2, 1),
(3, 2),
(4, 3),
(5, 4),
(6, 5);
