<?php

namespace App\Core;

/** Mensagens de sucesso/erro exibidas uma única vez após o redirecionamento. */
class Flash
{
    public static function adicionar(string $tipo, string $mensagem): void
    {
        $_SESSION['flash'][] = ['tipo' => $tipo, 'msg' => $mensagem];
    }

    public static function obter(): array
    {
        $mensagens = $_SESSION['flash'] ?? [];
        unset($_SESSION['flash']);
        return $mensagens;
    }
}
