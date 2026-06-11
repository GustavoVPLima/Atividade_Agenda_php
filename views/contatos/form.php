<?php
// views/contatos/form.php
// Variáveis esperadas:
//   $contato (Contato) — preenchido para edição, vazio para criação
//   $erro    (string)  — mensagem de erro, se houver
//   $titulo  (string)  — "Cadastrar Contato" | "Editar Contato"
//   $action  (string)  — URL do formulário
?>

<h2><?= htmlspecialchars($titulo) ?></h2>

<?php if (!empty($erro)): ?>
    <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars($action) ?>">

    <p>
        Nome:<br>
        <input type="text" name="nome"
               value="<?= htmlspecialchars($contato->nome) ?>" required>
    </p>

    <p>
        E-mail:<br>
        <input type="email" name="email"
               value="<?= htmlspecialchars($contato->email) ?>" required>
    </p>

    <p>
        Telefone:<br>
        <input type="text" name="telefone"
               value="<?= htmlspecialchars($contato->telefone) ?>" required>
    </p>

    <button type="submit">Salvar</button>
    <a href="index.php">Cancelar</a>

</form>
