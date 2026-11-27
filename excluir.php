<?php
// excluir.php: DELETE (só lógica, não tem tela)
require_once __DIR__ . '/config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('DELETE FROM produtos WHERE id = ?');
    $stmt->execute([(int) $_POST['id']]);
}
header('Location: listar.php?ok=1');
exit;
