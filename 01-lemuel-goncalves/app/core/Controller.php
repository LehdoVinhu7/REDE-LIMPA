<?php

namespace App\Core;

/**
 * Controller base: renderização de views, redirecionamentos e proteção de rotas.
 * Os Controllers do sistema herdam desta classe.
 */
abstract class Controller
{
    /** Monta layout + view. $layout: 'publico' ou 'admin'. */
    protected function view(string $view, array $dados = [], string $layout = 'publico'): void
    {
        extract($dados);
        require RAIZ . "/app/views/layouts/{$layout}_header.php";
        require RAIZ . "/app/views/{$view}.php";
        require RAIZ . "/app/views/layouts/{$layout}_footer.php";
    }

    protected function redirecionar(string $caminho): void
    {
        header('Location: ' . url($caminho));
        exit;
    }

    protected function ehPost(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST';
    }

    /** Lê um campo do POST como texto (ignora arrays enviados por engano). */
    protected function post(string $campo): string
    {
        $valor = $_POST[$campo] ?? '';
        return is_string($valor) ? trim($valor) : '';
    }

    protected function get(string $campo): string
    {
        $valor = $_GET[$campo] ?? '';
        return is_string($valor) ? trim($valor) : '';
    }

    /** Ações que alteram dados só aceitam POST. */
    protected function exigirPost(): void
    {
        if (!$this->ehPost()) {
            $this->erro(405, 'Esta ação só pode ser feita por formulário.');
        }
    }

    protected function exigirLogin(): void
    {
        if (!Auth::logado()) {
            Flash::adicionar('warning', 'Entre na sua conta para continuar.');
            $this->redirecionar('usuario/login');
        }
    }

    protected function exigirAdmin(): void
    {
        $this->exigirLogin();
        if (!Auth::ehAdmin()) {
            $this->erro(403, 'Você não tem permissão para acessar esta área.');
        }
    }

    protected function verificarCsrf(): void
    {
        if (!Csrf::validar()) {
            $this->erro(403, 'Requisição inválida ou expirada. Volte e tente novamente.');
        }
    }

    protected function erro(int $codigo, string $mensagem = ''): void
    {
        http_response_code($codigo);
        $titulos = [403 => 'Acesso negado', 404 => 'Página não encontrada', 405 => 'Ação não permitida'];
        $this->view('erros/erro', [
            'titulo'   => $titulos[$codigo] ?? 'Erro',
            'codigo'   => $codigo,
            'mensagem' => $mensagem ?: 'O endereço acessado não existe.',
        ]);
        exit;
    }
}
