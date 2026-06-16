DROP DATABASE IF EXISTS formation_app;
CREATE DATABASE formation_app;
USE formation_app;

CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_utilisateur VARCHAR(100) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    role ENUM('admin','client') NOT NULL,
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE pays (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE villes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    id_pays INT NOT NULL,
    FOREIGN KEY (id_pays) REFERENCES pays(id) ON DELETE CASCADE
);

CREATE TABLE domaines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

CREATE TABLE sujets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    id_domaine INT NOT NULL,
    FOREIGN KEY (id_domaine) REFERENCES domaines(id) ON DELETE CASCADE
);

CREATE TABLE cours (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    id_sujet INT NOT NULL,
    FOREIGN KEY (id_sujet) REFERENCES sujets(id) ON DELETE CASCADE
);

CREATE TABLE formateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    mode ENUM('présentiel','distanciel') NOT NULL
);

CREATE TABLE formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_cours INT NOT NULL,
    id_ville INT NOT NULL,
    id_formateur INT NOT NULL,
    prix DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_cours) REFERENCES cours(id) ON DELETE CASCADE,
    FOREIGN KEY (id_ville) REFERENCES villes(id) ON DELETE CASCADE,
    FOREIGN KEY (id_formateur) REFERENCES formateurs(id) ON DELETE CASCADE
);

CREATE TABLE dates_formations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_formation INT NOT NULL,
    date DATE NOT NULL,
    FOREIGN KEY (id_formation) REFERENCES formations(id) ON DELETE CASCADE
);

CREATE TABLE inscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_utilisateur INT NOT NULL,
    id_date_formation INT NOT NULL,
    date_inscription DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (id_date_formation) REFERENCES dates_formations(id) ON DELETE CASCADE
);
