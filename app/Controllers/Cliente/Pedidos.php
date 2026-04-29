<?php

namespace App\Controllers\Cliente;

use App\Controllers\BaseController;
use App\Models\PedidoModel;

class Pedidos extends BaseController
{
    public function index()
    {
        $clienteId = (int) session()->get('cliente_id');
        return view('cliente/pedidos/listar', [
            'titulo'  => 'Meus pedidos',
            'pedidos' => (new PedidoModel())->porCliente($clienteId),
        ]);
    }
}
