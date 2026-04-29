<?php

namespace App\Controllers\Cliente;

use App\Controllers\BaseController;
use App\Models\OrcamentoModel;
use App\Models\PedidoModel;
use App\Models\VisitaModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $clienteId = (int) session()->get('cliente_id');

        $orcModel    = new OrcamentoModel();
        $pedidoModel = new PedidoModel();
        $visitaModel = new VisitaModel();

        $orcamentos = $orcModel->where('cliente_id', $clienteId)->orderBy('id', 'DESC')->findAll();
        $pedidos    = $pedidoModel->where('cliente_id', $clienteId)->orderBy('id', 'DESC')->findAll();
        $visitas    = $visitaModel->where('cliente_id', $clienteId)->orderBy('id', 'DESC')->findAll();

        // Atividade recente — mescla os 3 tipos por created_at
        $atividade = [];
        foreach ($orcamentos as $o) $atividade[] = ['tipo' => 'orcamento', 'data' => $o['created_at'], 'item' => $o];
        foreach ($pedidos as $p)    $atividade[] = ['tipo' => 'pedido',    'data' => $p['created_at'], 'item' => $p];
        foreach ($visitas as $v)    $atividade[] = ['tipo' => 'visita',    'data' => $v['created_at'], 'item' => $v];
        usort($atividade, fn($a, $b) => strcmp($b['data'], $a['data']));
        $atividade = array_slice($atividade, 0, 8);

        // Estatísticas — itens "abertos"
        $orcAbertos = array_filter($orcamentos, fn($o) => in_array($o['status'], ['pendente', 'respondido'], true));
        $pedidosAndamento = array_filter($pedidos, fn($p) => in_array($p['status'], ['em_producao', 'aguardando_instalacao'], true));
        $visitasAbertas = array_filter($visitas, fn($v) => in_array($v['status'], ['pendente', 'confirmada'], true));

        return view('cliente/dashboard', [
            'titulo'           => 'Minha área',
            'orcAbertos'       => count($orcAbertos),
            'totalOrcamentos'  => count($orcamentos),
            'pedidosAndamento' => count($pedidosAndamento),
            'totalPedidos'     => count($pedidos),
            'visitasAbertas'   => count($visitasAbertas),
            'totalVisitas'     => count($visitas),
            'atividade'        => $atividade,
        ]);
    }
}
