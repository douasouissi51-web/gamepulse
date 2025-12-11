<?php
// Redirect root to backoffice by default, but support a frontoffice landing via source=front
if (!isset($_GET['action'])) {
	if (isset($_GET['source']) && $_GET['source'] === 'front') {
		header('Location: /frontoffice/index.html');
	} else {
		header('Location: /backoffice/index.html');
	}
	exit;
}
require_once '../Controlleur/jeucontroller.php';
?>
