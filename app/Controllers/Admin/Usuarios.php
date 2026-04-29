<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;

class Usuarios extends BaseController
{
    public function index()
    {
        return view('admin/usuarios/listar', [
            'titulo'   => 'Usuários',
            'usuarios' => (new UsuarioModel())->orderBy('nome')->findAll(),
        ]);
    }

    public function criar()
    {
        return view('admin/usuarios/form', ['titulo' => 'Novo Usuário', 'usuario' => null]);
    }

    public function salvar()
    {
        $regras = [
            'nome'  => 'required|min_length[3]|max_length[200]',
            'email' => 'required|valid_email|max_length[200]|is_unique[usuarios.email]',
            'senha' => 'required|min_length[6]',
            'tipo'  => 'required|in_list[admin,vidraceiro]',
        ];

        if (! $this->validate($regras)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        (new UsuarioModel())->insert([
            'nome'                => $this->request->getPost('nome'),
            'email'               => $this->request->getPost('email'),
            'senha'               => password_hash($this->request->getPost('senha'), PASSWORD_DEFAULT),
            'tipo'                => $this->request->getPost('tipo'),
            'whatsapp'            => $this->request->getPost('whatsapp'),
            'recebe_notificacoes' => $this->request->getPost('recebe_notificacoes') ? 1 : 0,
            'situacao'            => (int) $this->request->getPost('situacao'),
        ]);

        return redirect()->to('/admin/usuarios')->with('msg', 'Usuário cadastrado.');
    }

    public function editar(int $id)
    {
        $usuario = (new UsuarioModel())->find($id);
        if (! $usuario) return redirect()->to('/admin/usuarios')->with('erro', 'Usuário não encontrado.');
        return view('admin/usuarios/form', ['titulo' => 'Editar Usuário', 'usuario' => $usuario]);
    }

    public function atualizar(int $id)
    {
        $model = new UsuarioModel();
        if (! $model->find($id)) return redirect()->to('/admin/usuarios');

        $regras = [
            'nome'  => 'required|min_length[3]|max_length[200]',
            'email' => "required|valid_email|max_length[200]|is_unique[usuarios.email,id,{$id}]",
            'tipo'  => 'required|in_list[admin,vidraceiro]',
        ];

        if (! $this->validate($regras)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        $dados = [
            'nome'                => $this->request->getPost('nome'),
            'email'               => $this->request->getPost('email'),
            'tipo'                => $this->request->getPost('tipo'),
            'whatsapp'            => $this->request->getPost('whatsapp'),
            'recebe_notificacoes' => $this->request->getPost('recebe_notificacoes') ? 1 : 0,
            'situacao'            => (int) $this->request->getPost('situacao'),
        ];

        $senha = $this->request->getPost('senha');
        if ($senha !== '' && $senha !== null) {
            $dados['senha'] = password_hash($senha, PASSWORD_DEFAULT);
        }

        $model->update($id, $dados);
        return redirect()->to('/admin/usuarios')->with('msg', 'Usuário atualizado.');
    }

    public function excluir(int $id)
    {
        if ($id === (int) session()->get('admin_id')) {
            return redirect()->to('/admin/usuarios')->with('erro', 'Você não pode excluir o próprio usuário.');
        }
        (new UsuarioModel())->delete($id);
        return redirect()->to('/admin/usuarios')->with('msg', 'Usuário removido.');
    }
}
