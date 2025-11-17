<?php
$host = 'localhost';
$dbname = 'omnichannel_db';  // Atualizado para o nome fornecido
$user = 'root';
$pass = '';  // Senha padrão do XAMPP
$dsn = "mysql:host=$host;dbname=$dbname;charset=utf8";
$pdo = new PDO($dsn, $user, $pass);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>