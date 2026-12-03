<?php
// Ponto de entrada único do REDELIMPA.COM.
// Toda requisição passa por aqui e é encaminhada ao Controller correto.

// Servidor embutido do PHP: entrega arquivos estáticos (css, js, img) normalmente.
if (PHP_SAPI === 'cli-server') {
    $arquivo = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($arquivo)) {
        return false;
    }
}

define('RAIZ', dirname(__DIR__));

session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

// Autoload: o namespace espelha as pastas (App\Models\Noticia => app/models/Noticia.php)
spl_autoload_register(function (string $classe) {
    $partes  = explode('\\', $classe);
    $nome    = array_pop($partes);
    $pasta   = strtolower(implode('/', $partes));
    $arquivo = RAIZ . '/' . $pasta . '/' . $nome . '.php';
    if (is_file($arquivo)) {
        require $arquivo;
    }
});

require RAIZ . '/app/core/helpers.php';

(new App\Core\Router())->executar();
