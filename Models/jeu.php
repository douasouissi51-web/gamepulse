<?php
class Jeu {
    private $conn;
    private $table = "jeux_video";

    public $id_jeu, $nom, $categorie, $plateforme, $reduction, $lien_page_magazin;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $query = "SELECT * FROM $this->table ORDER BY nom";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function searchAndSort($q = null, $sort = null) {
        $where = '';
        $params = [];
        if ($q !== null && trim($q) !== '') {
            $where = "WHERE nom LIKE :q OR categorie LIKE :q OR plateforme LIKE :q";
            $params[':q'] = '%' . trim($q) . '%';
        }

        $orderBy = 'ORDER BY nom';
        $sort = $sort ?? '';
        switch ($sort) {
            case 'nom':
                $orderBy = 'ORDER BY nom';
                break;
            case 'categorie':
                $orderBy = 'ORDER BY categorie';
                break;
            case 'plateforme':
                $orderBy = 'ORDER BY plateforme';
                break;
            case 'reduction_desc':
                $orderBy = 'ORDER BY reduction DESC';
                break;
            case 'reduction_asc':
                $orderBy = 'ORDER BY reduction ASC';
                break;
            case 'id_desc':
                $orderBy = 'ORDER BY id_jeu DESC';
                break;
            case 'id_asc':
                $orderBy = 'ORDER BY id_jeu ASC';
                break;
        }

        $query = "SELECT * FROM $this->table " . $where . ' ' . $orderBy;
        $stmt = $this->conn->prepare($query);
        $stmt->execute($params);
        return $stmt;
    }

    public function create() {
        $query = "INSERT INTO $this->table SET nom=:nom, categorie=:categorie, plateforme=:plateforme, reduction=:reduction, lien_page_magazin=:lien";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([
            ':nom' => $this->nom,
            ':categorie' => $this->categorie,
            ':plateforme' => $this->plateforme,
            ':reduction' => $this->reduction,
            ':lien' => $this->lien_page_magazin
        ]);
        return true;
    }

    public function readOne() {
        $query = "SELECT * FROM $this->table WHERE id_jeu = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$this->id_jeu]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->nom = $row['nom'];
            $this->categorie = $row['categorie'];
            $this->plateforme = $row['plateforme'];
            $this->reduction = $row['reduction'];
            $this->lien_page_magazin = $row['lien_page_magazin'];
            return true;
        }
        return false;
    }

    public function update() {
        $query = "UPDATE $this->table SET nom=:nom, categorie=:categorie, plateforme=:plateforme, reduction=:reduction, lien_page_magazin=:lien WHERE id_jeu=:id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([
            ':nom' => $this->nom,
            ':categorie' => $this->categorie,
            ':plateforme' => $this->plateforme,
            ':reduction' => $this->reduction,
            ':lien' => $this->lien_page_magazin,
            ':id' => $this->id_jeu
        ]);
    }

    public function delete() {
        $query = "DELETE FROM $this->table WHERE id_jeu = ?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$this->id_jeu]);
    }
}
?>