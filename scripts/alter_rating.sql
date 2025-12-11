-- Create table for jeu ratings
CREATE TABLE IF NOT EXISTS jeu_ratings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_jeu INT NOT NULL,
  stars TINYINT NOT NULL CHECK (stars BETWEEN 1 AND 5),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_ratings_jeu FOREIGN KEY (id_jeu)
    REFERENCES jeux_video(id_jeu)
    ON DELETE CASCADE ON UPDATE CASCADE
);

-- Helper view: average rating per jeu
CREATE OR REPLACE VIEW v_jeu_rating_avg AS
SELECT id_jeu, ROUND(AVG(stars), 2) AS avg_stars, COUNT(*) AS votes
FROM jeu_ratings
GROUP BY id_jeu;
