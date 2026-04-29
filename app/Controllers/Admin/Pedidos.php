<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContaModel;
use App\Models\OrcamentoItemModel;
use App\Models\OrcamentoModel;
use App\Models\PedidoItemModel;
use App\Models\PedidoModel;

class Pedidos extends BaseController
{
    public function index()
    {
        $status = $this->request->getGet('status');
        $apenasMinhas = $this->request->getGet('meus') === '1';
        $model  = new PedidoModel();

        $usuarioId = null;
        if (is_vidraceiro()) {
            $usuarioId = (int) session()->get('admin_id');
        } elseif ($apenasMinhas) {
            $usuarioId = (int) session()->get('admin_id');
        }

        $b = $model->orderBy('id', 'DESC');
        if ($status)    $b = $b->where('status', $status);
        if ($usuarioId) $b = $b->where('usuario_id', $usuarioId);
        $pedidos = $b->findAll();

        return view('admin/pedidos/listar', [
            'titulo'       => 'Pedidos',
            'pedidos'      => $pedidos,
            'statusAtivo'  => $status,
            'apenasMinhas' => $apenasMinhas,
        ]);
    }

    /**
     * Cria pedido a partir de um orçamento aprovado.
     * Copia dados do cliente + itens aprovados.
     */
    public function gerar(int $orcamentoId)
    {
        $orcModel = new OrcamentoModel();
        $orc = $orcModel->find($orcamentoId);
        if (! $orc) return redirect()->to('/admin/orcamentos');

        if ($orc['status'] !== 'aprovado') {
            return redirect()->back()->with('erro', 'Só é possível gerar pedido de orçamento aprovado.');
        }

        // Verifica se já existe pedido pra esse orçamento
        $pedidoModel = new PedidoModel();
        $existente = $pedidoModel->where('orcamento_id', $orcamentoId)->first();
        if ($existente) {
            return redirect()->to('/admin/pedidos/' . $existente['id'])
                ->with('msg', 'Este orçamento já tem pedido gerado.');
        }

        // Calcula valor total considerando aprovação parcial e desconto PIX
        $itensAprovadosModel = new OrcamentoItemModel();
        $itensAprovados = $itensAprovadosModel
            ->where('orcamento_id', $orcamentoId)
            ->where('aprovado', 1)
            ->findAll();

        if (empty($itensAprovados)) {
            return redirect()->back()->with('erro', 'Nenhum item aprovado neste orçamento.');
        }

        $base = array_sum(array_map(fn($i) => (float) $i['preco_total'], $itensAprovados));
        $valorTotal = $base;
        if (($orc['forma_pagamento_escolhida'] ?? '') === 'pix') {
            $pct = (float) (config_site('pagamento_pix_desconto_percentual', '5') ?: 5);
            $valorTotal = round($base - ($base * $pct / 100), 2);
        }

        // Modo de parcelamento escolhido pelo admin
        $modo = (string) $this->request->getPost('modo_parcelamento') ?: 'entrada_saldo';
        $percentualEntrada = max(1, min(99, (int) $this->request->getPost('percentual_entrada') ?: 50));
        $qtdParcelas = max(1, min(24, (int) $this->request->getPost('qtd_parcelas') ?: 2));
        $intervaloDias = max(1, min(60, (int) $this->request->getPost('intervalo_dias') ?: 30));

        // Para modo entrada_saldo, ainda preenche entrada/saldo do pedido (compat)
        if ($modo === 'entrada_saldo') {
            $entrada = round($valorTotal * $percentualEntrada / 100, 2);
            $saldo   = round($valorTotal - $entrada, 2);
        } else {
            $entrada = 0;
            $saldo   = 0;
        }

        $pedidoModel->skipValidation(true);
        $pedidoId = $pedidoModel->insert([
            'codigo'             => PedidoModel::gerarCodigo(),
            'orcamento_id'       => $orcamentoId,
            'cliente_id'         => $orc['cliente_id'],
            'nome'               => $orc['nome'],
            'tipo_pessoa'        => $orc['tipo_pessoa'] ?? 'fisica',
            'documento'          => $orc['documento'],
            'razao_social'       => $orc['razao_social'],
            'nome_fantasia'      => $orc['nome_fantasia'],
            'email'              => $orc['email'],
            'telefone'           => $orc['telefone'],
            'instalacao_cep'         => $orc['cep'],
            'instalacao_endereco'    => $orc['endereco'],
            'instalacao_numero'      => $orc['numero'],
            'instalacao_complemento' => $orc['complemento'],
            'instalacao_bairro'      => $orc['bairro'],
            'instalacao_cidade'      => $orc['cidade'],
            'instalacao_estado'      => $orc['estado'],
            'observacoes'        => $orc['observacoes'],
            'forma_pagamento'    => $orc['forma_pagamento_escolhida'],
            'valor_total'        => $valorTotal,
            'percentual_entrada' => $modo === 'entrada_saldo' ? $percentualEntrada : 0,
            'valor_entrada'      => $entrada,
            'valor_saldo'        => $saldo,
            'status'             => 'em_producao',
        ], true);

        $itemModel = new PedidoItemModel();
        foreach ($itensAprovados as $i) {
            $itemModel->insert([
                'pedido_id'         => $pedidoId,
                'orcamento_item_id' => $i['id'],
                'produto_id'        => $i['produto_id'],
                'produto_nome'      => $i['produto_nome'],
                'quantidade'        => $i['quantidade'],
                'largura'           => $i['largura'],
                'altura'            => $i['altura'],
                'lado_b'            => $i['lado_b'],
                'lado_c'            => $i['lado_c'],
                'opcoes'            => $i['opcoes'],
                'observacoes'       => $i['observacoes'],
                'preco_unitario'    => $i['preco_unitario'],
                'preco_total'       => $i['preco_total'],
            ]);
        }

        // Cria contas a receber conforme modo escolhido
        $this->criarContasParcelas((int) $pedidoId, $modo, $valorTotal, $percentualEntrada, $qtdParcelas, $intervaloDias);

        $pedido = $pedidoModel->find($pedidoId);
        disparar_whatsapp('pedido_gerado', [
            'codigo'           => $pedido['codigo'],
            'cliente_nome'     => $pedido['nome'],
            'cliente_telefone' => $pedido['telefone'],
            'valor'            => moeda($pedido['valor_total']),
            'link'             => base_url('pedido/' . $pedido['codigo']),
        ], [
            'referencia_tipo' => 'pedido',
            'referencia_id'   => (int) $pedidoId,
            'cliente_telefone'=> $pedido['telefone'],
            'cliente_nome'    => $pedido['nome'],
        ]);

        return redirect()->to('/admin/pedidos/' . $pedidoId)->with('msg', 'Pedido gerado com sucesso!');
    }

    private function criarContasParcelas(int $pedidoId, string $modo, float $valorTotal, int $pct, int $qtd, int $dias): void
    {
        $pedidoModel = new PedidoModel();
        $pedido = $pedidoModel->find($pedidoId);
        if (! $pedido) return;

        $hoje = date('Y-m-d');
        $forma = ['pix' => 'PIX', 'cartao' => 'Cartão', 'dinheiro' => 'Dinheiro'][$pedido['forma_pagamento']] ?? null;
        $contaModel = new ContaModel();

        if ($modo === 'vista') {
            $contaModel->insert([
                'tipo'            => 'receber',
                'descricao'       => 'À vista — pedido ' . $pedido['codigo'] . ' — ' . $pedido['nome'],
                'pedido_id'       => $pedidoId,
                'categoria'       => 'parcela_unica',
                'valor'           => $valorTotal,
                'vencimento'      => $hoje,
                'forma_pagamento' => $forma,
            ]);
            return;
        }

        if ($modo === 'entrada_saldo') {
            $entrada = round($valorTotal * $pct / 100, 2);
            $saldo   = round($valorTotal - $entrada, 2);
            $vencimentoSaldo = !empty($pedido['instalacao_prevista']) ? $pedido['instalacao_prevista'] : date('Y-m-d', strtotime('+30 days'));

            if ($entrada > 0) {
                $contaModel->insert([
                    'tipo'            => 'receber',
                    'descricao'       => "Entrada ({$pct}%) — pedido " . $pedido['codigo'] . ' — ' . $pedido['nome'],
                    'pedido_id'       => $pedidoId,
                    'categoria'       => 'entrada_pedido',
                    'valor'           => $entrada,
                    'vencimento'      => $hoje,
                    'forma_pagamento' => $forma,
                ]);
            }
            if ($saldo > 0) {
                $contaModel->insert([
                    'tipo'            => 'receber',
                    'descricao'       => 'Saldo na instalação — pedido ' . $pedido['codigo'] . ' — ' . $pedido['nome'],
                    'pedido_id'       => $pedidoId,
                    'categoria'       => 'saldo_pedido',
                    'valor'           => $saldo,
                    'vencimento'      => $vencimentoSaldo,
                    'forma_pagamento' => $forma,
                ]);
            }
            return;
        }

        if ($modo === 'parcelas') {
            // Distribui valor em N parcelas iguais (última ajusta sobras)
            $valorParcela = floor(($valorTotal / $qtd) * 100) / 100;
            $somaParciais = $valorParcela * ($qtd - 1);
            $ultimaParcela = round($valorTotal - $somaParciais, 2);

            for ($i = 1; $i <= $qtd; $i++) {
                $venc = date('Y-m-d', strtotime("+" . (($i - 1) * $dias) . " days"));
                $valor = $i === $qtd ? $ultimaParcela : $valorParcela;
                $contaModel->insert([
                    'tipo'            => 'receber',
                    'descricao'       => "Parcela {$i}/{$qtd} — pedido " . $pedido['codigo'] . ' — ' . $pedido['nome'],
                    'pedido_id'       => $pedidoId,
                    'categoria'       => 'parcela_pedido',
                    'valor'           => $valor,
                    'vencimento'      => $venc,
                    'forma_pagamento' => $forma,
                ]);
            }
        }
    }

    public function ver(int $id)
    {
        $pedido = (new PedidoModel())->comItens($id);
        if (! $pedido) return redirect()->to('/admin/pedidos');

        if (is_vidraceiro() && (int) ($pedido['usuario_id'] ?? 0) !== (int) session()->get('admin_id')) {
            return redirect()->to('/admin/pedidos')->with('erro', 'Este pedido não está atribuído a você.');
        }

        return view('admin/pedidos/detalhe', [
            'titulo'       => 'Pedido ' . $pedido['codigo'],
            'pedido'       => $pedido,
            'responsaveis' => (new \App\Models\UsuarioModel())
                                ->where('situacao', 1)
                                ->orderBy('nome')->findAll(),
        ]);
    }

    public function atualizar(int $id)
    {
        $model = new PedidoModel();
        if (! $model->find($id)) return redirect()->to('/admin/pedidos');

        $model->skipValidation(true);

        $valorTotal = (float) str_replace(',', '.', (string) $this->request->getPost('valor_total'));
        $percentualEntrada = (float) str_replace(',', '.', (string) $this->request->getPost('percentual_entrada')) ?: 50;
        $entrada = round($valorTotal * $percentualEntrada / 100, 2);
        $saldo   = round($valorTotal - $entrada, 2);

        $model->update($id, [
            'instalacao_cep'         => $this->request->getPost('instalacao_cep'),
            'instalacao_endereco'    => $this->request->getPost('instalacao_endereco'),
            'instalacao_numero'      => $this->request->getPost('instalacao_numero'),
            'instalacao_complemento' => $this->request->getPost('instalacao_complemento'),
            'instalacao_bairro'      => $this->request->getPost('instalacao_bairro'),
            'instalacao_cidade'      => $this->request->getPost('instalacao_cidade'),
            'instalacao_estado'      => strtoupper((string) $this->request->getPost('instalacao_estado')),
            'instalacao_prevista'    => $this->request->getPost('instalacao_prevista') ?: null,
            'observacoes'            => $this->request->getPost('observacoes'),
            'valor_total'            => $valorTotal,
            'percentual_entrada'     => $percentualEntrada,
            'valor_entrada'          => $entrada,
            'valor_saldo'            => $saldo,
            'usuario_id'             => $this->request->getPost('usuario_id') ?: null,
        ]);

        return redirect()->to('/admin/pedidos/' . $id)->with('msg', 'Pedido atualizado.');
    }

    public function status(int $id)
    {
        $novo = (string) $this->request->getPost('status');
        if (! in_array($novo, ['em_producao', 'aguardando_instalacao', 'finalizado', 'cancelado'], true)) {
            return redirect()->back();
        }
        $model = new PedidoModel();
        $pedido = $model->find($id);
        if (! $pedido) return redirect()->to('/admin/pedidos');

        if (is_vidraceiro() && (int) ($pedido['usuario_id'] ?? 0) !== (int) session()->get('admin_id')) {
            return redirect()->to('/admin/pedidos')->with('erro', 'Este pedido não está atribuído a você.');
        }

        $dados = ['status' => $novo];
        if ($novo === 'finalizado' && empty($pedido['instalacao_confirmada_em'])) {
            $dados['instalacao_confirmada_em'] = date('Y-m-d H:i:s');
        }

        $model->skipValidation(true);
        $model->update($id, $dados);

        $rotuloStatus = [
            'em_producao'           => 'em produção',
            'aguardando_instalacao' => 'aguardando instalação',
            'finalizado'            => 'finalizado',
            'cancelado'             => 'cancelado',
        ][$novo] ?? $novo;

        $varsPedido = [
            'codigo'           => $pedido['codigo'],
            'cliente_nome'     => $pedido['nome'],
            'cliente_telefone' => $pedido['telefone'],
            'status'           => $rotuloStatus,
            'link'             => base_url('pedido/' . $pedido['codigo']),
        ];
        $opcoesPedido = [
            'referencia_tipo' => 'pedido',
            'referencia_id'   => $id,
            'cliente_telefone'=> $pedido['telefone'],
            'cliente_nome'    => $pedido['nome'],
            'apenas_uma_vez'  => false,
        ];

        if ($novo === 'finalizado') {
            disparar_whatsapp('pedido_finalizado', $varsPedido, $opcoesPedido);
        } elseif ($pedido['status'] !== $novo) {
            disparar_whatsapp('pedido_status_alterado', $varsPedido, $opcoesPedido);
        }

        return redirect()->to('/admin/pedidos/' . $id)->with('msg', 'Status atualizado.');
    }

    public function pagamento(int $id)
    {
        $tipo = (string) $this->request->getPost('tipo'); // entrada | saldo
        $acao = (string) $this->request->getPost('acao'); // marcar | desmarcar

        if (! in_array($tipo, ['entrada', 'saldo'], true)) return redirect()->back();

        $model = new PedidoModel();
        if (! $model->find($id)) return redirect()->to('/admin/pedidos');

        $campo = $tipo === 'entrada' ? 'entrada_paga_em' : 'saldo_pago_em';
        $categoria = $tipo === 'entrada' ? 'entrada_pedido' : 'saldo_pedido';
        $valor = $acao === 'marcar' ? date('Y-m-d H:i:s') : null;

        $model->skipValidation(true);
        $model->update($id, [$campo => $valor]);

        // Sincroniza com conta correspondente
        $contaModel = new ContaModel();
        $conta = $contaModel
            ->where('pedido_id', $id)
            ->where('categoria', $categoria)
            ->first();
        if ($conta) {
            $contaModel->skipValidation(true);
            $contaModel->update($conta['id'], ['pago_em' => $valor]);
        }

        return redirect()->to('/admin/pedidos/' . $id)
            ->with('msg', $acao === 'marcar' ? ucfirst($tipo) . ' marcada como paga.' : 'Pagamento desmarcado.');
    }

    public function imprimir(int $id)
    {
        $pedido = (new PedidoModel())->comItens($id);
        if (! $pedido) return redirect()->to('/admin/pedidos');
        return view('admin/pedidos/imprimir', [
            'pedido' => $pedido,
            'cfg'    => config_site(),
        ]);
    }

    public function croqui(int $id)
    {
        $pedido = (new PedidoModel())->comItens($id);
        if (! $pedido) return redirect()->to('/admin/pedidos');
        return view('admin/pedidos/croqui', [
            'pedido' => $pedido,
            'cfg'    => config_site(),
        ]);
    }
}
