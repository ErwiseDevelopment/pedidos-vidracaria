<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoriaModel;

class Categorias extends BaseController
{
    public function index()
    {
        return view('admin/categorias/listar', [
            'titulo'     => 'Categorias',
            'categorias' => (new CategoriaModel())->orderBy('ordem')->orderBy('nome')->findAll(),
        ]);
    }

    public function criar()
    {
        return view('admin/categorias/form', ['titulo' => 'Nova Categoria', 'categoria' => null]);
    }

    public function salvar()
    {
        $nome = trim((string) $this->request->getPost('nome'));
        $slug = $this->slugUnico(slugify($this->request->getPost('slug') ?: $nome));

        $regras = [
            'nome' => 'required|min_length[2]|max_length[150]',
        ];
        if (! $this->validate($regras)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        $model = new CategoriaModel();
        $model->skipValidation(true);
        $model->insert([
            'nome'     => $nome,
            'slug'     => $slug,
            'ordem'    => (int) $this->request->getPost('ordem'),
            'situacao' => (int) $this->request->getPost('situacao'),
        ]);

        return redirect()->to('/admin/categorias')->with('msg', 'Categoria cadastrada.');
    }

    public function editar(int $id)
    {
        $categoria = (new CategoriaModel())->find($id);
        if (! $categoria) return redirect()->to('/admin/categorias');
        return view('admin/categorias/form', ['titulo' => 'Editar Categoria', 'categoria' => $categoria]);
    }

    public function atualizar(int $id)
    {
        $model = new CategoriaModel();
        if (! $model->find($id)) return redirect()->to('/admin/categorias');

        $nome = trim((string) $this->request->getPost('nome'));
        $slug = $this->slugUnico(slugify($this->request->getPost('slug') ?: $nome), $id);

        $regras = ['nome' => 'required|min_length[2]|max_length[150]'];
        if (! $this->validate($regras)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        $model->skipValidation(true);
        $model->update($id, [
            'nome'     => $nome,
            'slug'     => $slug,
            'ordem'    => (int) $this->request->getPost('ordem'),
            'situacao' => (int) $this->request->getPost('situacao'),
        ]);

        return redirect()->to('/admin/categorias')->with('msg', 'Categoria atualizada.');
    }

    public function excluir(int $id)
    {
        (new CategoriaModel())->delete($id);
        return redirect()->to('/admin/categorias')->with('msg', 'Categoria removida.');
    }

    private function slugUnico(string $slug, ?int $idAtual = null): string
    {
        $base = $slug ?: 'categoria';
        $tentativa = $base;
        $i = 2;
        $model = new CategoriaModel();
        while (true) {
            $b = $model->where('slug', $tentativa);
            if ($idAtual) $b = $b->where('id !=', $idAtual);
            if ($b->countAllResults() === 0) return $tentativa;
            $tentativa = $base . '-' . $i++;
            if ($i > 50) return $tentativa . '-' . time();
        }
    }
}
