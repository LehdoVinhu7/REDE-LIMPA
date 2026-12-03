<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Flash;
use App\Models\Avaliacao;
use App\Models\Categoria;
use App\Models\Noticia;
use App\Models\Resenha;
use App\Validators\NoticiaValidator;

/**
 * Notícias: consulta pública e CRUD administrativo.
 * Responsável: Samuel Jonas.
 */
class NoticiaController extends Controller
{
    private Noticia $noticias;
    private Categoria $categorias;
    private NoticiaValidator $validador;

    public function __construct()
    {
        $this->noticias   = new Noticia();
        $this->categorias = new Categoria();
        $this->validador  = new NoticiaValidator();
    }

    // ---------- área pública ----------

    /** Lista as notícias. Aceita ?q=texto (pesquisa) e ?categoria=slug. */
    public function index(): void
    {
        $this->listar($this->get('categoria') ?: null, $this->get('q') ?: null);
    }

    /** /noticias/categoria/{slug} */
    public function categoria(string $slug = ''): void
    {
        $this->listar($slug, null);
    }

    private function listar(?string $slug, ?string $busca): void
    {
        $categoriaAtual = $slug ? $this->categorias->buscarPorSlug($slug) : null;
        if ($slug && !$categoriaAtual) {
            $this->erro(404, 'Categoria não encontrada.');
        }

        $this->view('noticias/index', [
            'titulo'         => $categoriaAtual ? $categoriaAtual['nome_categoria'] : 'Notícias',
            'noticias'       => $this->noticias->listarPublicadas($slug, $busca),
            'categorias'     => $this->categorias->listarComContagem(true),
            'categoriaAtual' => $categoriaAtual,
            'busca'          => $busca ?? '',
        ]);
    }

    /** Página individual: texto completo, avaliações e resenhas aprovadas. */
    public function ver(string $id = ''): void
    {
        $id      = (int) $id;
        $noticia = $this->noticias->buscarPorId($id);

        // Rascunhos só podem ser vistos por administradores
        if (!$noticia || ($noticia['status'] !== 'Publicado' && !Auth::ehAdmin())) {
            $this->erro(404, 'Notícia não encontrada.');
        }

        $avaliacoes = new Avaliacao();

        $this->view('noticias/ver', [
            'titulo'      => $noticia['titulo'],
            'noticia'     => $noticia,
            'totais'      => $avaliacoes->totais($id),
            'votoUsuario' => Auth::logado() ? $avaliacoes->votoDoUsuario(Auth::id(), $id) : null,
            'resenhas'    => (new Resenha())->listarAprovadasPorNoticia($id),
            'erros'       => [],
        ]);
    }

    // ---------- área administrativa ----------

    public function admin(): void
    {
        $this->exigirAdmin();
        $this->view('noticias/admin', [
            'titulo'   => 'Notícias',
            'menu'     => 'noticias',
            'noticias' => $this->noticias->listarTodas(),
        ], 'admin');
    }

    public function criar(): void
    {
        $this->exigirAdmin();
        $dados = ['titulo' => '', 'corpo_texto' => '', 'id_categoria' => 0, 'status' => 'Rascunho'];
        $erros = [];

        if ($this->ehPost()) {
            $this->verificarCsrf();
            $dados = $this->lerFormulario();
            $erros = $this->validarCompleto($dados);

            if (!$erros) {
                $capa = $this->temImagem() ? $this->salvarCapa($_FILES['imagem_capa']) : null;
                $this->noticias->criar($dados + ['id_usuario' => Auth::id(), 'imagem_capa' => $capa]);
                Flash::adicionar('success', 'Notícia cadastrada.');
                $this->redirecionar('noticias/admin');
            }
        }

        $this->view('noticias/form', [
            'titulo' => 'Nova notícia', 'menu' => 'noticias', 'modo' => 'criar',
            'dados' => $dados, 'erros' => $erros, 'capaAtual' => null,
            'categorias' => $this->categorias->listar(true),
        ], 'admin');
    }

    public function editar(string $id = ''): void
    {
        $this->exigirAdmin();
        $id      = (int) $id;
        $noticia = $this->noticias->buscarPorId($id);
        if (!$noticia) {
            $this->erro(404, 'Notícia não encontrada.');
        }

        $dados = [
            'titulo'       => $noticia['titulo'],
            'corpo_texto'  => $noticia['corpo_texto'],
            'id_categoria' => (int) $noticia['id_categoria'],
            'status'       => $noticia['status'],
        ];
        $erros = [];

        if ($this->ehPost()) {
            $this->verificarCsrf();
            $dados = $this->lerFormulario();
            $erros = $this->validarCompleto($dados);

            if (!$erros) {
                $capa = $noticia['imagem_capa'];
                if ($this->post('remover_capa') === '1') {
                    $this->removerCapa($capa);
                    $capa = null;
                }
                if ($this->temImagem()) {
                    $this->removerCapa($capa);
                    $capa = $this->salvarCapa($_FILES['imagem_capa']);
                }
                $this->noticias->atualizar($id, $dados + ['imagem_capa' => $capa]);
                Flash::adicionar('success', 'Notícia atualizada.');
                $this->redirecionar('noticias/admin');
            }
        }

        // Categoria atual aparece na lista mesmo se estiver desativada
        $categorias = $this->categorias->listar(true);
        if (!in_array((int) $noticia['id_categoria'], array_column($categorias, 'id_categoria'), true)) {
            $categorias[] = $this->categorias->buscarPorId((int) $noticia['id_categoria']);
        }

        $this->view('noticias/form', [
            'titulo' => 'Editar notícia', 'menu' => 'noticias', 'modo' => 'editar', 'id' => $id,
            'dados' => $dados, 'erros' => $erros, 'capaAtual' => $noticia['imagem_capa'],
            'categorias' => $categorias,
        ], 'admin');
    }

    public function excluir(string $id = ''): void
    {
        $this->exigirAdmin();
        $this->exigirPost();
        $this->verificarCsrf();

        $noticia = $this->noticias->buscarPorId((int) $id);
        if (!$noticia) {
            Flash::adicionar('danger', 'Notícia não encontrada.');
        } else {
            $this->noticias->excluir((int) $id);
            $this->removerCapa($noticia['imagem_capa']);
            Flash::adicionar('success', 'Notícia excluída (avaliações e resenhas relacionadas também).');
        }
        $this->redirecionar('noticias/admin');
    }

    // ---------- métodos auxiliares ----------

    private function lerFormulario(): array
    {
        return [
            'titulo'       => $this->post('titulo'),
            'corpo_texto'  => $this->post('corpo_texto'),
            'id_categoria' => (int) $this->post('id_categoria'),
            'status'       => $this->post('status'),
        ];
    }

    /** Validação dos campos + existência da categoria + imagem enviada. */
    private function validarCompleto(array $dados): array
    {
        $erros = $this->validador->validar($dados);

        if (!isset($erros['id_categoria']) && !$this->categorias->buscarPorId($dados['id_categoria'])) {
            $erros['id_categoria'] = 'Categoria inexistente.';
        }
        if ($this->temImagem()) {
            $erroImagem = $this->validador->validarImagem($_FILES['imagem_capa']);
            if ($erroImagem) {
                $erros['imagem_capa'] = $erroImagem;
            }
        }
        return $erros;
    }

    private function temImagem(): bool
    {
        return isset($_FILES['imagem_capa']) && ($_FILES['imagem_capa']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    }

    /** Move a imagem para public/img/uploads com nome aleatório e devolve o caminho. */
    private function salvarCapa(array $arquivo): string
    {
        $tipo    = (new \finfo(FILEINFO_MIME_TYPE))->file($arquivo['tmp_name']);
        $nome    = bin2hex(random_bytes(8)) . '.' . NoticiaValidator::IMAGENS[$tipo];
        $destino = RAIZ . '/public/img/uploads/' . $nome;
        move_uploaded_file($arquivo['tmp_name'], $destino);
        return 'img/uploads/' . $nome;
    }

    private function removerCapa(?string $caminho): void
    {
        if ($caminho && str_starts_with($caminho, 'img/uploads/')) {
            $arquivo = RAIZ . '/public/' . $caminho;
            if (is_file($arquivo)) {
                unlink($arquivo);
            }
        }
    }
}
