<?php

/**
 * Classe Database — padrão Singleton
 * Garante uma única conexão PDO por execução.
 */
class Database
{
    private static ?Database $instance = null;
    private PDO $pdo;

    // Configurações de conexão
    private string $host   = 'localhost';
    private string $dbname = 'agenda';
    private string $user   = 'root';
    private string $pass   = '';
    private string $charset = 'utf8mb4';

    /**
     * Construtor privado — impede instanciação direta.
     */
    private function __construct()
    {
        $dsn = "mysql:host={$this->host};dbname={$this->dbname};charset={$this->charset}";

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];

        try {
            $this->pdo = new PDO($dsn, $this->user, $this->pass, $options);
        } catch (PDOException $e) {
            // Em produção, nunca exiba detalhes do erro ao usuário
            error_log('Erro de conexão: ' . $e->getMessage());
            die("Erro ao conectar ao banco de dados. Verifique as configurações.");
        }
    }

    /**
     * Retorna a instância única da classe (Singleton).
     */
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    /**
     * Retorna o objeto PDO para uso nos models.
     */
    public function getPDO(): PDO
    {
        return $this->pdo;
    }

    // Impede clonagem e deserialização da instância
    private function __clone() {}
    public function __wakeup() {}
}
