<?php
require_once '../Controlleur/articlecontroller.php';

$controller = new ArticleController();

$action = isset($_GET['action']) ? $_GET['action'] : 'article_index';

switch ($action) {
    case 'article_index':
        $controller->index();
        break;
    case 'article_create':
        $controller->create();
        break;
    case 'article_edit':
        $controller->edit();
        break;
    case 'article_delete':
        $controller->delete();
        break;
    default:
        $controller->index();
        break;
}
?>
