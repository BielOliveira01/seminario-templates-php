<?php
// cadastrar.php: CREATE
require_once __DIR__ . '/config/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('INSERT INTO produtos (nome, preco, estoque) VALUES (?, ?, ?)');
    $stmt->execute([
        trim($_POST['nome']),
        str_replace(',', '.', $_POST['preco']),
        (int) $_POST['estoque'],
    ]);
    header('Location: listar.php?ok=1');
    exit;
}
$titulo = 'Novo produto';
?>
<?php include __DIR__ . '/templates/header.php'; ?>
<?php include __DIR__ . '/templates/menu.php'; ?>

<main class="conteudo">
  <h1>Novo produto</h1>
  <form method="post" class="form">
    <label>Nome <input name="nome" required></label>
    <label>Preço <input name="preco" required placeholder="89,90"></label>
    <label>Estoque <input name="estoque" type="number" min="0" value="0" required></label>
    <button type="submit">Salvar</button>
  </form>
</main>

<?php include __DIR__ . '/templates/footer.php'; ?>
