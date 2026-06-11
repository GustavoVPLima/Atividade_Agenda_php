<?php
// views/contatos/lista.php
// Variável esperada: $contatos (Contato[])
?>

<h2>Contatos</h2>

<p><a href="index.php?pagina=contatos&acao=novo">+ Novo Contato</a></p>

<?php if (empty($contatos)): ?>
    <p>Nenhum contato encontrado.</p>
<?php else: ?>
    <table>
        <tr>
            <th>#</th>
            <th>Nome</th>
            <th>E-mail</th>
            <th>Telefone</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($contatos as $i => $c): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($c->nome) ?></td>
            <td><?= htmlspecialchars($c->email) ?></td>
            <td><?= htmlspecialchars($c->telefone) ?></td>
            <td>
                <a href="index.php?pagina=contatos&acao=editar&id=<?= $c->id ?>">Editar</a>
                |
                <a href="index.php?pagina=contatos&acao=excluir&id=<?= $c->id ?>"
                   onclick="return confirm('Excluir <?= htmlspecialchars($c->nome) ?>?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
