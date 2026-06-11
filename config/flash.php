<?php

/**
 * Sistema de Flash Messages
 * Armazena mensagens temporárias na sessão para exibir após redirecionamentos.
 */
class Flash
{
    /**
     * Define uma flash message.
     *
     * @param string $tipo  'success' | 'error' | 'info'
     * @param string $mensagem  Texto a exibir
     */
    public static function set(string $tipo, string $mensagem): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['flash'] = ['tipo' => $tipo, 'mensagem' => $mensagem];
    }

    /**
     * Retorna e remove a flash message da sessão.
     *
     * @return array|null  ['tipo' => ..., 'mensagem' => ...] ou null
     */
    public static function get(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }

    /**
     * Verifica se existe uma flash message pendente.
     */
    public static function has(): bool
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        return isset($_SESSION['flash']);
    }
}
