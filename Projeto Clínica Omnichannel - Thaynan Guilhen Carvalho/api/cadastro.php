<?php
header('Content-Type: application/json');
$pdo = new PDO('mysql:host=localhost;dbname=omnichannel_db', 'root', '');
$data = json_decode(file_get_contents('php://input'), true);
$hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
$stmt = $pdo->prepare("INSERT INTO users (email, password, profile) VALUES (?, ?, ?)");
if ($stmt->execute([$data['email'], $hashedPassword, $data['profile']])) {
    echo json_encode(['success' => true, 'message' => 'Cadastro realizado com sucesso!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro no cadastro.']);
}
?>