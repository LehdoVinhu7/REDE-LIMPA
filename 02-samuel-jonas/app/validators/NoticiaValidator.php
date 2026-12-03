<?php

namespace App\Validators;

/** Validação do formulário de notícias - responsável: Samuel Jonas. */
class NoticiaValidator
{
    public const STATUS = ['Rascunho', 'Publicado'];

    // Tipos de imagem aceitos na capa => extensão do arquivo salvo
    public const IMAGENS = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public function validar(array $dados): array
    {
        $erros = [];

        $tamanhoTitulo = mb_strlen($dados['titulo']);
        if ($tamanhoTitulo < 5 || $tamanhoTitulo > 200) {
            $erros['titulo'] = 'O título deve ter entre 5 e 200 caracteres.';
        }

        if (mb_strlen($dados['corpo_texto']) < 30) {
            $erros['corpo_texto'] = 'O texto deve ter pelo menos 30 caracteres.';
        }

        if ((int) $dados['id_categoria'] <= 0) {
            $erros['id_categoria'] = 'Selecione uma categoria.';
        }

        if (!in_array($dados['status'], self::STATUS, true)) {
            $erros['status'] = 'Status inválido.';
        }

        return $erros;
    }

    /** Valida o arquivo da capa. Retorna a mensagem de erro ou null se estiver ok. */
    public function validarImagem(array $arquivo): ?string
    {
        if (!is_int($arquivo['error']) || !is_string($arquivo['tmp_name'])) {
            return 'Envio de imagem inválido.';
        }
        // O próprio PHP recusa arquivos maiores que upload_max_filesize (padrão: 2 MB)
        if ($arquivo['error'] === UPLOAD_ERR_INI_SIZE || $arquivo['error'] === UPLOAD_ERR_FORM_SIZE) {
            return 'A imagem deve ter no máximo 2 MB.';
        }
        if ($arquivo['error'] !== UPLOAD_ERR_OK) {
            return 'Não foi possível enviar a imagem.';
        }
        if ($arquivo['size'] > 2 * 1024 * 1024) {
            return 'A imagem deve ter no máximo 2 MB.';
        }
        $tipo = (new \finfo(FILEINFO_MIME_TYPE))->file($arquivo['tmp_name']);
        if (!isset(self::IMAGENS[$tipo])) {
            return 'Formato inválido. Use JPG, PNG ou WEBP.';
        }
        return null;
    }
}
