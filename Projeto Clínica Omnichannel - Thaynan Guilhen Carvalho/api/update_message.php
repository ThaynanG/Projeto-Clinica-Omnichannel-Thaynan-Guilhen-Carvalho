<?php
header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);
$conn = new mysqli('localhost', 'root', '', 'omnichannel_db');
if ($conn->connect_error) {
    die(json_encode(['success' => false, 'message' => 'Erro de conexão']));
}
$id = $data['id'];
$status = $data['status'];
$response = isset($data['response']) ? $data['response'] : null;
$sql = "UPDATE messages SET status = '$status', sender = 'atendente'";
if ($response) {
    $sql .= ", response = '$response'";
}
$sql .= " WHERE id = $id";
if ($conn->query($sql) === TRUE) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro ao atualizar: ' . $conn->error]);
}
$conn->close();
?>