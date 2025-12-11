-- Add a relation between articles and jeux_video
ALTER TABLE articles
  ADD COLUMN id_jeu INT NULL AFTER nom_auteur,
  ADD CONSTRAINT fk_articles_jeu
    FOREIGN KEY (id_jeu) REFERENCES jeux_video(id_jeu)
    ON DELETE SET NULL ON UPDATE CASCADE;

-- Example query to verify join in phpMyAdmin
-- SELECT a.id_article, a.titre, a.nom_auteur, j.nom AS nom_jeu
-- FROM articles a
-- LEFT JOIN jeux_video j ON j.id_jeu = a.id_jeu
-- ORDER BY a.id_article DESC;
