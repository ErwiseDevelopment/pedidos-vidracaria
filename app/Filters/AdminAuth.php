<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminAuth implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $caminho = trim($request->getUri()->getPath(), '/');
        $caminho = preg_replace('#^index\.php/#', '', $caminho);
        if (in_array($caminho, ['admin/login', 'admin/sair'], true)) return;

        if (! session()->get('admin_id')) {
            session()->setFlashdata('erro', 'Faça login para acessar o painel.');
            return redirect()->to('/admin/login');
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
