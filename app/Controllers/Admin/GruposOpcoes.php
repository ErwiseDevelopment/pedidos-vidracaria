<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\GrupoOpcaoModel;
use App\Models\GrupoOpcaoValorModel;
use App\Models\ProdutoGrupoModel;

class GruposOpcoes extends BaseController
{
    public function index()
    {
        $model = new GrupoOpcaoModel();
        $valoresModel = new GrupoOpcaoValorModel();
        $linkModel = new ProdutoGrupoModel();
        $grupos = $model->orderBy('ordem')->orderBy('nome')->findAll();

        foreach ($grupos as &$g) {
            $g['qtd_valores']  = $valoresModel->where('grupo_id', $g['id'])->countAllResults();
            $g['qtd_produtos'] = $linkModel->where('grupo_id', $g['id'])->countAllResults();
        }

        return view('admin/grupos_opcoes/listar', [
            'titulo' => 'Grupos de opções',
            'grupos' => $grupos,
        ]);
    }

    public function criar()
    {
        return view('admin/grupos_opcoes/form', [
            'titulo' => 'Novo grupo',
            'grupo'  => null,
        ]);
    }

    public function salvar()
    {
        $regras = [
            'nome'  => 'required|min_length[2]|max_length[100]',
        ];
        if (! $this->validate($regras)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        $nome = trim((string) $this->request->getPost('nome'));
        $chave = slugify($this->request->getPost('chave') ?: $nome);
        $chave = str_replace('-', '_', $chave);

        $model = new GrupoOpcaoModel();
        $idExistente = $model->where('chave', $chave)->first();
        if ($idExistente) {
            return redirect()->back()->withInput()->with('erro', 'Já existe um grupo com essa chave. Escolha outra.');
        }

        $id = $model->insert([
            'nome'      => $nome,
            'chave'     => $chave,
            'descricao' => $this->request->getPost('descricao'),
            'ordem'     => (int) $this->request->getPost('ordem'),
            'situacao'  => (int) $this->request->getPost('situacao'),
        ], true);

        $this->salvarValores((int) $id);

        return redirect()->to('/admin/grupos-opcoes/editar/' . $id)->with('msg', 'Grupo criado.');
    }

    public function editar(int $id)
    {
        $grupo = (new GrupoOpcaoModel())->comValores($id);
        if (! $grupo) return redirect()->to('/admin/grupos-opcoes');

        return view('admin/grupos_opcoes/form', [
            'titulo' => 'Editar grupo',
            'grupo'  => $grupo,
        ]);
    }

    public function atualizar(int $id)
    {
        $model = new GrupoOpcaoModel();
        if (! $model->find($id)) return redirect()->to('/admin/grupos-opcoes');

        $regras = ['nome' => 'required|min_length[2]|max_length[100]'];
        if (! $this->validate($regras)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        $nome = trim((string) $this->request->getPost('nome'));
        $chave = slugify($this->request->getPost('chave') ?: $nome);
        $chave = str_replace('-', '_', $chave);

        $duplicado = $model->where('chave', $chave)->where('id !=', $id)->first();
        if ($duplicado) {
            return redirect()->back()->withInput()->with('erro', 'Já existe outro grupo com essa chave.');
        }

        $model->update($id, [
            'nome'      => $nome,
            'chave'     => $chave,
            'descricao' => $this->request->getPost('descricao'),
            'ordem'     => (int) $this->request->getPost('ordem'),
            'situacao'  => (int) $this->request->getPost('situacao'),
        ]);

        $this->salvarValores($id);

        return redirect()->to('/admin/grupos-opcoes/editar/' . $id)->with('msg', 'Grupo atualizado. Produtos vinculados refletem a alteração.');
    }

    public function excluir(int $id)
    {
        $linkModel = new ProdutoGrupoModel();
        $emUso = $linkModel->where('grupo_id', $id)->countAllResults();
        if ($emUso > 0) {
            return redirect()->to('/admin/grupos-opcoes')
                ->with('erro', "Este grupo está vinculado a {$emUso} produto(s). Desvincule antes de excluir, ou desative-o.");
        }
        (new GrupoOpcaoModel())->delete($id);
        return redirect()->to('/admin/grupos-opcoes')->with('msg', 'Grupo removido.');
    }

    private function salvarValores(int $grupoId): void
    {
        $valorModel = new GrupoOpcaoValorModel();
        $valores = $this->request->getPost('valores') ?? [];

        $idsAtuais = array_column($valorModel->where('grupo_id', $grupoId)->findAll(), 'id');
        $idsRecebidos = [];

        foreach (array_values($valores) as $i => $v) {
            $valor = trim($v['valor'] ?? '');
            if ($valor === '') continue;
            $preco = (float) str_replace(',', '.', (string) ($v['preco_adicional'] ?? 0));

            if (!empty($v['id'])) {
                $vid = (int) $v['id'];
                $valorModel->update($vid, [
                    'valor'           => $valor,
                    'preco_adicional' => $preco,
                    'ordem'           => $i,
                ]);
                $idsRecebidos[] = $vid;
            } else {
                $valorModel->insert([
                    'grupo_id'        => $grupoId,
                    'valor'           => $valor,
                    'preco_adicional' => $preco,
                    'ordem'           => $i,
                ]);
            }
        }

        foreach (array_diff($idsAtuais, $idsRecebidos) as $idRem) {
            $valorModel->delete($idRem);
        }
    }
}
