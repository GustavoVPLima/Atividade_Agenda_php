<?php
// views/clientes/form.php
// Variáveis esperadas:
//   $cliente (Cliente) — preenchido para edição, vazio para criação
//   $erro    (string)
//   $titulo  (string)
//   $action  (string)
?>

<h2><?= htmlspecialchars($titulo) ?></h2>

<?php if (!empty($erro)): ?>
    <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars($action) ?>">

    <p>
        Nome:<br>
        <input type="text" name="nome"
               value="<?= htmlspecialchars($cliente->nome) ?>" required>
    </p>

    <p>
        CPF:<br>
        <input type="text" name="cpf" placeholder="000.000.000-00"
               value="<?= htmlspecialchars($cliente->cpf) ?>" required>
    </p>

    <p>
        E-mail:<br>
        <input type="email" name="email"
               value="<?= htmlspecialchars($cliente->email) ?>" required>
    </p>

    <p>
        Telefone:<br>
        <input type="text" name="telefone_clientes"
               value="<?= htmlspecialchars($cliente->telefone_clientes) ?>">
    </p>

    <p>
        Endereço:<br>
        <input type="text" name="endereco"
               value="<?= htmlspecialchars($cliente->endereco) ?>">
    </p>

    <button type="submit">Salvar</button>
    <a href="index.php?pagina=clientes">Cancelar</a>

</form>
