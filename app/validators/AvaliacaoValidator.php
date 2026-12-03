<?php

namespace App\Validators;

/** Validação do voto - responsável: Heverton Nunes. */
class AvaliacaoValidator
{
    public const VOTOS = ['util', 'nao_util'];

    public function validar(int $idNoticia, string $tipoVoto): array
    {
        $erros = [];
        if ($idNoticia <= 0) {
            $erros['id_noticia'] = 'Notícia inválida.';
        }
        if (!in_array($tipoVoto, self::VOTOS, true)) {
            $erros['tipo_voto'] = 'Tipo de voto inválido.';
        }
        return $erros;
    }
}
