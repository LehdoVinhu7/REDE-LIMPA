<?php

namespace App\Core;

use App\Controllers\ErroController;
use ReflectionMethod;

/**
 * Lê a URL no formato /controller/método/parâmetros e chama o Controller.
 * Exemplo: /noticias/ver/3 => NoticiaController::ver(3)
 */
class Router
{
    // Nome na URL => classe do Controller
    private const CONTROLLERS = [
        'home'       => 'HomeController',
        'pagina'     => 'PaginaController',
        'noticias'   => 'NoticiaController',
        'categorias' => 'CategoriaController',
        'usuario'    => 'UsuarioController',
        'avaliacao'  => 'AvaliacaoController',
        'resenha'    => 'ResenhaController',
        'admin'      => 'AdminController',
    ];

    public function executar(): void
    {
        $caminho = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
        $caminho = $this->removerCaminhoBase($caminho);

        $partes     = array_values(array_filter(explode('/', trim($caminho, '/')), fn($p) => $p !== ''));
        $nome       = strtolower($partes[0] ?? 'home');
        $metodo     = $partes[1] ?? 'index';
        $parametros = array_map('urldecode', array_slice($partes, 2));

        if (!isset(self::CONTROLLERS[$nome]) || str_starts_with($metodo, '__')) {
            $this->naoEncontrado();
        }

        $classe     = 'App\\Controllers\\' . self::CONTROLLERS[$nome];
        $controller = new $classe();

        // Só métodos públicos podem ser chamados pela URL
        if (!is_callable([$controller, $metodo])) {
            $this->naoEncontrado();
        }

        // O número de parâmetros da URL precisa bater com o método
        $reflexao = new ReflectionMethod($controller, $metodo);
        if (count($parametros) < $reflexao->getNumberOfRequiredParameters()
            || count($parametros) > $reflexao->getNumberOfParameters()) {
            $this->naoEncontrado();
        }

        $controller->$metodo(...$parametros);
    }

    /**
     * Remove da URL o caminho onde o projeto está instalado.
     * No XAMPP o site pode ser aberto por /pasta/public/... ou, graças ao
     * .htaccess da raiz, por /pasta/...
     */
    private function removerCaminhoBase(string $caminho): string
    {
        $base = base_url();                       // ex.: /redelimpa/public
        foreach ([$base, dirname($base)] as $prefixo) {
            if ($prefixo !== '' && $prefixo !== '/' && ($caminho === $prefixo || str_starts_with($caminho, $prefixo . '/'))) {
                return substr($caminho, strlen($prefixo));
            }
        }
        return $caminho;
    }

    private function naoEncontrado(): void
    {
        (new ErroController())->naoEncontrado();
        exit;
    }
}
