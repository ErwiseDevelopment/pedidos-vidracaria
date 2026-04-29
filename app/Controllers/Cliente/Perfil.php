<?php

namespace App\Controllers\Cliente;

use App\Controllers\BaseController;
use App\Models\ClienteModel;

class Perfil extends BaseController
{
    public function index()
    {
        return view('cliente/perfil', [
            'titulo'  => 'Meu perfil',
            'cliente' => cliente_atual(),
        ]);
    }

    public function excluir()
    {
        $id = (int) session()->get('cliente_id');
        if (! $id) return redirect()->to('/');

        $confirma = $this->request->getPost('confirma');
        if ($confirma !== 'EXCLUIR') {
            return redirect()->back()->with('erro', 'Digite EXCLUIR para confirmar.');
        }

        $model = new ClienteModel();
        $model->update($id, [
            'nome'          => 'Cliente removido',
            'tipo_pessoa'   => 'fisica',
            'documento'     => null,
            'razao_social'  => null,
            'nome_fantasia' => null,
            'email'         => 'excluido_' . $id . '_' . time() . '@anonimizado.local',
            'senha'         => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT),
            'telefone'      => null,
            'cep'           => null,
            'endereco'      => null,
            'numero'        => null,
            'complemento'   => null,
            'bairro'        => null,
            'cidade'        => null,
            'estado'        => null,
            'observacoes'   => null,
            'situacao'      => 0,
        ]);

        $this->session->destroy();

        return redirect()->to('/')->with('msg', 'Sua conta foi excluída e seus dados pessoais foram anonimizados. Os orçamentos passados foram preservados sem identificação pessoal.');
    }
}
