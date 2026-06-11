<?php
// views/produtos/form.php
// Variáveis esperadas:
//   $produto (Produto)
//   $erro    (string)
//   $titulo  (string)
//   $action  (string)
?>

<h2><?= htmlspecialchars($titulo) ?></h2>

<?php if (!empty($erro)): ?>
    <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
<?php endif; ?>

<form method="POST" action="<?= htmlspecialchars($action) ?>" enctype="multipart/form-data">

    <p>
        Nome:<br>
        <input type="text" name="nome"
               value="<?= htmlspecialchars($produto->nome) ?>" required>
    </p>

    <p>
        Descrição:<br>
        <textarea name="descricao"><?= htmlspecialchars($produto->descricao) ?></textarea>
    </p>

    <p>
        Preço:<br>
        <input type="number" step="0.01" name="preco"
               value="<?= $produto->preco > 0 ? $produto->preco : '' ?>">
    </p>

    <p>
        Estoque:<br>
        <input type="number" name="estoque"
               value="<?= $produto->estoque ?>">
    </p>

    <p>
        Imagem:<br>
        <?php if ($produto->imagem): ?>
            <img src="uploads/<?= htmlspecialchars($produto->imagem) ?>" width="80"><br>
        <?php endif; ?>
        <input type="file" name="imagem">
    </p>

    <button type="submit">Salvar</button>
    <a href="index.php?pagina=produtos">Cancelar</a>

</form>
