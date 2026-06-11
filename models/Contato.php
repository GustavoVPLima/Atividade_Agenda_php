<?php

/**
 * Classe Contato — representa um contato da agenda.
 * Camada de Modelo (entidade de dados).
 */
class Contato
{
    public int    $id       = 0;
    public string $nome     = '';
    public string $email    = '';
    public string $telefone = '';

    public function __construct(array $dados = [])
    {
        if ($dados) {
            $this->id       = (int)   ($dados['id']       ?? 0);
            $this->nome     = (string)($dados['nome']     ?? '');
            $this->email    = (string)($dados['email']    ?? '');
            $this->telefone = (string)($dados['telefone'] ?? '');
        }
    }
}
