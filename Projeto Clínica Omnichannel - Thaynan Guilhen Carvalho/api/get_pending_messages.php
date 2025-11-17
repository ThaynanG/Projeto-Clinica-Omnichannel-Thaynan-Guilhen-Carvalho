<?php
header('Content-Type: application/json');
$conn = new mysqli('localhost', 'root', '', 'omnichannel_db'); 
if ($conn->connect_error) {
    die(json_encode(['error' => 'Erro de conexão: ' . $conn->connect_error]));
}
$result = $conn->query("SELECT id, channel, text FROM messages WHERE status = 'Pendente'");
$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}
echo json_encode($messages);
$conn->close();
?>