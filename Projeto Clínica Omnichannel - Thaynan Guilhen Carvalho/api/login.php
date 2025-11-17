<?php
header('Content-Type: application/json');
session_start();
$pdo = new PDO('mysql:host=localhost;dbname=omnichannel_db', 'root', '');
$data = json_decode(file_get_contents('php://input'), true);
$stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
$stmt->execute([$data['email']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if ($user && password_verify($data['password'], $user['password'])) {
    $_SESSION['user'] = $user;
    echo json_encode(['success' => true, 'user' => $user]);
} else {
    echo json_encode(['success' => false, 'message' => 'Credenciais inválidas.']);
}
?>