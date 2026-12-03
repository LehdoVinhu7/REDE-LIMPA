<?php

namespace App\Validators;

/** Validação do formulário de resenhas - responsável: Kaio César. */
class ResenhaValidator
{
    public const STATUS = ['Pendente', 'Aprovado', 'Rejeitado'];

    public function validar(string $texto): array
    {
        $erros   = [];
        $tamanho = mb_strlen($texto);

        if ($tamanho < 10) {
            $erros['texto_resenha'] = 'A resenha deve ter pelo menos 10 caracteres.';
        } elseif ($tamanho > 1000) {
            $erros['texto_resenha'] = 'A resenha pode ter no máximo 1000 caracteres.';
        }

        return $erros;
    }
}
