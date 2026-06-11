<?php

require_once __DIR__ . '/../models/Contato.php';

/**
 * ContatoDAO — camada de acesso a dados para contatos.
 * Responsável exclusivamente pelas queries SQL.
 */
class ContatoDAO
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Retorna todos os contatos ordenados por nome.
     *
     * @return Contato[]
     * @throws RuntimeException
     */
    public function listarTodos(): array
    {
        try {
            $stmt = $this->pdo->query(
                "SELECT * FROM contatos ORDER BY nome"
            );
            $rows = $stmt->fetchAll();
            return array_map(fn($row) => new Contato($row), $rows);
        } catch (PDOException $e) {
            error_log('ContatoDAO::listarTodos — ' . $e->getMessage());
            throw new RuntimeException("Erro ao listar contatos.");
        }
    }

    /**
     * Busca um contato pelo ID.
     *
     * @throws RuntimeException
     */
    public function buscarPorId(int $id): ?Contato
    {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM contatos WHERE id = ?"
            );
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            return $row ? new Contato($row) : null;
        } catch (PDOException $e) {
            error_log('ContatoDAO::buscarPorId — ' . $e->getMessage());
            throw new RuntimeException("Erro ao buscar contato.");
        }
    }

    /**
     * Insere um novo contato.
     *
     * @throws RuntimeException
     */
    public function inserir(Contato $contato): void
    {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO contatos (nome, email, telefone)
                 VALUES (?, ?, ?)"
            );
            $stmt->execute([
                $contato->nome,
                $contato->email,
                $contato->telefone,
            ]);
        } catch (PDOException $e) {
            error_log('ContatoDAO::inserir — ' . $e->getMessage());
            throw new RuntimeException("Erro ao inserir contato.");
        }
    }

    /**
     * Atualiza um contato existente.
     *
     * @throws RuntimeException
     */
    public function atualizar(Contato $contato): void
    {
        try {
            $stmt = $this->pdo->prepare(
                "UPDATE contatos
                 SET nome = ?, email = ?, telefone = ?
                 WHERE id = ?"
            );
            $stmt->execute([
                $contato->nome,
                $contato->email,
                $contato->telefone,
                $contato->id,
            ]);
        } catch (PDOException $e) {
            error_log('ContatoDAO::atualizar — ' . $e->getMessage());
            throw new RuntimeException("Erro ao atualizar contato.");
        }
    }

    /**
     * Remove um contato pelo ID.
     *
     * @throws RuntimeException
     */
    public function deletar(int $id): void
    {
        try {
            $stmt = $this->pdo->prepare(
                "DELETE FROM contatos WHERE id = ?"
            );
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log('ContatoDAO::deletar — ' . $e->getMessage());
            throw new RuntimeException("Erro ao excluir contato.");
        }
    }
}
