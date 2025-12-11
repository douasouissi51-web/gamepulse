<?php
require_once '../config/database.php';

class Article {
    private $conn;
    private $table_name = "articles";

    public $id_article;
    public $titre;
    public $contenu;
    public $nom_auteur;
    public $id_jeu;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function read() {
        $query = "SELECT a.id_article, a.titre, a.contenu, a.nom_auteur, a.id_jeu, j.nom AS nom_jeu
                  FROM " . $this->table_name . " a
                  LEFT JOIN jeux_video j ON j.id_jeu = a.id_jeu
                  ORDER BY a.id_article DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table_name . " SET titre=:titre, contenu=:contenu, nom_auteur=:nom_auteur, id_jeu=:id_jeu";
        $stmt = $this->conn->prepare($query);

        $this->titre = htmlspecialchars(strip_tags($this->titre));
        $this->contenu = htmlspecialchars(strip_tags($this->contenu));
        $this->nom_auteur = htmlspecialchars(strip_tags($this->nom_auteur));

        $stmt->bindParam(":titre", $this->titre);
        $stmt->bindParam(":contenu", $this->contenu);
        $stmt->bindParam(":nom_auteur", $this->nom_auteur);
        $stmt->bindParam(":id_jeu", $this->id_jeu);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function readOne() {
        $query = "SELECT id_article, titre, contenu, nom_auteur, id_jeu FROM " . $this->table_name . " WHERE id_article = ? LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_article);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->titre = $row['titre'];
        $this->contenu = $row['contenu'];
        $this->nom_auteur = $row['nom_auteur'];
        $this->id_jeu = $row['id_jeu'];
    }

    public function update() {
        $query = "UPDATE " . $this->table_name . " SET titre = :titre, contenu = :contenu, nom_auteur = :nom_auteur, id_jeu = :id_jeu WHERE id_article = :id_article";
        $stmt = $this->conn->prepare($query);

        $this->titre = htmlspecialchars(strip_tags($this->titre));
        $this->contenu = htmlspecialchars(strip_tags($this->contenu));
        $this->nom_auteur = htmlspecialchars(strip_tags($this->nom_auteur));
        $this->id_article = htmlspecialchars(strip_tags($this->id_article));

        $stmt->bindParam(':titre', $this->titre);
        $stmt->bindParam(':contenu', $this->contenu);
        $stmt->bindParam(':nom_auteur', $this->nom_auteur);
        $stmt->bindParam(':id_article', $this->id_article);
        $stmt->bindParam(':id_jeu', $this->id_jeu);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_article = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(1, $this->id_article);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
}
?>
