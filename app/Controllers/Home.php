<?php

namespace App\Controllers;

use App\Models\CategoriaModel;
use App\Models\ProdutoModel;

class Home extends BaseController
{
    public function index()
    {
        return view('site/home', [
            'titulo'     => 'Início',
            'destaques'  => (new ProdutoModel())->destaques(8),
            'categorias' => (new CategoriaModel())->ativas(),
        ]);
    }

    public function contato()
    {
        return view('site/contato', ['titulo' => 'Contato']);
    }

    public function privacidade()
    {
        return view('site/privacidade', ['titulo' => 'Política de Privacidade']);
    }
}
