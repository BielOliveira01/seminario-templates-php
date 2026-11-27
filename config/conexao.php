<?php
// config/conexao.php: único lugar do sistema com os dados do banco
$dsn   = 'mysql:host=localhost;dbname=loja;charset=utf8mb4';
$user  = 'root';
$senha = '';

try {
    $pdo = new PDO($dsn, $user, $senha);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Erro na conexão: ' . $e->getMessage());
}
