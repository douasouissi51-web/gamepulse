<?php
require_once '../config/database.php';
require_once '../Models/jeu.php';

$database = new Database();
$db = $database->getConnection();
$jeu = new Jeu($db);

$action = $_GET['action'] ?? 'list';

switch ($action) {

    case 'create':
        if ($_POST) {
            $jeu->nom = $_POST['nom'];
            $jeu->categorie = $_POST['categorie'];
            $jeu->plateforme = $_POST['plateforme'];
            $jeu->reduction = $_POST['reduction'];
            $jeu->lien_page_magazin = $_POST['lien_page_magazin'];
            $jeu->create();
            header("Location: ../public/index.php?success=Jeu+ajouté");
            exit;
        }
        include '../Views/create.php';
        break;

    case 'edit':
        $jeu->id_jeu = $_GET['id'];
        $jeu->readOne();
        if ($_POST) {
            $jeu->nom = $_POST['nom'];
            $jeu->categorie = $_POST['categorie'];
            $jeu->plateforme = $_POST['plateforme'];
            $jeu->reduction = $_POST['reduction'];
            $jeu->lien_page_magazin = $_POST['lien_page_magazin'];
            $jeu->update();
            header("Location: ../public/index.php?success=Jeu+modifié");
            exit;
        }
        include '../Views/edit.php';
        break;

    case 'delete':
        $jeu->id_jeu = $_GET['id'];
        $jeu->delete();
        header("Location: ../public/index.php?success=Jeu+supprimé");
        exit;

    case 'export_pdf':
        // Render a printable HTML view; user can save as PDF via browser
        $q = $_GET['q'] ?? null;
        $sort = $_GET['sort'] ?? null;
        if (method_exists($jeu, 'searchAndSort')) {
            $stmt = $jeu->searchAndSort($q, $sort);
        } else {
            $stmt = $jeu->read();
        }
        include '../Views/index_print.php';
        exit;

    default:
        $stmt = $jeu->read();
        if ((isset($_GET['source']) && $_GET['source']==='front')) {
            // Use frontoffice-specific view
            $q = $_GET['q'] ?? null;
            $sort = $_GET['sort'] ?? null;
            if (method_exists($jeu, 'searchAndSort')) {
                $stmt = $jeu->searchAndSort($q, $sort);
            }
            include '../Views/frontoffice/jeux_list.php';
        } else {
            include '../Views/backoffice/index.php';
        }
}
?>