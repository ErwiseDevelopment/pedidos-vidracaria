<?php

namespace App\Controllers\Cliente;

use App\Controllers\BaseController;
use App\Models\OrcamentoModel;
use App\Models\OrcamentoItemModel;

class Orcamentos extends BaseController
{
    public function index()
    {
        $clienteId = (int) session()->get('cliente_id');
        return view('cliente/orcamentos/listar', [
            'titulo'     => 'Meus orçamentos',
            'orcamentos' => (new OrcamentoModel())->porCliente($clienteId),
        ]);
    }

    public function ver(int $id)
    {
        $clienteId = (int) session()->get('cliente_id');
        $orc = (new OrcamentoModel())->find($id);
        if (! $orc || (int) $orc['cliente_id'] !== $clienteId) {
            return redirect()->to('/cliente/orcamentos')->with('erro', 'Orçamento não encontrado.');
        }
        $orc['itens'] = (new OrcamentoItemModel())->where('orcamento_id', $id)->findAll();
        foreach ($orc['itens'] as &$it) $it['opcoes'] = json_decode($it['opcoes'] ?? '[]', true) ?? [];

        return view('cliente/orcamentos/detalhe', ['titulo' => 'Orçamento ' . $orc['codigo'], 'orcamento' => $orc]);
    }

    public function aprovar(int $id)
    {
        return $this->mudarStatus($id, 'aprovado', 'Orçamento aprovado!');
    }

    public function recusar(int $id)
    {
        return $this->mudarStatus($id, 'recusado', 'Orçamento recusado.');
    }

    private function mudarStatus(int $id, string $novoStatus, string $msg)
    {
        $clienteId = (int) session()->get('cliente_id');
        $model = new OrcamentoModel();
        $orc = $model->find($id);
        if (! $orc || (int) $orc['cliente_id'] !== $clienteId) {
            return redirect()->to('/cliente/orcamentos');
        }
        if ($orc['status'] !== 'respondido') {
            return redirect()->to('/cliente/orcamentos/' . $id)->with('erro', 'Só é possível responder orçamentos com proposta enviada.');
        }
        $model->update($id, ['status' => $novoStatus]);
        return redirect()->to('/cliente/orcamentos/' . $id)->with('msg', $msg);
    }
}
