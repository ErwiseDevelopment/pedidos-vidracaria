<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\Carrinho;
use App\Models\ClienteModel;
use App\Models\OrcamentoItemModel;
use App\Models\OrcamentoModel;
use App\Models\ProdutoModel;

class Orcamentos extends BaseController
{
    public function index()
    {
        $status = $this->request->getGet('status');
        return view('admin/orcamentos/listar', [
            'titulo'      => 'Orçamentos',
            'orcamentos'  => (new OrcamentoModel())->listarFiltrado($status),
            'statusAtivo' => $status,
        ]);
    }

    public function criar()
    {
        $produtoModel = new ProdutoModel();
        $produtosBase = $produtoModel->where('situacao', 1)->orderBy('nome')->findAll();

        $produtos = [];
        foreach ($produtosBase as $p) {
            $produtos[] = $produtoModel->comOpcoes((int) $p['id']);
        }

        return view('admin/orcamentos/criar', [
            'titulo'   => 'Novo orçamento',
            'clientes' => (new ClienteModel())->orderBy('nome')->findAll(),
            'produtos' => $produtos,
        ]);
    }

    public function salvar()
    {
        $regras = [
            'nome'     => 'required|min_length[3]|max_length[200]',
            'email'    => 'required|valid_email|max_length[200]',
            'telefone' => 'required|max_length[30]',
        ];
        if (! $this->validate($regras)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        $itensInput = $this->request->getPost('itens') ?? [];
        if (empty($itensInput)) {
            return redirect()->back()->withInput()->with('erro', 'Adicione pelo menos um item.');
        }

        $produtoModel = new ProdutoModel();
        $orcModel     = new OrcamentoModel();
        $itemModel    = new OrcamentoItemModel();

        $itens = [];
        $total = 0;

        foreach ($itensInput as $i) {
            $produtoId = (int) ($i['produto_id'] ?? 0);
            $produto = $produtoId ? $produtoModel->comOpcoes($produtoId) : null;

            $nomeItem    = $produto['nome'] ?? trim((string) ($i['produto_nome'] ?? ''));
            if ($nomeItem === '') continue;

            $entrada = [
                'quantidade' => $i['quantidade'] ?? 1,
                'largura'    => $i['largura'] ?? null,
                'altura'     => $i['altura'] ?? null,
            ];
            foreach ($i as $k => $v) {
                if (str_starts_with((string) $k, 'opcao_')) $entrada[$k] = $v;
            }

            $precoCalc = $produto
                ? Carrinho::calcularPreco($produto, $entrada)
                : ['unitario' => 0, 'total' => 0, 'quantidade' => (float) ($i['quantidade'] ?? 1), 'largura' => null, 'altura' => null, 'opcoes' => []];

            $totalManual = $i['preco_total_manual'] ?? '';
            $totalManual = $totalManual !== '' ? (float) str_replace(',', '.', (string) $totalManual) : null;
            $precoBase = $totalManual ?? $precoCalc['total'];

            $descontoItem = (float) str_replace(',', '.', (string) ($i['desconto_valor'] ?? '0'));
            $descontoItem = max(0, $descontoItem);
            $precoTotal = max(0, $precoBase - $descontoItem);

            $obsItem = trim((string) ($i['observacoes'] ?? ''));

            $itens[] = [
                'produto_id'     => $produtoId ?: null,
                'produto_nome'   => $nomeItem,
                'quantidade'     => $precoCalc['quantidade'],
                'largura'        => $precoCalc['largura'],
                'altura'         => $precoCalc['altura'],
                'lado_b'         => $precoCalc['lado_b'] ?? null,
                'lado_c'         => $precoCalc['lado_c'] ?? null,
                'opcoes'         => json_encode($precoCalc['opcoes'], JSON_UNESCAPED_UNICODE),
                'observacoes'    => $obsItem ?: null,
                'preco_unitario' => $precoCalc['unitario'],
                'preco_total'    => $precoTotal,
                'desconto_valor' => $descontoItem ?: null,
            ];
            $total += $precoTotal;
        }

        if (empty($itens)) {
            return redirect()->back()->withInput()->with('erro', 'Os itens estão incompletos.');
        }

        $valorFinal = $this->request->getPost('valor_final');
        $valorFinal = $valorFinal !== '' && $valorFinal !== null
            ? (float) str_replace(',', '.', (string) $valorFinal) : null;

        $statusInicial = (string) $this->request->getPost('status') ?: 'pendente';

        $orcId = $orcModel->insert([
            'cliente_id'     => (int) $this->request->getPost('cliente_id') ?: null,
            'codigo'         => OrcamentoModel::gerarCodigo(),
            'nome'           => $this->request->getPost('nome'),
            'tipo_pessoa'    => $this->request->getPost('tipo_pessoa') ?: 'fisica',
            'documento'      => $this->request->getPost('documento'),
            'razao_social'   => $this->request->getPost('razao_social'),
            'nome_fantasia'  => $this->request->getPost('nome_fantasia'),
            'email'          => $this->request->getPost('email'),
            'telefone'       => $this->request->getPost('telefone'),
            'cep'            => $this->request->getPost('cep'),
            'endereco'       => $this->request->getPost('endereco'),
            'numero'         => $this->request->getPost('numero'),
            'complemento'    => $this->request->getPost('complemento'),
            'bairro'         => $this->request->getPost('bairro'),
            'cidade'         => $this->request->getPost('cidade'),
            'estado'         => $this->request->getPost('estado'),
            'observacoes'    => $this->request->getPost('observacoes'),
            'valor_estimado' => $total,
            'valor_final'    => $valorFinal,
            'resposta_admin' => $this->request->getPost('resposta_admin'),
            'status'         => $statusInicial,
        ], true);

        foreach ($itens as $item) {
            $item['orcamento_id'] = $orcId;
            $itemModel->insert($item);
        }

        return redirect()->to('/admin/orcamentos/' . $orcId)->with('msg', 'Orçamento criado.');
    }

    public function ver(int $id)
    {
        $orc = (new OrcamentoModel())->find($id);
        if (! $orc) return redirect()->to('/admin/orcamentos');

        $orc['itens'] = (new OrcamentoItemModel())->where('orcamento_id', $id)->findAll();
        foreach ($orc['itens'] as &$it) $it['opcoes'] = json_decode($it['opcoes'] ?? '[]', true) ?? [];

        return view('admin/orcamentos/detalhe', ['titulo' => 'Orçamento ' . $orc['codigo'], 'orcamento' => $orc]);
    }

    public function responder(int $id)
    {
        $model = new OrcamentoModel();
        if (! $model->find($id)) return redirect()->to('/admin/orcamentos');

        $valorFinal = (string) $this->request->getPost('valor_final');
        $valorFinal = $valorFinal !== '' ? (float) str_replace(',', '.', $valorFinal) : null;

        $descontoValor = (string) $this->request->getPost('desconto_valor');
        $descontoValor = $descontoValor !== '' ? (float) str_replace(',', '.', $descontoValor) : null;

        $descontoPercentual = (string) $this->request->getPost('desconto_percentual');
        $descontoPercentual = $descontoPercentual !== '' ? (float) str_replace(',', '.', $descontoPercentual) : null;

        $formas = (array) $this->request->getPost('formas_pagamento');
        $formas = array_values(array_intersect($formas, ['pix', 'cartao', 'dinheiro']));

        $parcelasMax = (int) $this->request->getPost('parcelas_max') ?: null;

        $model->skipValidation(true);
        $model->update($id, [
            'valor_final'         => $valorFinal,
            'resposta_admin'      => $this->request->getPost('resposta_admin'),
            'formas_pagamento'    => implode(',', $formas),
            'parcelas_max'        => $parcelasMax,
            'desconto_valor'      => $descontoValor,
            'desconto_percentual' => $descontoPercentual,
            'status'              => 'respondido',
        ]);

        $orc = $model->find($id);
        disparar_whatsapp('orcamento_respondido', [
            'codigo'       => $orc['codigo'],
            'cliente_nome' => $orc['nome'],
            'valor'        => $valorFinal !== null ? moeda($valorFinal) : moeda($orc['valor_estimado']),
            'link'         => base_url('orcamento/' . $orc['codigo']),
        ], [
            'referencia_tipo' => 'orcamento',
            'referencia_id'   => $id,
            'cliente_telefone'=> $orc['telefone'],
            'cliente_nome'    => $orc['nome'],
            'apenas_uma_vez'  => false,
        ]);

        return redirect()->to('/admin/orcamentos/' . $id)->with('msg', 'Resposta enviada ao cliente.');
    }

    public function entrega(int $id)
    {
        $model = new OrcamentoModel();
        $orc = $model->find($id);
        if (! $orc) return redirect()->to('/admin/orcamentos');
        if (! in_array($orc['status'], ['aprovado', 'concluido'], true)) {
            return redirect()->back()->with('erro', 'Defina a entrega só após o cliente aprovar.');
        }

        $data = (string) $this->request->getPost('entrega_prevista');
        $model->skipValidation(true);
        $model->update($id, ['entrega_prevista' => $data ?: null]);

        return redirect()->to('/admin/orcamentos/' . $id)->with('msg', 'Data de entrega atualizada.');
    }

    public function atualizarItens(int $id)
    {
        $orcModel = new OrcamentoModel();
        $orc = $orcModel->find($id);
        if (! $orc) return redirect()->to('/admin/orcamentos');

        $itensInput = $this->request->getPost('itens') ?? [];
        $itemModel = new OrcamentoItemModel();
        $itemModel->skipValidation(true);

        $totalEstimado = 0;
        foreach ($itensInput as $itemId => $data) {
            $itemId = (int) $itemId;
            $item = $itemModel->find($itemId);
            if (! $item || (int) $item['orcamento_id'] !== $id) continue;

            $valor = (float) str_replace(',', '.', (string) ($data['valor'] ?? '0'));
            $desconto = (float) str_replace(',', '.', (string) ($data['desconto_valor'] ?? '0'));
            $valor = max(0, $valor);
            $desconto = max(0, min($desconto, $valor));
            $obs = trim((string) ($data['observacoes'] ?? ''));

            $itemModel->update($itemId, [
                'preco_total'    => $valor - $desconto,
                'desconto_valor' => $desconto ?: null,
                'observacoes'    => $obs ?: null,
            ]);

            $totalEstimado += ($valor - $desconto);
        }

        $orcModel->skipValidation(true);
        $orcModel->update($id, ['valor_estimado' => $totalEstimado]);

        return redirect()->to('/admin/orcamentos/' . $id)->with('msg', 'Itens atualizados.');
    }

    public function status(int $id)
    {
        $novo = (string) $this->request->getPost('status');
        if (! in_array($novo, ['pendente', 'respondido', 'aprovado', 'recusado', 'concluido', 'cancelado'])) {
            return redirect()->back();
        }
        (new OrcamentoModel())->update($id, ['status' => $novo]);
        return redirect()->to('/admin/orcamentos/' . $id)->with('msg', 'Status atualizado.');
    }
}
