<?php
header('Content-Type: application/json');
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['profile'] !== 'gerente') {
    echo json_encode(['total' => 0, 'responded' => 0]);
    exit;
}
$pdo = new PDO('mysql:host=localhost;dbname=omnichannel_db', 'root', '');
$total = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();
$responded = $pdo->query("SELECT COUNT(*) FROM messages WHERE status = 'respondido'")->fetchColumn();
echo json_encode(['total' => $total, 'responded' => $responded]);
?>