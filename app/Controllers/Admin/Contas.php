<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ContaModel;
use App\Models\PedidoModel;

class Contas extends BaseController
{
    public function index()
    {
        $tipo     = $this->request->getGet('tipo');
        $situacao = $this->request->getGet('situacao');
        $mes      = $this->request->getGet('mes') ?: date('Y-m');

        $model = new ContaModel();
        return view('admin/contas/listar', [
            'titulo'        => 'Contas',
            'contas'        => $model->listarFiltrado($tipo, $situacao, $mes),
            'totais'        => $model->totaisPorTipo($mes),
            'tipoAtivo'     => $tipo,
            'situacaoAtiva' => $situacao,
            'mes'           => $mes,
        ]);
    }

    public function criar()
    {
        return view('admin/contas/form', [
            'titulo' => 'Nova conta',
            'conta'  => null,
        ]);
    }

    public function salvar()
    {
        $regras = [
            'tipo'      => 'required|in_list[receber,pagar]',
            'descricao' => 'required|min_length[2]|max_length[255]',
            'valor'     => 'required',
        ];
        if (! $this->validate($regras)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        $model = new ContaModel();
        $model->skipValidation(true);

        $valor = (float) str_replace(',', '.', (string) $this->request->getPost('valor'));
        $pago = $this->request->getPost('pago_agora') === '1';

        $model->insert([
            'tipo'            => $this->request->getPost('tipo'),
            'descricao'       => trim((string) $this->request->getPost('descricao')),
            'categoria'       => $this->request->getPost('categoria') ?: 'avulsa',
            'valor'           => max(0, $valor),
            'vencimento'      => $this->request->getPost('vencimento') ?: null,
            'forma_pagamento' => $this->request->getPost('forma_pagamento'),
            'pago_em'         => $pago ? date('Y-m-d H:i:s') : null,
            'observacoes'     => $this->request->getPost('observacoes'),
        ]);

        return redirect()->to('/admin/contas')->with('msg', 'Conta cadastrada.');
    }

    public function editar(int $id)
    {
        $conta = (new ContaModel())->find($id);
        if (! $conta) return redirect()->to('/admin/contas');
        return view('admin/contas/form', ['titulo' => 'Editar conta', 'conta' => $conta]);
    }

    public function atualizar(int $id)
    {
        $model = new ContaModel();
        if (! $model->find($id)) return redirect()->to('/admin/contas');

        $regras = [
            'tipo'      => 'required|in_list[receber,pagar]',
            'descricao' => 'required|min_length[2]|max_length[255]',
            'valor'     => 'required',
        ];
        if (! $this->validate($regras)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        $model->skipValidation(true);
        $valor = (float) str_replace(',', '.', (string) $this->request->getPost('valor'));

        $model->update($id, [
            'tipo'            => $this->request->getPost('tipo'),
            'descricao'       => trim((string) $this->request->getPost('descricao')),
            'categoria'       => $this->request->getPost('categoria'),
            'valor'           => max(0, $valor),
            'vencimento'      => $this->request->getPost('vencimento') ?: null,
            'forma_pagamento' => $this->request->getPost('forma_pagamento'),
            'observacoes'     => $this->request->getPost('observacoes'),
        ]);

        return redirect()->to('/admin/contas')->with('msg', 'Conta atualizada.');
    }

    public function pagar(int $id)
    {
        $acao = (string) $this->request->getPost('acao'); // marcar | desmarcar
        $contaModel = new ContaModel();
        $conta = $contaModel->find($id);
        if (! $conta) return redirect()->to('/admin/contas');

        $valor = $acao === 'desmarcar' ? null : date('Y-m-d H:i:s');

        $contaModel->skipValidation(true);
        $contaModel->update($id, ['pago_em' => $valor]);

        // Sincroniza com pedido se for entrada/saldo
        if (! empty($conta['pedido_id']) && in_array($conta['categoria'], ['entrada_pedido', 'saldo_pedido'], true)) {
            $campo = $conta['categoria'] === 'entrada_pedido' ? 'entrada_paga_em' : 'saldo_pago_em';
            $pedidoModel = new PedidoModel();
            $pedidoModel->skipValidation(true);
            $pedidoModel->update($conta['pedido_id'], [$campo => $valor]);
        }

        return redirect()->to('/admin/contas')->with('msg', $acao === 'desmarcar' ? 'Pagamento desfeito.' : 'Conta marcada como paga.');
    }

    public function excluir(int $id)
    {
        $contaModel = new ContaModel();
        $conta = $contaModel->find($id);
        if (! $conta) return redirect()->to('/admin/contas');

        // Não permite excluir contas vinculadas a pedido (entrada/saldo)
        if (! empty($conta['pedido_id']) && in_array($conta['categoria'], ['entrada_pedido', 'saldo_pedido'], true)) {
            return redirect()->to('/admin/contas')
                ->with('erro', 'Esta conta é parcela de pedido. Cancele o pedido para remover.');
        }

        $contaModel->delete($id);
        return redirect()->to('/admin/contas')->with('msg', 'Conta removida.');
    }
}
