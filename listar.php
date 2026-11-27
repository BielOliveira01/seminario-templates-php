<?php
// listar.php: LÓGICA (busca os dados) + includes do visual
require_once __DIR__ . '/config/conexao.php';
$produtos = $pdo->query('SELECT * FROM produtos ORDER BY id DESC')->fetchAll();
$titulo = 'Produtos';
?>
<?php include __DIR__ . '/templates/header.php'; ?>
<?php include __DIR__ . '/templates/menu.php'; ?>

<main class="conteudo">
  <h1>Produtos</h1>

  <?php if (isset($_GET['ok'])): ?>
    <p class="aviso">Operação realizada com sucesso.</p>
  <?php endif; ?>

  <table>
    <tr><th>Nome</th><th>Preço</th><th>Estoque</th><th>Ações</th></tr>
    <?php foreach ($produtos as $p): ?>
      <tr>
        <td><?= htmlspecialchars($p['nome']) ?></td>
        <td>R$ <?= number_format($p['preco'], 2, ',', '.') ?></td>
        <td><?= (int) $p['estoque'] ?></td>
        <td class="acoes">
          <a href="editar.php?id=<?= (int) $p['id'] ?>">Editar</a>
          <form action="excluir.php" method="post" onsubmit="return confirm('Excluir este produto?');">
            <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
            <button type="submit" class="perigo">Excluir</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</main>

<?php include __DIR__ . '/templates/footer.php'; ?>
