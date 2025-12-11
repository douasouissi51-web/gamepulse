<?php
// Simple JSON API for jeu ratings
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

require_once __DIR__ . '/../../config/database.php';
$db = (new Database())->getConnection();

$method = $_SERVER['REQUEST_METHOD'];

function jsonOut($data, $code = 200) { http_response_code($code); echo json_encode($data); }
function badReq($msg) { jsonOut(['error' => $msg], 400); }

if ($method === 'GET') {
    // GET /api/rating.php?id_jeu=123 -> returns avg and votes
    $id_jeu = isset($_GET['id_jeu']) ? (int)$_GET['id_jeu'] : 0;
    if ($id_jeu <= 0) return badReq('id_jeu required');
    $stmt = $db->prepare('SELECT ROUND(AVG(stars),2) AS avg_stars, COUNT(*) AS votes FROM jeu_ratings WHERE id_jeu = ?');
    $stmt->execute([$id_jeu]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    jsonOut(['id_jeu' => $id_jeu, 'avg_stars' => (float)($row['avg_stars'] ?? 0), 'votes' => (int)($row['votes'] ?? 0)]);
    exit;
}

if ($method === 'POST') {
    // POST JSON { id_jeu: number, stars: 1-5 }
    $payload = json_decode(file_get_contents('php://input'), true);
    if (!is_array($payload)) return badReq('Invalid JSON');
    $id_jeu = isset($payload['id_jeu']) ? (int)$payload['id_jeu'] : 0;
    $stars = isset($payload['stars']) ? (int)$payload['stars'] : 0;
    if ($id_jeu <= 0) return badReq('id_jeu required');
    if ($stars < 1 || $stars > 5) return badReq('stars must be 1..5');
    $stmt = $db->prepare('INSERT INTO jeu_ratings (id_jeu, stars) VALUES (?, ?)');
    $stmt->execute([$id_jeu, $stars]);
    // return new avg
    $avg = $db->prepare('SELECT ROUND(AVG(stars),2) AS avg_stars, COUNT(*) AS votes FROM jeu_ratings WHERE id_jeu = ?');
    $avg->execute([$id_jeu]);
    $row = $avg->fetch(PDO::FETCH_ASSOC);
    jsonOut(['id_jeu' => $id_jeu, 'avg_stars' => (float)($row['avg_stars'] ?? 0), 'votes' => (int)($row['votes'] ?? 0)]);
    exit;
}

jsonOut(['error' => 'Method not allowed'], 405);
