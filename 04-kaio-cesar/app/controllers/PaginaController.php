<?php

namespace App\Controllers;

use App\Core\Controller;

/** Páginas informativas e de contato (conteúdo estático). */
class PaginaController extends Controller
{
    public function cidadania(): void
    {
        $this->view('paginas/cidadania', ['titulo' => 'Cidadania digital']);
    }

    public function crimes(): void
    {
        $this->view('paginas/crimes', ['titulo' => 'Crimes cibernéticos']);
    }

    public function denuncia(): void
    {
        $this->view('paginas/denuncia', [
            'titulo' => 'Canais oficiais de denúncia',
            'canais' => require RAIZ . '/config/canais.php',
        ]);
    }

    public function contato(): void
    {
        $this->view('paginas/contato', ['titulo' => 'Contato']);
    }
}
