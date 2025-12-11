<?php
require_once '../Models/article.php';
require_once '../config/database.php';

class ArticleController {
    private $db;
    private $article;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->article = new Article();
    }

    public function index() {
        require_once '../Models/article.php';
        $article = new Article();
        if ((isset($_GET['source']) && $_GET['source']==='front')) {
            include '../Views/frontoffice/articles_list.php';
        } else {
            include '../Views/backoffice/article_index.php';
        }
    }

    public function create() {
        if ($_POST) {
            $this->article->titre = $_POST['titre'];
            $this->article->contenu = $_POST['contenu'];
            $this->article->nom_auteur = $_POST['nom_auteur'];
            $this->article->id_jeu = isset($_POST['id_jeu']) && $_POST['id_jeu'] !== '' ? $_POST['id_jeu'] : null;

            if ($this->article->create()) {
                header('Location: index.php?action=article_index&success=Article ajouté avec succès');
            } else {
                echo "Erreur lors de l'ajout de l'article.";
            }
        } else {
            include '../Views/backoffice/article_create.php';
        }
    }

    public function edit() {
        if (!isset($_GET['id']) || $_GET['id'] == '') {
            header('Location: index.php?action=article_index');
            return;
        }

        $this->article->id_article = $_GET['id'];
        $this->article->readOne();

        if ($_POST) {
            $this->article->titre = $_POST['titre'];
            $this->article->contenu = $_POST['contenu'];
            $this->article->nom_auteur = $_POST['nom_auteur'];
            $this->article->id_jeu = isset($_POST['id_jeu']) && $_POST['id_jeu'] !== '' ? $_POST['id_jeu'] : null;

            if ($this->article->update()) {
                header('Location: index.php?action=article_index&success=Article mis à jour avec succès');
            } else {
                echo "Erreur lors de la mise à jour de l'article.";
            }
        } else {
            include '../Views/backoffice/article_edit.php';
        }
    }

    public function delete() {
        if (!isset($_GET['id']) || $_GET['id'] == '') {
            header('Location: index.php?action=article_index');
            return;
        }

        $this->article->id_article = $_GET['id'];

        if ($this->article->delete()) {
            header('Location: index.php?action=article_index&success=Article supprimé avec succès');
        } else {
            echo "Erreur lors de la suppression de l'article.";
        }
    }
}
?>
