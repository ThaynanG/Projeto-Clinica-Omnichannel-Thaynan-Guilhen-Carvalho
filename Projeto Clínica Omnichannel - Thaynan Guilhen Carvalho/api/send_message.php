<?php
header('Content-Type: application/json');
session_start();
if (!isset($_SESSION['user']) || $_SESSION['user']['profile'] !== 'paciente') {
    echo json_encode(['success' => false, 'message' => 'Acesso negado.']);
    exit;
}
$pdo = new PDO('mysql:host=localhost;dbname=omnichannel_db', 'root', '');
$data = json_decode(file_get_contents('php://input'), true);
$stmt = $pdo->prepare("INSERT INTO messages (user_id, channel, text) VALUES (?, ?, ?)");
if ($stmt->execute([$_SESSION['user']['id'], $data['channel'], $data['text']])) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao enviar mensagem.']);
}
?>