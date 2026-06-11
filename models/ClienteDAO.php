<?php

require_once __DIR__ . '/../models/Cliente.php';

/**
 * ClienteDAO — camada de acesso a dados para clientes.
 */
class ClienteDAO
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Retorna todos os clientes ordenados por nome.
     *
     * @return Cliente[]
     * @throws RuntimeException
     */
    public function listarTodos(): array
    {
        try {
            $stmt = $this->pdo->query(
                "SELECT * FROM clientes ORDER BY nome"
            );
            $rows = $stmt->fetchAll();
            return array_map(fn($row) => new Cliente($row), $rows);
        } catch (PDOException $e) {
            error_log('ClienteDAO::listarTodos — ' . $e->getMessage());
            throw new RuntimeException("Erro ao listar clientes.");
        }
    }

    /**
     * Busca um cliente pelo ID.
     *
     * @throws RuntimeException
     */
    public function buscarPorId(int $id): ?Cliente
    {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT * FROM clientes WHERE id = ?"
            );
            $stmt->execute([$id]);
            $row = $stmt->fetch();
            return $row ? new Cliente($row) : null;
        } catch (PDOException $e) {
            error_log('ClienteDAO::buscarPorId — ' . $e->getMessage());
            throw new RuntimeException("Erro ao buscar cliente.");
        }
    }

    /**
     * Verifica se já existe um CPF cadastrado (excluindo um ID específico).
     *
     * @throws RuntimeException
     */
    public function cpfExiste(string $cpf, int $ignorarId = 0): bool
    {
        try {
            $stmt = $this->pdo->prepare(
                "SELECT COUNT(*) FROM clientes WHERE cpf = ? AND id != ?"
            );
            $stmt->execute([$cpf, $ignorarId]);
            return (int)$stmt->fetchColumn() > 0;
        } catch (PDOException $e) {
            error_log('ClienteDAO::cpfExiste — ' . $e->getMessage());
            throw new RuntimeException("Erro ao verificar CPF.");
        }
    }

    /**
     * Insere um novo cliente.
     *
     * @throws RuntimeException
     */
    public function inserir(Cliente $cliente): void
    {
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO clientes (nome, cpf, email, telefone_clientes, endereco)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt->execute([
                $cliente->nome,
                $cliente->cpf,
                $cliente->email,
                $cliente->telefone_clientes,
                $cliente->endereco,
            ]);
        } catch (PDOException $e) {
            error_log('ClienteDAO::inserir — ' . $e->getMessage());
            throw new RuntimeException("Erro ao inserir cliente.");
        }
    }

    /**
     * Atualiza um cliente existente.
     *
     * @throws RuntimeException
     */
    public function atualizar(Cliente $cliente): void
    {
        try {
            $stmt = $this->pdo->prepare(
                "UPDATE clientes
                 SET nome = ?, cpf = ?, email = ?, telefone_clientes = ?, endereco = ?
                 WHERE id = ?"
            );
            $stmt->execute([
                $cliente->nome,
                $cliente->cpf,
                $cliente->email,
                $cliente->telefone_clientes,
                $cliente->endereco,
                $cliente->id,
            ]);
        } catch (PDOException $e) {
            error_log('ClienteDAO::atualizar — ' . $e->getMessage());
            throw new RuntimeException("Erro ao atualizar cliente.");
        }
    }

    /**
     * Remove um cliente pelo ID.
     *
     * @throws RuntimeException
     */
    public function deletar(int $id): void
    {
        try {
            $stmt = $this->pdo->prepare(
                "DELETE FROM clientes WHERE id = ?"
            );
            $stmt->execute([$id]);
        } catch (PDOException $e) {
            error_log('ClienteDAO::deletar — ' . $e->getMessage());
            throw new RuntimeException("Erro ao excluir cliente.");
        }
    }
}
