<?php
$host = 'localhost';
$db = 'omnichannel_db';
$user = 'root';  // Usuário padrão do XAMPP
$pass = '';      // Senha padrão (vazia)

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}
?>