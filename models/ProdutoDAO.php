<?php

require_once __DIR__ . '/../models/Produto.php';

/**
 * ProdutoDAO — camada de acesso a dados para produtos.
 */
class ProdutoDAO
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Retorna todos os produtos ordenados por nome.
     *
     * @return Produto[]
     * @throws RuntimeException
     */
    public function listarTodos(): array
    {
        try {
            $stmt = $this->pdo->query(
                "SELECT * FROM produtos ORDER BY nome"
            );
            $rows = $stmt->fetchAll();
            return array_map(fn($row) => new Produto($row), $rows);
        } catch (PDOException $e) {
            error_log('ProdutoDAO::listarTodos — ' . $e->getMessage());
            throw new RuntimeException("Erro ao listar produtos.");
        }
    }

    /**
     * Busca um produto pelo ID.
     *
     * @throws RuntimeException
     */
    public function buscarPorId(int $id): ?Produto
    {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM produtos WHERE id = ?"
            );
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            return $row ? new Produto($row) : null;
        } catch (PDOException $e) {
            error_log('ProdutoDAO::buscarPorId — ' . $e->getMessage());
            throw new RuntimeException("Erro ao buscar produto.");
        }
    }

    /**
     * Insere um novo produto.
     *
     * @throws RuntimeException
     */
    public function inserir(Produto $produto): void
    {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO produtos (nome, descricao, preco, estoque, imagem)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $produto->nome,
                $produto->descricao,
                $produto->preco,
                $produto->estoque,
                $produto->imagem,
            ]);
        } catch (PDOException $e) {
            error_log('ProdutoDAO::inserir — ' . $e->getMessage());
            throw new RuntimeException("Erro ao inserir produto.");
        }
    }

    /**
     * Remove um produto pelo ID.
     *
     * @throws RuntimeException
     */
    public function deletar(int $id): void
    {
        try {
            $stmt = $this->pdo->prepare(
                "DELETE FROM produtos WHERE id = ?"
            );
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log('ProdutoDAO::deletar — ' . $e->getMessage());
            throw new RuntimeException("Erro ao excluir produto.");
        }
    }
}
