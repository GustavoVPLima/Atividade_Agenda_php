<?php
// views/clientes/lista.php
// Variável esperada: $clientes (Cliente[])
?>

<h2>Clientes</h2>

<p><a href="index.php?pagina=clientes&acao=novo">+ Novo Cliente</a></p>

<?php if (empty($clientes)): ?>
    <p>Nenhum cliente encontrado.</p>
<?php else: ?>
    <table>
        <tr>
            <th>#</th>
            <th>Nome</th>
            <th>CPF</th>
            <th>E-mail</th>
            <th>Telefone</th>
            <th>Endereço</th>
            <th>Ações</th>
        </tr>
        <?php foreach ($clientes as $i => $c): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= htmlspecialchars($c->nome) ?></td>
            <td><?= htmlspecialchars($c->cpf) ?></td>
            <td><?= htmlspecialchars($c->email) ?></td>
            <td><?= htmlspecialchars($c->telefone_clientes) ?></td>
            <td><?= htmlspecialchars($c->endereco) ?></td>
            <td>
                <a href="index.php?pagina=clientes&acao=editar&id=<?= $c->id ?>">Editar</a>
                |
                <a href="index.php?pagina=clientes&acao=excluir&id=<?= $c->id ?>"
                   onclick="return confirm('Excluir <?= htmlspecialchars($c->nome) ?>?')">Excluir</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>
