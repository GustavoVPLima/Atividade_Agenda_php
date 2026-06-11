<?php
// views/produtos/lista.php
// Variável esperada: $produtos (Produto[])
?>

<h2>Produtos</h2>

<p><a href="index.php?pagina=produtos&acao=novo">+ Novo Produto</a></p>

<?php if (empty($produtos)): ?>
    <p>Nenhum produto encontrado.</p>
<?php else: ?>
    <table>
        <tr>
            <th>#</th>
            <th>Imagem</th>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Preço</th>
            <th>Estoque</th>
        </tr>
        <?php foreach ($produtos as $i => $p): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td>
                <?php if ($p->imagem): ?>
                    <img src="uploads/<?= htmlspecialchars($p->imagem) ?>" width="80" alt="">
                <?php else: ?>
                    Sem imagem
                <?php endif; ?>
            </td>
            <td><?= htmlspecialchars($p->nome) ?></td>
            <td><?= htmlspecialchars($p->descricao) ?></td>
            <td>R$ <?= number_format($p->preco, 2, ',', '.') ?></td>
            <td><?= $p->estoque ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
