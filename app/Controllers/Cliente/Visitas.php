<?php

namespace App\Controllers\Cliente;

use App\Controllers\BaseController;
use App\Models\VisitaModel;

class Visitas extends BaseController
{
    public function index()
    {
        $clienteId = (int) session()->get('cliente_id');
        return view('cliente/visitas/listar', [
            'titulo'  => 'Minhas visitas técnicas',
            'visitas' => (new VisitaModel())->where('cliente_id', $clienteId)->orderBy('id', 'DESC')->findAll(),
        ]);
    }
}
