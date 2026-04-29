<?php

namespace App\Controllers;

use App\Libraries\Carrinho as CarrinhoLib;
use App\Models\ClienteModel;
use App\Models\OrcamentoItemModel;
use App\Models\OrcamentoModel;
use App\Models\ProdutoModel;

class Carrinho extends BaseController
{
    public function index()
    {
        return view('site/carrinho', [
            'titulo' => 'Meu orçamento',
            'itens'  => (new CarrinhoLib())->itens(),
            'total'  => (new CarrinhoLib())->total(),
        ]);
    }

    public function adicionar(int $produtoId)
    {
        $produto = (new ProdutoModel())->comOpcoes($produtoId);
        if (! $produto || ! $produto['situacao']) {
            return redirect()->to('/catalogo')->with('erro', 'Produto indisponível.');
        }

        $entrada = $this->request->getPost();
        $calc = CarrinhoLib::calcularPreco($produto, $entrada);

        $sucesso = (new CarrinhoLib())->adicionar([
            'produto_id'    => $produto['id'],
            'produto_nome'  => $produto['nome'],
            'produto_slug'  => $produto['slug'],
            'imagem'        => $produto['imagem'] ?? null,
            'unidade'       => $produto['unidade'],
            'quantidade'    => $calc['quantidade'],
            'largura'       => $calc['largura'],
            'altura'        => $calc['altura'],
            'lado_b'        => $calc['lado_b'],
            'lado_c'        => $calc['lado_c'],
            'opcoes'        => $calc['opcoes'],
            'observacoes'   => trim((string) $this->request->getPost('observacoes_item')) ?: null,
            'preco_unitario'=> $calc['unitario'],
            'preco_total'   => $calc['total'],
        ]);

        if (! $sucesso) {
            return redirect()->back()->withInput()->with('erro',
                'Este item idêntico já está no orçamento. Para uma nova variação, mude alguma opção (cor, espessura, perfil) ou alguma medida.');
        }

        $continuar = $this->request->getPost('continuar');
        if ($continuar === '1') {
            session()->setFlashdata('medidas_anterior', [
                'largura' => $calc['largura'],
                'altura'  => $calc['altura'],
                'lado_b'  => $calc['lado_b'],
                'lado_c'  => $calc['lado_c'],
            ]);
            return redirect()->to('/produto/' . $produto['slug'])
                ->with('msg', 'Item adicionado. Mude as opções (cor/perfil/espessura) e adicione outra variação.');
        }
        return redirect()->to('/carrinho')->with('msg', 'Item adicionado ao orçamento.');
    }

    public function remover(string $hash)
    {
        (new CarrinhoLib())->remover($hash);
        return redirect()->to('/carrinho')->with('msg', 'Item removido.');
    }

    public function limpar()
    {
        (new CarrinhoLib())->limpar();
        return redirect()->to('/carrinho')->with('msg', 'Orçamento limpo.');
    }

    public function checkout()
    {
        $carrinho = new CarrinhoLib();
        if ($carrinho->quantidade() === 0) {
            return redirect()->to('/carrinho')->with('erro', 'Adicione pelo menos um item.');
        }

        $cliente = cliente_atual();
        return view('site/checkout', [
            'titulo'  => 'Finalizar orçamento',
            'itens'   => $carrinho->itens(),
            'total'   => $carrinho->total(),
            'cliente' => $cliente,
        ]);
    }

    public function finalizar()
    {
        $carrinho = new CarrinhoLib();
        if ($carrinho->quantidade() === 0) {
            return redirect()->to('/carrinho')->with('erro', 'Carrinho vazio.');
        }

        $regras = [
            'nome'     => 'required|min_length[3]|max_length[200]',
            'email'    => 'required|valid_email|max_length[200]',
            'telefone' => 'required|max_length[30]',
        ];
        if (! logado_cliente()) {
            $regras['consentimento'] = 'required';
        }
        $msgs = [
            'consentimento' => ['required' => 'É necessário aceitar a Política de Privacidade.'],
        ];
        if (! $this->validate($regras, $msgs)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        $orcModel  = new OrcamentoModel();
        $itemModel = new OrcamentoItemModel();

        // Resolve / cria cliente se não logado
        $clienteId = session()->get('cliente_id');
        $contaCriada = null;
        $contaJaExistia = false;

        if (! $clienteId) {
            $clienteModel = new ClienteModel();
            $emailInput = trim((string) $this->request->getPost('email'));
            $existente = $clienteModel->where('email', $emailInput)->first();

            if ($existente) {
                // Já existe cliente com esse e-mail — vincula sem fazer login
                $clienteId = (int) $existente['id'];
                $contaJaExistia = true;
            } else {
                // Cria novo cliente com senha temporária + faz login automático
                $senhaTemp = strtolower(bin2hex(random_bytes(3))); // 6 chars
                $clienteModel->skipValidation(true);
                $clienteId = $clienteModel->insert([
                    'nome'          => trim((string) $this->request->getPost('nome')),
                    'tipo_pessoa'   => $this->request->getPost('tipo_pessoa') ?: 'fisica',
                    'documento'     => $this->request->getPost('documento'),
                    'razao_social'  => $this->request->getPost('razao_social'),
                    'nome_fantasia' => $this->request->getPost('nome_fantasia'),
                    'email'         => $emailInput,
                    'senha'         => password_hash($senhaTemp, PASSWORD_DEFAULT),
                    'telefone'      => $this->request->getPost('telefone'),
                    'cep'           => $this->request->getPost('cep'),
                    'endereco'      => $this->request->getPost('endereco'),
                    'numero'        => $this->request->getPost('numero'),
                    'complemento'   => $this->request->getPost('complemento'),
                    'bairro'        => $this->request->getPost('bairro'),
                    'cidade'        => $this->request->getPost('cidade'),
                    'estado'        => $this->request->getPost('estado'),
                    'situacao'      => 1,
                ], true);

                $contaCriada = ['email' => $emailInput, 'senha' => $senhaTemp];

                $this->session->regenerate();
                $this->session->set([
                    'cliente_id'   => $clienteId,
                    'cliente_nome' => trim((string) $this->request->getPost('nome')),
                ]);
            }
        }

        $orcId = $orcModel->insert([
            'cliente_id'     => $clienteId,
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
            'valor_estimado' => $carrinho->total(),
            'status'         => 'pendente',
        ], true);

        foreach ($carrinho->itens() as $item) {
            $itemModel->insert([
                'orcamento_id'   => $orcId,
                'produto_id'     => $item['produto_id'] ?? null,
                'produto_nome'   => $item['produto_nome'],
                'quantidade'     => $item['quantidade'],
                'largura'        => $item['largura'] ?? null,
                'altura'         => $item['altura'] ?? null,
                'lado_b'         => $item['lado_b'] ?? null,
                'lado_c'         => $item['lado_c'] ?? null,
                'opcoes'         => json_encode($item['opcoes'] ?? [], JSON_UNESCAPED_UNICODE),
                'observacoes'    => $item['observacoes'] ?? null,
                'preco_unitario' => $item['preco_unitario'],
                'preco_total'    => $item['preco_total'],
            ]);
        }

        $carrinho->limpar();

        $orc = $orcModel->find($orcId);
        disparar_whatsapp('orcamento_novo', [
            'codigo'           => $orc['codigo'],
            'cliente_nome'     => $orc['nome'],
            'cliente_telefone' => $orc['telefone'],
            'valor'            => moeda($orc['valor_estimado']),
            'link'             => base_url('admin/orcamentos/' . $orcId),
        ], ['referencia_tipo' => 'orcamento', 'referencia_id' => (int) $orcId]);

        $redir = redirect()->to('/orcamento/sucesso/' . $orcId)->with('msg', 'Orçamento enviado com sucesso!');
        if ($contaCriada) $redir = $redir->with('conta_criada', $contaCriada);
        if ($contaJaExistia) $redir = $redir->with('conta_existente', true);
        return $redir;
    }

    public function sucesso(int $id)
    {
        $orc = (new OrcamentoModel())->find($id);
        if (! $orc) return redirect()->to('/');
        return view('site/orcamento_sucesso', ['titulo' => 'Orçamento enviado', 'orcamento' => $orc]);
    }
}
