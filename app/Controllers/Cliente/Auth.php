<?php

namespace App\Controllers\Cliente;

use App\Controllers\BaseController;
use App\Models\ClienteModel;

class Auth extends BaseController
{
    public function login()
    {
        if (logado_cliente()) return redirect()->to('/cliente/orcamentos');
        return view('cliente/auth/login', ['titulo' => 'Entrar']);
    }

    public function autenticar()
    {
        $email = (string) $this->request->getPost('email');
        $senha = (string) $this->request->getPost('senha');

        if (! $email || ! $senha) {
            return redirect()->back()->with('erro', 'Informe e-mail e senha.');
        }

        $throttler = service('throttler');
        $chaveIp    = 'login_cliente_ip_' . md5($this->request->getIPAddress());
        $chaveEmail = 'login_cliente_email_' . md5(strtolower($email));

        if ($throttler->check($chaveIp, 10, MINUTE) === false
            || $throttler->check($chaveEmail, 5, MINUTE) === false) {
            return redirect()->back()->with('erro', 'Muitas tentativas. Aguarde alguns segundos antes de tentar novamente.');
        }

        $cliente = (new ClienteModel())->autenticar($email, $senha);
        if (! $cliente) {
            log_message('warning', '[auth] Falha de login cliente para "{email}" de {ip}', [
                'email' => $email, 'ip' => $this->request->getIPAddress(),
            ]);
            return redirect()->back()->with('erro', 'E-mail ou senha incorretos.');
        }

        $this->session->regenerate();
        $this->session->set([
            'cliente_id'   => $cliente['id'],
            'cliente_nome' => $cliente['nome'],
        ]);

        $destino = $this->session->get('redirect_apos_login') ?? '/cliente';
        $this->session->remove('redirect_apos_login');
        return redirect()->to($destino);
    }

    public function cadastro()
    {
        if (logado_cliente()) return redirect()->to('/cliente/orcamentos');
        return view('cliente/auth/cadastro', ['titulo' => 'Cadastro']);
    }

    public function salvarCadastro()
    {
        $regras = [
            'nome'          => 'required|min_length[3]|max_length[200]',
            'email'         => 'required|valid_email|max_length[200]|is_unique[clientes.email]',
            'senha'         => 'required|min_length[6]',
            'telefone'      => 'required|max_length[30]',
            'consentimento' => 'required',
        ];
        $msgs = [
            'consentimento' => ['required' => 'É necessário aceitar a Política de Privacidade.'],
        ];

        if (! $this->validate($regras, $msgs)) {
            return redirect()->back()->withInput()->with('errores', $this->validator->getErrors());
        }

        $model = new ClienteModel();
        $id = $model->insert([
            'nome'          => $this->request->getPost('nome'),
            'tipo_pessoa'   => $this->request->getPost('tipo_pessoa') ?: 'fisica',
            'documento'     => $this->request->getPost('documento'),
            'razao_social'  => $this->request->getPost('razao_social'),
            'nome_fantasia' => $this->request->getPost('nome_fantasia'),
            'email'         => $this->request->getPost('email'),
            'senha'         => password_hash($this->request->getPost('senha'), PASSWORD_DEFAULT),
            'telefone'      => $this->request->getPost('telefone'),
            'cep'           => $this->request->getPost('cep'),
            'endereco'      => $this->request->getPost('endereco'),
            'numero'        => $this->request->getPost('numero'),
            'complemento'   => $this->request->getPost('complemento'),
            'bairro'        => $this->request->getPost('bairro'),
            'cidade'        => $this->request->getPost('cidade'),
            'estado'        => $this->request->getPost('estado'),
            'observacoes'   => $this->request->getPost('observacoes'),
            'situacao'      => 1,
        ], true);

        $this->session->regenerate();
        $this->session->set([
            'cliente_id'   => $id,
            'cliente_nome' => $this->request->getPost('nome'),
        ]);

        return redirect()->to('/cliente')->with('msg', 'Cadastro realizado com sucesso!');
    }

    public function sair()
    {
        $this->session->remove(['cliente_id', 'cliente_nome']);
        return redirect()->to('/')->with('msg', 'Sessão encerrada.');
    }
}
