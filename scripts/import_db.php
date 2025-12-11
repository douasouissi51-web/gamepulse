<?php
require_once __DIR__ . '/../config/database.php';

$db = new Database();
$conn = $db->getConnection();

if (!$conn) {
    echo "Failed to connect to the database.\n";
    exit(1);
}

$sqlFile = __DIR__ . '/../setup.sql';
if (!file_exists($sqlFile)) {
    echo "setup.sql not found at: $sqlFile\n";
    exit(1);
}

$sql = file_get_contents($sqlFile);
// Split statements by semicolon and execute each one.
$stmts = array_filter(array_map('trim', explode(';', $sql)));

foreach ($stmts as $stmt) {
    if ($stmt === '') continue;
    try {
        $conn->exec($stmt);
        echo "Executed: " . (strlen($stmt) > 60 ? substr($stmt,0,60) . '...' : $stmt) . "\n";
    } catch (PDOException $e) {
        echo "Error executing statement: " . $e->getMessage() . "\n";
        echo "Statement: " . $stmt . "\n";
    }
}

echo "Import finished.\n";

?>
