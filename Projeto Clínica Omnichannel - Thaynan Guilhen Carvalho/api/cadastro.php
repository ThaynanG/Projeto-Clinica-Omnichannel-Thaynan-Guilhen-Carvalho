<?php
include '../config.php';  // Caminho relativo ao config.php

header('Content-Type: application/json');
$data = json_decode(file_get_contents('php://input'), true);

$email = $data['email'];
$password = password_hash($data['password'], PASSWORD_DEFAULT);  // Hash seguro
$profile = $data['profile'];

// Verifica se email já existe
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'E-mail já cadastrado!']);
    exit;
}

// Insere novo usuário
$stmt = $pdo->prepare("INSERT INTO users (email, password, profile) VALUES (?, ?, ?)");
if ($stmt->execute([$email, $password, $profile])) {
    echo json_encode(['success' => true, 'message' => 'Cadastro realizado com sucesso!']);
} else {
    echo json_encode(['success' => false, 'message' => 'Erro no cadastro.']);
}
?>