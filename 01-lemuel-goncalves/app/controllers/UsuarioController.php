<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Flash;
use App\Models\Usuario;
use App\Validators\UsuarioValidator;
use PDOException;

/**
 * Cadastro, login/logout e gerenciamento de usuários.
 * Responsável: Lemuel Gonçalves.
 */
class UsuarioController extends Controller
{
    private Usuario $usuarios;
    private UsuarioValidator $validador;

    public function __construct()
    {
        $this->usuarios  = new Usuario();
        $this->validador = new UsuarioValidator();
    }

    /** GET: mostra o formulário. POST: cria a conta. */
    public function cadastro(): void
    {
        if (Auth::logado()) {
            $this->redirecionar('');
        }

        $dados = ['nome' => '', 'email' => ''];
        $erros = [];

        if ($this->ehPost()) {
            $this->verificarCsrf();
            $dados = [
                'nome'            => $this->post('nome'),
                'email'           => mb_strtolower($this->post('email')),
                'senha'           => $this->post('senha'),
                'confirmar_senha' => $this->post('confirmar_senha'),
            ];
            $erros = $this->validador->validarCadastro($dados);

            if (!$erros && $this->usuarios->emailExiste($dados['email'])) {
                $erros['email'] = 'Este e-mail já está cadastrado.';
            }

            if (!$erros) {
                $this->usuarios->criar($dados['nome'], $dados['email'], $dados['senha']);
                Flash::adicionar('success', 'Conta criada! Agora é só entrar.');
                $this->redirecionar('usuario/login');
            }
        }

        $this->view('usuarios/cadastro', [
            'titulo' => 'Criar conta',
            'dados'  => $dados,
            'erros'  => $erros,
        ]);
    }

    public function login(): void
    {
        if (Auth::logado()) {
            $this->redirecionar('');
        }

        $email = '';
        $erros = [];

        if ($this->ehPost()) {
            $this->verificarCsrf();
            $email = mb_strtolower($this->post('email'));
            $senha = $this->post('senha');
            $erros = $this->validador->validarLogin(['email' => $email, 'senha' => $senha]);

            if (!$erros) {
                $usuario = $this->usuarios->autenticar($email, $senha);
                if ($usuario) {
                    Auth::entrar($usuario);
                    Flash::adicionar('success', 'Bem-vindo(a), ' . $usuario['nome'] . '!');
                    $this->redirecionar($usuario['nivel_acesso'] === 'admin' ? 'admin' : '');
                }
                // Mensagem genérica: não revela se o e-mail existe
                $erros['login'] = 'E-mail ou senha incorretos.';
            }
        }

        $this->view('usuarios/login', [
            'titulo' => 'Entrar',
            'email'  => $email,
            'erros'  => $erros,
        ]);
    }

    public function logout(): void
    {
        $this->exigirPost();
        $this->verificarCsrf();
        Auth::sair();
        Flash::adicionar('info', 'Você saiu da sua conta.');
        $this->redirecionar('');
    }

    // ---------- área administrativa ----------

    public function admin(): void
    {
        $this->exigirAdmin();
        $this->view('usuarios/admin', [
            'titulo'    => 'Usuários',
            'menu'      => 'usuarios',
            'usuarios'  => $this->usuarios->listar(),
        ], 'admin');
    }

    /** Altera o nível de acesso (usuario/admin). O admin não altera o próprio nível. */
    public function nivel(string $id = ''): void
    {
        $this->exigirAdmin();
        $this->exigirPost();
        $this->verificarCsrf();

        $id    = (int) $id;
        $nivel = $this->post('nivel_acesso');

        if (!in_array($nivel, ['usuario', 'admin'], true) || !$this->usuarios->buscarPorId($id)) {
            Flash::adicionar('danger', 'Dados inválidos.');
        } elseif ($id === Auth::id()) {
            Flash::adicionar('warning', 'Você não pode alterar o seu próprio nível de acesso.');
        } else {
            $this->usuarios->atualizarNivel($id, $nivel);
            Flash::adicionar('success', 'Nível de acesso atualizado.');
        }
        $this->redirecionar('usuario/admin');
    }

    public function excluir(string $id = ''): void
    {
        $this->exigirAdmin();
        $this->exigirPost();
        $this->verificarCsrf();

        $id = (int) $id;

        if ($id === Auth::id()) {
            Flash::adicionar('warning', 'Você não pode excluir a sua própria conta.');
        } elseif (!$this->usuarios->buscarPorId($id)) {
            Flash::adicionar('danger', 'Usuário não encontrado.');
        } else {
            try {
                $this->usuarios->excluir($id);
                Flash::adicionar('success', 'Usuário excluído.');
            } catch (PDOException $e) {
                if ($e->getCode() !== '23000') {
                    throw $e;
                }
                Flash::adicionar('danger', 'Este usuário é autor de notícias e não pode ser excluído.');
            }
        }
        $this->redirecionar('usuario/admin');
    }
}
