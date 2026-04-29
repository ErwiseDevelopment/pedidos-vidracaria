<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UsuarioModel;

class Auth extends BaseController
{
    public function login()
    {
        if (logado_admin()) return redirect()->to('/admin');

        return view('admin/auth/login', ['titulo' => 'Login']);
    }

    public function autenticar()
    {
        $email = (string) $this->request->getPost('email');
        $senha = (string) $this->request->getPost('senha');

        if (! $email || ! $senha) {
            return redirect()->back()->with('erro', 'Informe e-mail e senha.');
        }

        $throttler = service('throttler');
        $chaveIp    = 'login_admin_ip_' . md5($this->request->getIPAddress());
        $chaveEmail = 'login_admin_email_' . md5(strtolower($email));

        if ($throttler->check($chaveIp, 10, MINUTE) === false
            || $throttler->check($chaveEmail, 5, MINUTE) === false) {
            return redirect()->back()->with('erro', 'Muitas tentativas. Aguarde alguns segundos antes de tentar novamente.');
        }

        $usuario = (new UsuarioModel())->autenticar($email, $senha);
        if (! $usuario) {
            log_message('warning', '[auth] Falha de login admin para "{email}" de {ip}', [
                'email' => $email, 'ip' => $this->request->getIPAddress(),
            ]);
            return redirect()->back()->with('erro', 'Credenciais inválidas.');
        }

        $this->session->regenerate();
        $this->session->set([
            'admin_id'   => $usuario['id'],
            'admin_nome' => $usuario['nome'],
        ]);

        return redirect()->to('/admin');
    }

    public function sair()
    {
        $this->session->remove(['admin_id', 'admin_nome']);
        return redirect()->to('/admin/login')->with('msg', 'Sessão encerrada.');
    }
}
