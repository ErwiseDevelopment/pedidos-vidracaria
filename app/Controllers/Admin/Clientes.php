<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ClienteModel;

class Clientes extends BaseController
{
    public function index()
    {
        return view('admin/clientes/listar', [
            'titulo'   => 'Clientes',
            'clientes' => (new ClienteModel())->orderBy('nome')->findAll(),
        ]);
    }
}
