<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Flash;
use App\Models\Categoria;
use App\Validators\CategoriaValidator;
use PDOException;

/**
 * CRUD de categorias (somente administrador).
 * Responsável: Lemuel Gonçalves.
 */
class CategoriaController extends Controller
{
    private Categoria $categorias;
    private CategoriaValidator $validador;

    public function __construct()
    {
        $this->categorias = new Categoria();
        $this->validador  = new CategoriaValidator();
    }

    public function index(): void
    {
        $this->exigirAdmin();
        $this->view('categorias/index', [
            'titulo'     => 'Categorias',
            'menu'       => 'categorias',
            'categorias' => $this->categorias->listarComContagem(),
        ], 'admin');
    }

    public function criar(): void
    {
        $this->exigirAdmin();
        $dados = ['nome_categoria' => '', 'descricao' => '', 'ativo' => 1];
        $erros = [];

        if ($this->ehPost()) {
            $this->verificarCsrf();
            $dados = $this->lerFormulario();
            $erros = $this->validar($dados, 0);

            if (!$erros) {
                $this->categorias->criar($dados['nome_categoria'], $dados['descricao'] ?: null, slugify($dados['nome_categoria']));
                Flash::adicionar('success', 'Categoria criada.');
                $this->redirecionar('categorias');
            }
        }

        $this->view('categorias/form', [
            'titulo' => 'Nova categoria', 'menu' => 'categorias',
            'modo' => 'criar', 'dados' => $dados, 'erros' => $erros,
        ], 'admin');
    }

    public function editar(string $id = ''): void
    {
        $this->exigirAdmin();
        $id        = (int) $id;
        $categoria = $this->categorias->buscarPorId($id);
        if (!$categoria) {
            $this->erro(404, 'Categoria não encontrada.');
        }

        $dados = [
            'nome_categoria' => $categoria['nome_categoria'],
            'descricao'      => $categoria['descricao'] ?? '',
            'ativo'          => (int) $categoria['ativo'],
        ];
        $erros = [];

        if ($this->ehPost()) {
            $this->verificarCsrf();
            $dados = $this->lerFormulario();
            $erros = $this->validar($dados, $id);

            if (!$erros) {
                $this->categorias->atualizar(
                    $id, $dados['nome_categoria'], $dados['descricao'] ?: null,
                    slugify($dados['nome_categoria']), $dados['ativo']
                );
                Flash::adicionar('success', 'Categoria atualizada.');
                $this->redirecionar('categorias');
            }
        }

        $this->view('categorias/form', [
            'titulo' => 'Editar categoria', 'menu' => 'categorias',
            'modo' => 'editar', 'id' => $id, 'dados' => $dados, 'erros' => $erros,
        ], 'admin');
    }

    public function excluir(string $id = ''): void
    {
        $this->exigirAdmin();
        $this->exigirPost();
        $this->verificarCsrf();

        try {
            $this->categorias->excluir((int) $id);
            Flash::adicionar('success', 'Categoria excluída.');
        } catch (PDOException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }
            Flash::adicionar('danger', 'Esta categoria possui notícias e não pode ser excluída. Desative-a, se necessário.');
        }
        $this->redirecionar('categorias');
    }

    private function lerFormulario(): array
    {
        return [
            'nome_categoria' => $this->post('nome_categoria'),
            'descricao'      => $this->post('descricao'),
            'ativo'          => $this->post('ativo') === '1' ? 1 : 0,
        ];
    }

    private function validar(array $dados, int $idAtual): array
    {
        $erros = $this->validador->validar($dados);
        if (!$erros && $this->categorias->nomeOuSlugExiste($dados['nome_categoria'], slugify($dados['nome_categoria']), $idAtual)) {
            $erros['nome_categoria'] = 'Já existe uma categoria com este nome.';
        }
        return $erros;
    }
}
