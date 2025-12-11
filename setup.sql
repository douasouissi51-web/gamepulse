CREATE DATABASE IF NOT EXISTS gamepulse;
USE gamepulse;

CREATE TABLE IF NOT EXISTS jeux_video (
    id_jeu INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    categorie VARCHAR(255) NOT NULL,
    plateforme VARCHAR(255) NOT NULL,
    reduction INT DEFAULT 0,
    lien_page_magazin VARCHAR(500) NOT NULL
);

CREATE TABLE IF NOT EXISTS articles (
    id_article INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(255) NOT NULL,
    contenu TEXT NOT NULL,
    nom_auteur VARCHAR(255) NOT NULL
);
