<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminApenas implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (! session()->get('admin_id')) {
            return redirect()->to('/admin/login');
        }

        $usuario = (new \App\Models\UsuarioModel())->find(session()->get('admin_id'));
        $tipo    = $usuario['tipo'] ?? 'admin';

        if ($tipo !== 'admin') {
            session()->setFlashdata('erro', 'Acesso restrito a administradores.');
            return redirect()->to('/admin');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
