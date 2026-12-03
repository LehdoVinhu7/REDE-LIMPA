<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Avaliacao;
use App\Models\Categoria;
use App\Models\Noticia;
use App\Models\Resenha;
use App\Models\Usuario;

/**
 * Painel administrativo (indicadores).
 * Responsável: Heverton Nunes.
 */
class AdminController extends Controller
{
    public function index(): void
    {
        $this->exigirAdmin();

        $noticias = new Noticia();
        $resenhas = new Resenha();

        $this->view('admin/index', [
            'titulo'     => 'Painel',
            'menu'       => 'painel',
            'indicadores' => [
                'noticias'   => $noticias->contar(),
                'rascunhos'  => $noticias->contar('Rascunho'),
                'categorias' => (new Categoria())->contar(),
                'usuarios'   => (new Usuario())->contar(),
                'avaliacoes' => (new Avaliacao())->contar(),
                'pendentes'  => $resenhas->contar('Pendente'),
            ],
            'pendentes' => array_slice($resenhas->listarParaModeracao('Pendente'), 0, 5),
        ], 'admin');
    }
}
