<?php

namespace App\Validators;

/** Validação dos formulários de usuário - responsável: Lemuel Gonçalves. */
class UsuarioValidator
{
    /** Retorna um array de erros (vazio = dados válidos), indexado pelo nome do campo. */
    public function validarCadastro(array $dados): array
    {
        $erros = [];

        $tamanhoNome = mb_strlen($dados['nome']);
        if ($tamanhoNome < 3 || $tamanhoNome > 100) {
            $erros['nome'] = 'Informe seu nome (3 a 100 caracteres).';
        }

        if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($dados['email']) > 150) {
            $erros['email'] = 'Informe um e-mail válido.';
        }

        if (mb_strlen($dados['senha']) < 8) {
            $erros['senha'] = 'A senha deve ter pelo menos 8 caracteres.';
        } elseif ($dados['senha'] !== $dados['confirmar_senha']) {
            $erros['confirmar_senha'] = 'As senhas não conferem.';
        }

        return $erros;
    }

    public function validarLogin(array $dados): array
    {
        $erros = [];
        if (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            $erros['email'] = 'Informe um e-mail válido.';
        }
        if ($dados['senha'] === '') {
            $erros['senha'] = 'Informe a senha.';
        }
        return $erros;
    }
}
