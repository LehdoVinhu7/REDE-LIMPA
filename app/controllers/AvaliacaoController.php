<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Flash;
use App\Models\Avaliacao;
use App\Models\Noticia;
use App\Validators\AvaliacaoValidator;

/**
 * Avaliação de notícias (útil / não útil).
 * Responsável: Heverton Nunes.
 */
class AvaliacaoController extends Controller
{
    private Avaliacao $avaliacoes;

    public function __construct()
    {
        $this->avaliacoes = new Avaliacao();
    }

    /** Recebe o voto (POST). Exige login e permite um voto por notícia. */
    public function votar(): void
    {
        $this->exigirPost();
        $this->exigirLogin();
        $this->verificarCsrf();

        $idNoticia = (int) $this->post('id_noticia');
        $tipoVoto  = $this->post('tipo_voto');

        $erros   = (new AvaliacaoValidator())->validar($idNoticia, $tipoVoto);
        $noticia = $erros ? null : (new Noticia())->buscarPorId($idNoticia);

        if ($erros || !$noticia || $noticia['status'] !== 'Publicado') {
            Flash::adicionar('danger', 'Não foi possível registrar a avaliação.');
            $this->redirecionar('noticias');
        }

        // REMOTE_ADDR é o IP da conexão (não usa cabeçalhos que o usuário poderia forjar)
        $registrou = $this->avaliacoes->votar(Auth::id(), $idNoticia, $tipoVoto, $_SERVER['REMOTE_ADDR'] ?? null);

        if ($registrou) {
            Flash::adicionar('success', 'Obrigado pela sua avaliação!');
        } else {
            Flash::adicionar('warning', 'Você já avaliou esta notícia.');
        }
        $this->redirecionar('noticias/ver/' . $idNoticia . '#avaliacao');
    }

    public function admin(): void
    {
        $this->exigirAdmin();
        $this->view('avaliacoes/admin', [
            'titulo'     => 'Avaliações',
            'menu'       => 'avaliacoes',
            'resumo'     => $this->avaliacoes->resumoPorNoticia(),
            'avaliacoes' => $this->avaliacoes->listarTodas(),
        ], 'admin');
    }
}
