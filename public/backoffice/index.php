<?php
// Convenience route: redirect to the static backoffice template if present,
// otherwise fall back to the PHP dashboard.
$htmlPath = __DIR__ . DIRECTORY_SEPARATOR . 'index.html';
if (file_exists($htmlPath)) {
	header('Location: /backoffice/index.html');
} else {
	header('Location: /backoffice.php');
}
exit;
