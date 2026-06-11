<?php
/**
 * index.php — Roteador principal da aplicação
 *
 * Decide qual ação executar com base nos parâmetros GET:
 *   ?pagina=contatos|clientes|produtos   (padrão: contatos)
 *   &acao=lista|novo|editar|excluir      (padrão: lista)
 *   &id=<int>                            (obrigatório para editar/excluir)
 */

declare(strict_types=1);

// ── Bootstrap ────────────────────────────────────────────────────────────────

require_once __DIR__ . '/config/database.php';

// Obtém a única conexão PDO via Singleton
$pdo = Database::getInstance()->getPDO();

// ── Parâmetros de roteamento ──────────────────────────────────────────────────

$pagina = $_GET['pagina'] ?? 'contatos';
$acao   = $_GET['acao']   ?? 'lista';
$id     = (int)($_GET['id'] ?? 0);

// ── Roteamento ────────────────────────────────────────────────────────────────

switch ($pagina) {

    // ════════════════════════════════════════════════════════════════════════
    // CONTATOS
    // ════════════════════════════════════════════════════════════════════════

    case 'contatos':

        require_once __DIR__ . '/models/ContatoDAO.php';
        $dao = new ContatoDAO($pdo);

        switch ($acao) {

            // ── Listagem ──────────────────────────────────────────────────
            case 'lista':
            default:
                try {
                    $contatos = $dao->listarTodos();
                } catch (RuntimeException $e) {
                    $contatos = [];
                    $erro = $e->getMessage();
                }
                include __DIR__ . '/views/cabecalho.php';
                include __DIR__ . '/views/contatos/lista.php';
                break;

            // ── Formulário: novo ──────────────────────────────────────────
            case 'novo':
                require_once __DIR__ . '/models/Contato.php';
                $contato = new Contato();
                $erro    = '';
                $titulo  = 'Cadastrar Contato';
                $action  = 'index.php?pagina=contatos&acao=salvar';

                include __DIR__ . '/views/cabecalho.php';
                include __DIR__ . '/views/contatos/form.php';
                break;

            // ── Processar POST: inserir ───────────────────────────────────
            case 'salvar':
                require_once __DIR__ . '/models/Contato.php';
                $contato           = new Contato();
                $contato->nome     = trim($_POST['nome']     ?? '');
                $contato->email    = trim($_POST['email']    ?? '');
                $contato->telefone = trim($_POST['telefone'] ?? '');
                $erro              = '';

                if (!$contato->nome || !$contato->email || !$contato->telefone) {
                    $erro   = 'Preencha todos os campos.';
                    $titulo = 'Cadastrar Contato';
                    $action = 'index.php?pagina=contatos&acao=salvar';
                    include __DIR__ . '/views/cabecalho.php';
                    include __DIR__ . '/views/contatos/form.php';
                    break;
                }

                try {
                    $dao->inserir($contato);
                } catch (RuntimeException $e) {
                    $erro   = $e->getMessage();
                    $titulo = 'Cadastrar Contato';
                    $action = 'index.php?pagina=contatos&acao=salvar';
                    include __DIR__ . '/views/cabecalho.php';
                    include __DIR__ . '/views/contatos/form.php';
                    break;
                }
                header('Location: index.php');
                exit;

            // ── Formulário: editar ────────────────────────────────────────
            case 'editar':
                try {
                    $contato = $dao->buscarPorId($id);
                } catch (RuntimeException $e) {
                    die(htmlspecialchars($e->getMessage()));
                }
                if (!$contato) {
                    die("Contato não encontrado.");
                }
                $erro   = '';
                $titulo = 'Editar Contato';
                $action = "index.php?pagina=contatos&acao=atualizar&id={$id}";

                include __DIR__ . '/views/cabecalho.php';
                include __DIR__ . '/views/contatos/form.php';
                break;

            // ── Processar POST: atualizar ─────────────────────────────────
            case 'atualizar':
                try {
                    $contato = $dao->buscarPorId($id);
                } catch (RuntimeException $e) {
                    die(htmlspecialchars($e->getMessage()));
                }
                if (!$contato) {
                    die("Contato não encontrado.");
                }

                $contato->nome     = trim($_POST['nome']     ?? '');
                $contato->email    = trim($_POST['email']    ?? '');
                $contato->telefone = trim($_POST['telefone'] ?? '');

                if (!$contato->nome || !$contato->email) {
                    $erro   = 'Nome e e-mail são obrigatórios.';
                    $titulo = 'Editar Contato';
                    $action = "index.php?pagina=contatos&acao=atualizar&id={$id}";
                    include __DIR__ . '/views/cabecalho.php';
                    include __DIR__ . '/views/contatos/form.php';
                    break;
                }

                try {
                    $dao->atualizar($contato);
                } catch (RuntimeException $e) {
                    $erro   = $e->getMessage();
                    $titulo = 'Editar Contato';
                    $action = "index.php?pagina=contatos&acao=atualizar&id={$id}";
                    include __DIR__ . '/views/cabecalho.php';
                    include __DIR__ . '/views/contatos/form.php';
                    break;
                }
                header('Location: index.php');
                exit;

            // ── Excluir ───────────────────────────────────────────────────
            case 'excluir':
                try {
                    $dao->deletar($id);
                } catch (RuntimeException $e) {
                    die(htmlspecialchars($e->getMessage()));
                }
                header('Location: index.php');
                exit;
        }
        break;

    // ════════════════════════════════════════════════════════════════════════
    // CLIENTES
    // ════════════════════════════════════════════════════════════════════════

    case 'clientes':

        require_once __DIR__ . '/models/ClienteDAO.php';
        $dao = new ClienteDAO($pdo);

        switch ($acao) {

            case 'lista':
            default:
                try {
                    $clientes = $dao->listarTodos();
                } catch (RuntimeException $e) {
                    $clientes = [];
                    $erro = $e->getMessage();
                }
                include __DIR__ . '/views/cabecalho.php';
                include __DIR__ . '/views/clientes/lista.php';
                break;

            case 'novo':
                require_once __DIR__ . '/models/Cliente.php';
                $cliente = new Cliente();
                $erro    = '';
                $titulo  = 'Cadastrar Cliente';
                $action  = 'index.php?pagina=clientes&acao=salvar';

                include __DIR__ . '/views/cabecalho.php';
                include __DIR__ . '/views/clientes/form.php';
                break;

            case 'salvar':
                require_once __DIR__ . '/models/Cliente.php';
                $cliente                    = new Cliente();
                $cliente->nome              = trim($_POST['nome']              ?? '');
                $cliente->cpf               = trim($_POST['cpf']               ?? '');
                $cliente->email             = trim($_POST['email']             ?? '');
                $cliente->telefone_clientes = trim($_POST['telefone_clientes'] ?? '');
                $cliente->endereco          = trim($_POST['endereco']          ?? '');
                $erro                       = '';

                if (strlen($cliente->cpf) !== 14) {
                    $erro = 'CPF inválido. Use o formato 000.000.000-00.';
                } elseif (!$cliente->nome || !$cliente->email) {
                    $erro = 'Nome e e-mail são obrigatórios.';
                } else {
                    try {
                        if ($dao->cpfExiste($cliente->cpf)) {
                            $erro = 'Este CPF já está cadastrado.';
                        }
                    } catch (RuntimeException $e) {
                        $erro = $e->getMessage();
                    }
                }

                if ($erro) {
                    $titulo = 'Cadastrar Cliente';
                    $action = 'index.php?pagina=clientes&acao=salvar';
                    include __DIR__ . '/views/cabecalho.php';
                    include __DIR__ . '/views/clientes/form.php';
                    break;
                }

                try {
                    $dao->inserir($cliente);
                } catch (RuntimeException $e) {
                    $erro   = $e->getMessage();
                    $titulo = 'Cadastrar Cliente';
                    $action = 'index.php?pagina=clientes&acao=salvar';
                    include __DIR__ . '/views/cabecalho.php';
                    include __DIR__ . '/views/clientes/form.php';
                    break;
                }
                header('Location: index.php?pagina=clientes');
                exit;

            case 'editar':
                try {
                    $cliente = $dao->buscarPorId($id);
                } catch (RuntimeException $e) {
                    die(htmlspecialchars($e->getMessage()));
                }
                if (!$cliente) {
                    die("Cliente não encontrado.");
                }
                $erro   = '';
                $titulo = 'Editar Cliente';
                $action = "index.php?pagina=clientes&acao=atualizar&id={$id}";

                include __DIR__ . '/views/cabecalho.php';
                include __DIR__ . '/views/clientes/form.php';
                break;

            case 'atualizar':
                try {
                    $cliente = $dao->buscarPorId($id);
                } catch (RuntimeException $e) {
                    die(htmlspecialchars($e->getMessage()));
                }
                if (!$cliente) {
                    die("Cliente não encontrado.");
                }

                $cliente->nome              = trim($_POST['nome']              ?? '');
                $cliente->cpf               = trim($_POST['cpf']               ?? '');
                $cliente->email             = trim($_POST['email']             ?? '');
                $cliente->telefone_clientes = trim($_POST['telefone_clientes'] ?? '');
                $cliente->endereco          = trim($_POST['endereco']          ?? '');
                $erro                       = '';

                if (strlen($cliente->cpf) !== 14) {
                    $erro = 'CPF inválido. Use o formato 000.000.000-00.';
                } elseif (!$cliente->nome || !$cliente->email) {
                    $erro = 'Nome e e-mail são obrigatórios.';
                } else {
                    try {
                        if ($dao->cpfExiste($cliente->cpf, $id)) {
                            $erro = 'Este CPF já está cadastrado em outro cliente.';
                        }
                    } catch (RuntimeException $e) {
                        $erro = $e->getMessage();
                    }
                }

                if ($erro) {
                    $titulo = 'Editar Cliente';
                    $action = "index.php?pagina=clientes&acao=atualizar&id={$id}";
                    include __DIR__ . '/views/cabecalho.php';
                    include __DIR__ . '/views/clientes/form.php';
                    break;
                }

                try {
                    $dao->atualizar($cliente);
                } catch (RuntimeException $e) {
                    $erro   = $e->getMessage();
                    $titulo = 'Editar Cliente';
                    $action = "index.php?pagina=clientes&acao=atualizar&id={$id}";
                    include __DIR__ . '/views/cabecalho.php';
                    include __DIR__ . '/views/clientes/form.php';
                    break;
                }
                header('Location: index.php?pagina=clientes');
                exit;

            case 'excluir':
                try {
                    $dao->deletar($id);
                } catch (RuntimeException $e) {
                    die(htmlspecialchars($e->getMessage()));
                }
                header('Location: index.php?pagina=clientes');
                exit;
        }
        break;

    // ════════════════════════════════════════════════════════════════════════
    // PRODUTOS
    // ════════════════════════════════════════════════════════════════════════

    case 'produtos':

        require_once __DIR__ . '/models/ProdutoDAO.php';
        $dao = new ProdutoDAO($pdo);

        switch ($acao) {

            case 'lista':
            default:
                try {
                    $produtos = $dao->listarTodos();
                } catch (RuntimeException $e) {
                    $produtos = [];
                    $erro = $e->getMessage();
                }
                include __DIR__ . '/views/cabecalho.php';
                include __DIR__ . '/views/produtos/lista.php';
                break;

            case 'novo':
                require_once __DIR__ . '/models/Produto.php';
                $produto = new Produto();
                $erro    = '';
                $titulo  = 'Cadastrar Produto';
                $action  = 'index.php?pagina=produtos&acao=salvar';

                include __DIR__ . '/views/cabecalho.php';
                include __DIR__ . '/views/produtos/form.php';
                break;

            case 'salvar':
                require_once __DIR__ . '/models/Produto.php';
                $produto            = new Produto();
                $produto->nome      = trim($_POST['nome']      ?? '');
                $produto->descricao = trim($_POST['descricao'] ?? '');
                $produto->preco     = (float)($_POST['preco']  ?? 0);
                $produto->estoque   = (int)($_POST['estoque']  ?? 0);
                $erro               = '';

                if ($produto->preco <= 0) {
                    $erro = 'Preço deve ser um valor positivo.';
                } elseif ($produto->estoque < 0) {
                    $erro = 'Estoque não pode ser negativo.';
                }

                // Upload de imagem
                if (!$erro && !empty($_FILES['imagem']['name'])) {
                    $ext        = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
                    $permitidos = ['jpg', 'jpeg', 'png', 'webp'];

                    if (!in_array($ext, $permitidos)) {
                        $erro = 'Tipo de imagem não permitido. Use JPG, PNG ou WEBP.';
                    } else {
                        $nomeArquivo     = uniqid('prod_') . '.' . $ext;
                        $produto->imagem = $nomeArquivo;
                        move_uploaded_file(
                            $_FILES['imagem']['tmp_name'],
                            __DIR__ . '/uploads/' . $nomeArquivo
                        );
                    }
                }

                if ($erro) {
                    $titulo = 'Cadastrar Produto';
                    $action = 'index.php?pagina=produtos&acao=salvar';
                    include __DIR__ . '/views/cabecalho.php';
                    include __DIR__ . '/views/produtos/form.php';
                    break;
                }

                try {
                    $dao->inserir($produto);
                } catch (RuntimeException $e) {
                    $erro   = $e->getMessage();
                    $titulo = 'Cadastrar Produto';
                    $action = 'index.php?pagina=produtos&acao=salvar';
                    include __DIR__ . '/views/cabecalho.php';
                    include __DIR__ . '/views/produtos/form.php';
                    break;
                }
                header('Location: index.php?pagina=produtos');
                exit;

            case 'excluir':
                try {
                    $dao->deletar($id);
                } catch (RuntimeException $e) {
                    die(htmlspecialchars($e->getMessage()));
                }
                header('Location: index.php?pagina=produtos');
                exit;
        }
        break;

    // ════════════════════════════════════════════════════════════════════════
    // Página não encontrada
    // ════════════════════════════════════════════════════════════════════════

    default:
        header('Location: index.php');
        exit;
}
?>
</body>
</html>
