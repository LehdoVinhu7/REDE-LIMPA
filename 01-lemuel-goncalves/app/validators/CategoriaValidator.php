<?php

namespace App\Validators;

/** Validação do formulário de categorias - responsável: Lemuel Gonçalves. */
class CategoriaValidator
{
    public function validar(array $dados): array
    {
        $erros = [];

        $tamanho = mb_strlen($dados['nome_categoria']);
        if ($tamanho < 3 || $tamanho > 50) {
            $erros['nome_categoria'] = 'O nome deve ter entre 3 e 50 caracteres.';
        } elseif (slugify($dados['nome_categoria']) === '') {
            $erros['nome_categoria'] = 'O nome precisa ter letras ou números.';
        }

        if (mb_strlen($dados['descricao']) > 500) {
            $erros['descricao'] = 'A descrição pode ter no máximo 500 caracteres.';
        }

        return $erros;
    }
}
