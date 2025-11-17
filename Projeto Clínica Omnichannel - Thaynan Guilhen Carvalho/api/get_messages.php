<?php
header('Content-Type: application/json');
session_start(); 
if (!isset($_SESSION['user_id'])) {
    die(json_encode(['error' => 'Usuário não logado']));
}
$user_id = $_SESSION['user_id']; 

$conn = new mysqli('localhost', 'root', '', 'omnichannel_db');
if ($conn->connect_error) {
    die(json_encode(['error' => 'Erro de conexão: ' . $conn->connect_error]));
}

$result = $conn->query("SELECT id, channel, text, status, response, timestamp, sender FROM messages WHERE user_id = $user_id ORDER BY timestamp ASC");
$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
echo json_encode($messages);
$conn->close();
?>