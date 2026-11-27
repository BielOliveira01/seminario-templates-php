<?php
// editar.php: UPDATE
require_once __DIR__ . '/config/conexao.php';

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare('UPDATE produtos SET nome = ?, preco = ?, estoque = ? WHERE id = ?');
    $stmt->execute([
        trim($_POST['nome']),
        str_replace(',', '.', $_POST['preco']),
        (int) $_POST['estoque'],
        $id,
    ]);
    header('Location: listar.php?ok=1');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM produtos WHERE id = ?');
$stmt->execute([$id]);
$produto = $stmt->fetch();
$titulo = 'Editar produto';
?>
<?php include __DIR__ . '/templates/header.php'; ?>
<?php include __DIR__ . '/templates/menu.php'; ?>

<main class="conteudo">
  <h1>Editar produto</h1>
  <?php if (!$produto): ?>
    <p class="aviso">Produto não encontrado. Abra esta página pelo botão “Editar” da lista.</p>
  <?php else: ?>
    <form method="post" class="form">
      <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
      <label>Nome <input name="nome" required value="<?= htmlspecialchars($produto['nome']) ?>"></label>
      <label>Preço <input name="preco" required value="<?= number_format($produto['preco'], 2, ',', '') ?>"></label>
      <label>Estoque <input name="estoque" type="number" min="0" required value="<?= (int) $produto['estoque'] ?>"></label>
      <button type="submit">Salvar alterações</button>
    </form>
  <?php endif; ?>
</main>

<?php include __DIR__ . '/templates/footer.php'; ?>
