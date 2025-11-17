<?php
header('Content-Type: application/json');
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['profile'] !== 'gerente') {
    echo json_encode([]);
    exit;
}
$pdo = new PDO('mysql:host=localhost;dbname=omnichannel_db', 'root', '');
$stmt = $pdo->query("SELECT channel, text, status, response FROM messages ORDER BY timestamp DESC");
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>