<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ClienteModel;
use App\Models\ContaModel;
use App\Models\OrcamentoModel;
use App\Models\PedidoModel;
use App\Models\ProdutoModel;
use App\Models\VisitaModel;

class Dashboard extends BaseController
{
    public function index()
    {
        if (is_vidraceiro()) {
            return $this->roteiro();
        }

        $orcModel    = new OrcamentoModel();
        $pedidoModel = new PedidoModel();

        $hoje      = date('Y-m-d');
        $amanha    = date('Y-m-d', strtotime('+1 day'));
        $em14Dias  = date('Y-m-d', strtotime('+14 days'));

        // Orçamentos hoje (criados nas últimas 24h baseado em created_at)
        $totalOrcHoje = $orcModel
            ->where('created_at >=', $hoje . ' 00:00:00')
            ->where('created_at <=', $hoje . ' 23:59:59')
            ->countAllResults();

        // IDs dos orçamentos que JÁ têm pedido gerado
        $orcamentosComPedido = array_column(
            $pedidoModel->select('orcamento_id')->where('orcamento_id IS NOT NULL', null, false)->findAll(),
            'orcamento_id'
        );

        // Aprovados aguardando geração de pedido
        $aprovadosBuilder = $orcModel
            ->where('status', 'aprovado')
            ->orderBy('id', 'DESC');
        if (!empty($orcamentosComPedido)) {
            $aprovadosBuilder->whereNotIn('id', $orcamentosComPedido);
        }
        $aprovadosSemPedido = $aprovadosBuilder->findAll();

        // Próximas instalações (próximos 14 dias, com data prevista preenchida)
        $proximasInstalacoes = $pedidoModel
            ->where('instalacao_prevista >=', $hoje)
            ->where('instalacao_prevista <=', $em14Dias)
            ->where('status !=', 'cancelado')
            ->orderBy('instalacao_prevista', 'ASC')
            ->findAll();

        // Agrupa por data
        $instalacoesPorDia = [];
        foreach ($proximasInstalacoes as $p) {
            $instalacoesPorDia[$p['instalacao_prevista']][] = $p;
        }

        // Pedidos em produção
        $emProducao = $pedidoModel->where('status', 'em_producao')->countAllResults();

        // Financeiro do mês
        $contaModel = new ContaModel();
        $totaisMes = $contaModel->totaisPorTipo(date('Y-m'));
        $contasVencidas = $contaModel->vencidasNaoPagas();

        return view('admin/dashboard', [
            'titulo'              => 'Dashboard',
            'totalOrc'            => $orcModel->countAllResults(),
            'pendentes'           => $orcModel->where('status', 'pendente')->countAllResults(),
            'totalProdutos'       => (new ProdutoModel())->countAllResults(),
            'totalClientes'       => (new ClienteModel())->countAllResults(),
            'totalOrcHoje'        => $totalOrcHoje,
            'aprovadosSemPedido'  => $aprovadosSemPedido,
            'instalacoesPorDia'   => $instalacoesPorDia,
            'emProducao'          => $emProducao,
            'totalPedidos'        => $pedidoModel->countAllResults(),
            'recentes'            => $orcModel->orderBy('id', 'DESC')->findAll(5),
            'totaisMes'           => $totaisMes,
            'contasVencidas'      => $contasVencidas,
        ]);
    }

    public function roteiro()
    {
        $usuarioId = (int) session()->get('admin_id');
        $hoje      = date('Y-m-d');
        $amanha    = date('Y-m-d', strtotime('+1 day'));
        $em7Dias   = date('Y-m-d', strtotime('+7 days'));

        $visitaModel = new VisitaModel();
        $pedidoModel = new PedidoModel();

        $visitasHoje = $visitaModel
            ->where('usuario_id', $usuarioId)
            ->whereIn('status', ['pendente', 'confirmada'])
            ->groupStart()
                ->where('data_confirmada', $hoje)
                ->orGroupStart()
                    ->where('data_confirmada IS NULL')
                    ->where('data_sugerida', $hoje)
                ->groupEnd()
            ->groupEnd()
            ->orderBy('periodo_confirmado', 'ASC')
            ->orderBy('periodo', 'ASC')
            ->findAll();

        $instalacoesHoje = $pedidoModel
            ->where('usuario_id', $usuarioId)
            ->where('instalacao_prevista', $hoje)
            ->where('status !=', 'cancelado')
            ->orderBy('id', 'ASC')
            ->findAll();

        $proximas = $visitaModel
            ->where('usuario_id', $usuarioId)
            ->whereIn('status', ['pendente', 'confirmada'])
            ->groupStart()
                ->where('data_confirmada >', $hoje)->where('data_confirmada <=', $em7Dias)
                ->orGroupStart()
                    ->where('data_confirmada IS NULL')
                    ->where('data_sugerida >', $hoje)->where('data_sugerida <=', $em7Dias)
                ->groupEnd()
            ->groupEnd()
            ->orderBy('data_confirmada', 'ASC')
            ->orderBy('data_sugerida', 'ASC')
            ->findAll(20);

        $proximasInstalacoes = $pedidoModel
            ->where('usuario_id', $usuarioId)
            ->where('instalacao_prevista >', $hoje)
            ->where('instalacao_prevista <=', $em7Dias)
            ->where('status !=', 'cancelado')
            ->orderBy('instalacao_prevista', 'ASC')
            ->findAll(20);

        $pendentesAtribuir = $visitaModel
            ->where('usuario_id', $usuarioId)
            ->where('status', 'realizada')
            ->where('cliente_confirmou_em IS NULL')
            ->countAllResults();

        return view('admin/dashboard_roteiro', [
            'titulo'              => 'Meu roteiro',
            'visitasHoje'         => $visitasHoje,
            'instalacoesHoje'     => $instalacoesHoje,
            'proximasVisitas'     => $proximas,
            'proximasInstalacoes' => $proximasInstalacoes,
            'pendentesAtribuir'   => $pendentesAtribuir,
        ]);
    }
}
