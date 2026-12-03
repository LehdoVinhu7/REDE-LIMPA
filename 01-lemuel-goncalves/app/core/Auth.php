<?php

namespace App\Core;

/** Controle de sessão do usuário logado. */
class Auth
{
    public static function entrar(array $usuario): void
    {
        session_regenerate_id(true); // evita fixação de sessão
        $_SESSION['usuario'] = [
            'id'    => (int) $usuario['id_usuario'],
            'nome'  => $usuario['nome'],
            'email' => $usuario['email'],
            'nivel' => $usuario['nivel_acesso'],
        ];
    }

    public static function sair(): void
    {
        unset($_SESSION['usuario'], $_SESSION['csrf_token']);
        session_regenerate_id(true);
    }

    public static function usuario(): ?array
    {
        return $_SESSION['usuario'] ?? null;
    }

    public static function logado(): bool
    {
        return isset($_SESSION['usuario']);
    }

    public static function ehAdmin(): bool
    {
        return self::logado() && $_SESSION['usuario']['nivel'] === 'admin';
    }

    public static function id(): ?int
    {
        return $_SESSION['usuario']['id'] ?? null;
    }
}
