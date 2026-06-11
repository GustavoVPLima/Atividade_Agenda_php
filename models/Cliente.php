<?php

/**
 * Classe Cliente — representa um cliente do sistema.
 */
class Cliente
{
    public int    $id                = 0;
    public string $nome              = '';
    public string $cpf               = '';
    public string $email             = '';
    public string $telefone_clientes = '';
    public string $endereco          = '';

    public function __construct(array $dados = [])
    {
        if ($dados) {
            $this->id                = (int)   ($dados['id']                ?? 0);
            $this->nome              = (string)($dados['nome']              ?? '');
            $this->cpf               = (string)($dados['cpf']               ?? '');
            $this->email             = (string)($dados['email']             ?? '');
            $this->telefone_clientes = (string)($dados['telefone_clientes'] ?? '');
            $this->endereco          = (string)($dados['endereco']          ?? '');
        }
    }
}
