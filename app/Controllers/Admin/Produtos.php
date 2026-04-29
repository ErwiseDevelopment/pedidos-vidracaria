<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Libraries\TemplatesProduto;
use App\Models\CategoriaModel;
use App\Models\GrupoOpcaoModel;
use App\Models\ProdutoGrupoModel;
use App\Models\ProdutoModel;

class Produtos extends BaseController
{
    private const PASTA_UPLOAD = FCPATH . 'uploads/';

    public function index()
    {
        $produtos = (new ProdutoModel())->orderBy('id', 'DESC')->findAll();
        $cats = array_column((new CategoriaModel())->findAll(), 'nome', 'id');
        return view('admin/produtos/listar', [
            'titulo' => 'Produtos', 'produtos' => $produtos, 'categorias' => $cats,
        ]);
    }

    public function modelos()
    {
        return view('admin/produtos/modelos', [
            'titulo'  => 'Modelos prontos',
            'modelos' => TemplatesProduto::modelos(),
        ]);
    }

    public function criar()
    {
        $modeloChave = $this->request->getGet('modelo');
        $produto = null;
        $gruposVinculados = [];

        if ($modeloChave) {
            $tpl = TemplatesProduto::montar((string) $modeloChave);
            if ($tpl) {
                $produto = $tpl['produto'];
                $chaves = $tpl['grupos_chaves'] ?? [];
                if ($chaves) {
                    $gruposVinculados = array_column(
                        (new GrupoOpcaoModel())->whereIn('chave', $chaves)->findAll(),
                        'id'
                    );
                }
            }
        }

        return view('admin/produtos/form', [
            'titulo'             => $modeloChave ? 'Novo produto (a partir de modelo)' : 'Novo Produto',
            'produto'            => $produto,
            'categorias'         => (new CategoriaModel())->orderBy('nome')->findAll(),
            'gruposDisponiveis'  => (new GrupoOpcaoModel())->todosComValores(),
            'gruposVinculados'   => $gruposVinculados,
            'overrides'          => [],
        ]);
    }

    public function salvar()
    {
        $regras = [
            'nome'    => 'required|min_length[2]|max_length[200]',
            'unidade' => 'required|in_list[un,m2,m2_l,m2_u,ml]',
        ];
        $arquivoEnviado = $this->request->getFile('imagem');
        if ($arquivoEnviado && $arquivoEnviado->isValid()) {
            $regras['imagem'] = 'max_size[imagem,10240]|is_image[imagem]';
        }

        if (! $this->validate($regras)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        $produtoModel = new ProdutoModel();
        $produtoModel->skipValidation(true);

        $nome = trim((string) $this->request->getPost('nome'));
        $slug = $this->slugUnico(slugify($this->request->getPost('slug') ?: $nome));

        $imagem = $this->processarUpload('imagem');

        $id = $produtoModel->insert([
            'categoria_id' => (int) $this->request->getPost('categoria_id') ?: null,
            'nome'         => $nome,
            'slug'         => $slug,
            'descricao'    => $this->request->getPost('descricao'),
            'preco_base'   => (float) str_replace(',', '.', (string) $this->request->getPost('preco_base')),
            'unidade'      => $this->request->getPost('unidade'),
            'imagem'       => $imagem,
            'destaque'     => (int) $this->request->getPost('destaque'),
            'situacao'     => (int) $this->request->getPost('situacao'),
        ], true);

        if (! $id) {
            log_message('error', 'Falha ao inserir produto: ' . print_r($produtoModel->errors(), true));
            return redirect()->back()->withInput()->with('errores', $produtoModel->errors() ?: ['Não foi possível salvar o produto.']);
        }

        $this->salvarGrupos((int) $id);

        return redirect()->to('/admin/produtos/editar/' . $id)->with('msg', 'Produto cadastrado.');
    }

    public function editar(int $id)
    {
        $produto = (new ProdutoModel())->find($id);
        if (! $produto) return redirect()->to('/admin/produtos');

        $linkModel = new ProdutoGrupoModel();

        return view('admin/produtos/form', [
            'titulo'             => 'Editar Produto',
            'produto'            => $produto,
            'categorias'         => (new CategoriaModel())->orderBy('nome')->findAll(),
            'gruposDisponiveis'  => (new GrupoOpcaoModel())->todosComValores(),
            'gruposVinculados'   => $linkModel->idsDoProduto($id),
            'overrides'          => $linkModel->overridesDoProduto($id),
        ]);
    }

    public function atualizar(int $id)
    {
        $model = new ProdutoModel();
        $produto = $model->find($id);
        if (! $produto) return redirect()->to('/admin/produtos');

        $regras = [
            'nome'    => 'required|min_length[2]|max_length[200]',
            'unidade' => 'required|in_list[un,m2,m2_l,m2_u,ml]',
        ];
        $arquivoEnviado = $this->request->getFile('imagem');
        if ($arquivoEnviado && $arquivoEnviado->isValid()) {
            $regras['imagem'] = 'max_size[imagem,10240]|is_image[imagem]';
        }

        if (! $this->validate($regras)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        $model->skipValidation(true);

        $nome = trim((string) $this->request->getPost('nome'));
        $slug = $this->slugUnico(slugify($this->request->getPost('slug') ?: $nome), $id);

        $dados = [
            'categoria_id' => (int) $this->request->getPost('categoria_id') ?: null,
            'nome'         => $nome,
            'slug'         => $slug,
            'descricao'    => $this->request->getPost('descricao'),
            'preco_base'   => (float) str_replace(',', '.', (string) $this->request->getPost('preco_base')),
            'unidade'      => $this->request->getPost('unidade'),
            'destaque'     => (int) $this->request->getPost('destaque'),
            'situacao'     => (int) $this->request->getPost('situacao'),
        ];

        $imagem = $this->processarUpload('imagem');
        if ($imagem) {
            if (!empty($produto['imagem']) && is_file(self::PASTA_UPLOAD . $produto['imagem'])) {
                @unlink(self::PASTA_UPLOAD . $produto['imagem']);
            }
            $dados['imagem'] = $imagem;
        }

        $sucesso = $model->update($id, $dados);
        if (! $sucesso) {
            log_message('error', 'Falha ao atualizar produto ' . $id . ': ' . print_r($model->errors(), true));
            return redirect()->back()->withInput()->with('errores', $model->errors() ?: ['Não foi possível atualizar o produto.']);
        }

        $this->salvarGrupos($id);

        return redirect()->to('/admin/produtos/editar/' . $id)->with('msg', 'Produto atualizado.');
    }

    public function excluir(int $id)
    {
        $produto = (new ProdutoModel())->find($id);
        if ($produto) {
            if (!empty($produto['imagem']) && is_file(self::PASTA_UPLOAD . $produto['imagem'])) {
                @unlink(self::PASTA_UPLOAD . $produto['imagem']);
            }
            (new ProdutoModel())->delete($id);
        }
        return redirect()->to('/admin/produtos')->with('msg', 'Produto removido.');
    }

    private function processarUpload(string $campo): ?string
    {
        $arquivo = $this->request->getFile($campo);
        if (! $arquivo || ! $arquivo->isValid() || $arquivo->hasMoved()) return null;

        if (! is_dir(self::PASTA_UPLOAD)) mkdir(self::PASTA_UPLOAD, 0775, true);

        $novo = $arquivo->getRandomName();
        $arquivo->move(self::PASTA_UPLOAD, $novo);
        return $novo;
    }

    /**
     * Garante slug único. Se já existir, sufixa -2, -3 etc.
     * $idAtual ignora o próprio registro durante update.
     */
    private function slugUnico(string $slug, ?int $idAtual = null): string
    {
        $base = $slug ?: 'produto';
        $tentativa = $base;
        $i = 2;
        $model = new ProdutoModel();
        while (true) {
            $b = $model->where('slug', $tentativa);
            if ($idAtual) $b = $b->where('id !=', $idAtual);
            if ($b->countAllResults() === 0) return $tentativa;
            $tentativa = $base . '-' . $i++;
            if ($i > 50) return $tentativa . '-' . time();
        }
    }

    private function salvarGrupos(int $produtoId): void
    {
        $gruposIds = array_map('intval', (array) $this->request->getPost('grupos'));
        $overrideRaw = (array) $this->request->getPost('override_valores');
        $overrideAtivo = (array) $this->request->getPost('override_ativo');

        $overrides = [];
        foreach ($gruposIds as $gid) {
            if (empty($overrideAtivo[$gid])) continue;
            $valores = $overrideRaw[$gid] ?? [];
            $limpo = [];
            foreach ($valores as $v) {
                $valor = trim((string) ($v['valor'] ?? ''));
                if ($valor === '') continue;
                $limpo[] = [
                    'valor'           => $valor,
                    'preco_adicional' => (float) str_replace(',', '.', (string) ($v['preco_adicional'] ?? 0)),
                ];
            }
            if ($limpo) $overrides[$gid] = $limpo;
        }

        (new ProdutoGrupoModel())->sincronizar($produtoId, $gruposIds, $overrides);
    }
}
