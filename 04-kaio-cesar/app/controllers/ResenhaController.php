<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Flash;
use App\Models\Noticia;
use App\Models\Resenha;
use App\Validators\ResenhaValidator;

/**
 * Resenhas dos usuários e moderação pelo administrador.
 * Responsável: Kaio César.
 */
class ResenhaController extends Controller
{
    private Resenha $resenhas;

    public function __construct()
    {
        $this->resenhas = new Resenha();
    }

    /** Envio de resenha (POST). Fica 'Pendente' até o administrador aprovar. */
    public function enviar(): void
    {
        $this->exigirPost();
        $this->exigirLogin();
        $this->verificarCsrf();

        $idNoticia = (int) $this->post('id_noticia');
        $texto     = $this->post('texto_resenha');
        $noticia   = (new Noticia())->buscarPorId($idNoticia);

        if (!$noticia || $noticia['status'] !== 'Publicado') {
            Flash::adicionar('danger', 'Notícia não encontrada.');
            $this->redirecionar('noticias');
        }

        $erros = (new ResenhaValidator())->validar($texto);
        if ($erros) {
            Flash::adicionar('danger', $erros['texto_resenha']);
        } else {
            $this->resenhas->criar(Auth::id(), $idNoticia, $texto);
            Flash::adicionar('success', 'Resenha enviada! Ela aparecerá após a aprovação da moderação.');
        }
        $this->redirecionar('noticias/ver/' . $idNoticia . '#resenhas');
    }

    /** O usuário acompanha o status das próprias resenhas. */
    public function minhas(): void
    {
        $this->exigirLogin();
        $this->view('resenhas/minhas', [
            'titulo'   => 'Minhas resenhas',
            'resenhas' => $this->resenhas->listarPorUsuario(Auth::id()),
        ]);
    }

    // ---------- moderação (administrador) ----------

    public function moderar(): void
    {
        $this->exigirAdmin();

        $filtro = $this->get('status');
        if (!in_array($filtro, ResenhaValidator::STATUS, true)) {
            $filtro = '';
        }

        $this->view('resenhas/moderar', [
            'titulo'   => 'Moderação de resenhas',
            'menu'     => 'resenhas',
            'filtro'   => $filtro,
            'resenhas' => $this->resenhas->listarParaModeracao($filtro ?: null),
        ], 'admin');
    }

    public function aprovar(string $id = ''): void
    {
        $this->mudarStatus((int) $id, 'Aprovado', 'Resenha aprovada.');
    }

    public function rejeitar(string $id = ''): void
    {
        $this->mudarStatus((int) $id, 'Rejeitado', 'Resenha rejeitada.');
    }

    public function excluir(string $id = ''): void
    {
        $this->exigirAdmin();
        $this->exigirPost();
        $this->verificarCsrf();

        $this->resenhas->excluir((int) $id);
        Flash::adicionar('success', 'Resenha excluída.');
        $this->redirecionar('resenha/moderar');
    }

    private function mudarStatus(int $id, string $status, string $mensagem): void
    {
        $this->exigirAdmin();
        $this->exigirPost();
        $this->verificarCsrf();

        if ($this->resenhas->buscarPorId($id)) {
            $this->resenhas->alterarStatus($id, $status);
            Flash::adicionar('success', $mensagem);
        } else {
            Flash::adicionar('danger', 'Resenha não encontrada.');
        }
        $this->redirecionar('resenha/moderar');
    }
}
