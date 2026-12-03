<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Noticia;
use App\Models\Categoria;

/** Página inicial do REDELIMPA.COM. */
class HomeController extends Controller
{
    public function index(): void
    {
        $this->view('home/index', [
            'titulo'     => 'Cidadania digital e segurança na internet',
            'recentes'   => (new Noticia())->listarPublicadas(null, null, 6),
            'categorias' => (new Categoria())->listarComContagem(true),
            'canais'     => array_slice(require RAIZ . '/config/canais.php', 0, 3),
        ]);
    }
}
