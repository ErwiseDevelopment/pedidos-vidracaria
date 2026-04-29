<?php

namespace App\Controllers;

use App\Models\OrcamentoItemModel;
use App\Models\OrcamentoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Orcamento extends BaseController
{
    public function ver(string $codigo)
    {
        $codigo = strtoupper(trim($codigo));
        $orc = (new OrcamentoModel())->where('codigo', $codigo)->first();
        if (! $orc) throw PageNotFoundException::forPageNotFound();

        $orc['itens'] = (new OrcamentoItemModel())->where('orcamento_id', $orc['id'])->findAll();
        foreach ($orc['itens'] as &$it) $it['opcoes'] = json_decode($it['opcoes'] ?? '[]', true) ?? [];

        return view('site/orcamento_publico', [
            'titulo'    => 'Orçamento ' . $orc['codigo'],
            'orcamento' => $orc,
            'urlPublico'=> base_url('orcamento/' . $orc['codigo']),
        ]);
    }

    public function aprovar(string $codigo)
    {
        $codigo = strtoupper(trim($codigo));
        $orcModel = new OrcamentoModel();
        $orc = $orcModel->where('codigo', $codigo)->first();
        if (! $orc) return redirect()->to('/');
        if ($orc['status'] !== 'respondido') {
            return redirect()->to('/orcamento/' . $codigo)->with('erro', 'Este orçamento não pode mais ser alterado.');
        }

        $itensAprovadosInput = $this->request->getPost('itens_aprovados');
        $modo = (string) $this->request->getPost('modo');
        $formaPagamento = (string) $this->request->getPost('forma_pagamento_escolhida');
        if (! in_array($formaPagamento, ['pix', 'cartao', 'dinheiro'], true)) $formaPagamento = null;

        // valida que a forma escolhida está entre as oferecidas
        $formasOferecidas = array_filter(explode(',', (string) ($orc['formas_pagamento'] ?? '')));
        if ($formaPagamento && !empty($formasOferecidas) && ! in_array($formaPagamento, $formasOferecidas, true)) {
            $formaPagamento = null;
        }

        $itemModel = new OrcamentoItemModel();
        $itensDoOrc = $itemModel->where('orcamento_id', $orc['id'])->findAll();
        $itemModel->skipValidation(true);

        if ($modo === 'parcial' && is_array($itensAprovadosInput)) {
            $aprovadosIds = array_map('intval', $itensAprovadosInput);
            if (count($aprovadosIds) === 0) {
                return redirect()->to('/orcamento/' . $codigo)->with('erro', 'Selecione pelo menos um item para aprovar.');
            }
            foreach ($itensDoOrc as $it) {
                $aprovado = in_array((int) $it['id'], $aprovadosIds, true) ? 1 : 0;
                $itemModel->update($it['id'], ['aprovado' => $aprovado]);
            }
            $msg = 'Aprovação registrada (' . count($aprovadosIds) . ' de ' . count($itensDoOrc) . ' itens).';
        } else {
            foreach ($itensDoOrc as $it) {
                $itemModel->update($it['id'], ['aprovado' => 1]);
            }
            $msg = 'Orçamento aprovado!';
        }

        $orcModel->skipValidation(true);
        $orcModel->update($orc['id'], [
            'status' => 'aprovado',
            'forma_pagamento_escolhida' => $formaPagamento,
        ]);

        $orcAtualizado = $orcModel->find($orc['id']);
        disparar_whatsapp('orcamento_aprovado', [
            'codigo'           => $orcAtualizado['codigo'],
            'cliente_nome'     => $orcAtualizado['nome'],
            'cliente_telefone' => $orcAtualizado['telefone'],
            'valor'            => moeda(valor_aprovado_orcamento(array_merge($orcAtualizado, ['itens' => $itemModel->where('orcamento_id', $orc['id'])->findAll()]))),
            'link'             => base_url('admin/orcamentos/' . $orc['id']),
        ], ['referencia_tipo' => 'orcamento', 'referencia_id' => (int) $orc['id']]);

        return redirect()->to('/orcamento/' . $codigo)->with('msg', $msg);
    }

    public function recusar(string $codigo)
    {
        $codigo = strtoupper(trim($codigo));
        $orcModel = new OrcamentoModel();
        $orc = $orcModel->where('codigo', $codigo)->first();
        if (! $orc) return redirect()->to('/');
        if ($orc['status'] !== 'respondido') {
            return redirect()->to('/orcamento/' . $codigo)->with('erro', 'Este orçamento não pode mais ser alterado.');
        }

        $itemModel = new OrcamentoItemModel();
        $itemModel->skipValidation(true);
        foreach ($itemModel->where('orcamento_id', $orc['id'])->findAll() as $it) {
            $itemModel->update($it['id'], ['aprovado' => 0]);
        }

        $orcModel->skipValidation(true);
        $orcModel->update($orc['id'], ['status' => 'recusado']);

        disparar_whatsapp('orcamento_recusado', [
            'codigo'           => $orc['codigo'],
            'cliente_nome'     => $orc['nome'],
            'cliente_telefone' => $orc['telefone'],
            'link'             => base_url('admin/orcamentos/' . $orc['id']),
        ], ['referencia_tipo' => 'orcamento', 'referencia_id' => (int) $orc['id']]);

        return redirect()->to('/orcamento/' . $codigo)->with('msg', 'Orçamento recusado.');
    }
}
