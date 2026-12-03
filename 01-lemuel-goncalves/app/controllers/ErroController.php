<?php

namespace App\Controllers;

use App\Core\Controller;

/** Página de erro 404 usada pelo Router. */
class ErroController extends Controller
{
    public function naoEncontrado(): void
    {
        $this->erro(404);
    }
}
