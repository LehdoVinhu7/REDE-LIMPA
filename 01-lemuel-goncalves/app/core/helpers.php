<?php
// Funções auxiliares usadas principalmente nas Views.

/** Escapa texto para HTML (proteção contra XSS). */
function e($valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Caminho base do projeto (vazio no servidor embutido, /pasta/public no XAMPP). */
function base_url(): string
{
    static $base = null;
    if ($base === null) {
        $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
        $base   = (substr($script, -9) === 'index.php') ? rtrim(dirname($script), '/') : '';
        if ($base === '.') {
            $base = '';
        }
    }
    return $base;
}

function url(string $caminho = ''): string
{
    return base_url() . '/' . ltrim($caminho, '/');
}

function asset(string $arquivo): string
{
    return url($arquivo);
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(App\Core\Csrf::token()) . '">';
}

function data_br(?string $data): string
{
    return $data ? date('d/m/Y H:i', strtotime($data)) : '';
}

/** Primeiros caracteres de um texto, para os cards. */
function resumo(string $texto, int $limite = 150): string
{
    $texto = trim(preg_replace('/\s+/', ' ', $texto));
    return mb_strimwidth($texto, 0, $limite, '…', 'UTF-8');
}

/** Transforma "Golpes e Fraudes" em "golpes-e-fraudes". */
function slugify(string $texto): string
{
    $mapa = [
        'á' => 'a', 'à' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a',
        'é' => 'e', 'è' => 'e', 'ê' => 'e', 'ë' => 'e',
        'í' => 'i', 'ì' => 'i', 'î' => 'i', 'ï' => 'i',
        'ó' => 'o', 'ò' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
        'ú' => 'u', 'ù' => 'u', 'û' => 'u', 'ü' => 'u',
        'ç' => 'c', 'ñ' => 'n',
    ];
    $texto = strtr(mb_strtolower($texto, 'UTF-8'), $mapa);
    return trim(preg_replace('/[^a-z0-9]+/', '-', $texto), '-');
}

/** Cor do badge Bootstrap para o status de resenhas e notícias. */
function classe_status(string $status): string
{
    return match ($status) {
        'Aprovado', 'Publicado' => 'success',
        'Rejeitado'             => 'danger',
        default                 => 'warning',   // Pendente, Rascunho
    };
}
