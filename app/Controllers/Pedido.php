<?php

namespace App\Controllers;

use App\Models\PedidoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pedido extends BaseController
{
    public function ver(string $codigo)
    {
        $codigo = strtoupper(trim($codigo));
        $model = new PedidoModel();
        $pedido = $model->where('codigo', $codigo)->first();
        if (! $pedido) throw PageNotFoundException::forPageNotFound();

        $pedido = $model->comItens($pedido['id']);

        return view('site/pedido_publico', [
            'titulo'     => 'Pedido ' . $pedido['codigo'],
            'pedido'     => $pedido,
            'urlPublico' => base_url('pedido/' . $pedido['codigo']),
        ]);
    }

    public function confirmarInstalacao(string $codigo)
    {
        $codigo = strtoupper(trim($codigo));
        $model = new PedidoModel();
        $pedido = $model->where('codigo', $codigo)->first();
        if (! $pedido) return redirect()->to('/');

        if (empty($pedido['instalacao_prevista'])) {
            return redirect()->to('/pedido/' . $codigo)->with('erro', 'Aguarde a definição da data pela vidraçaria.');
        }
        if ($pedido['status'] === 'cancelado') {
            return redirect()->to('/pedido/' . $codigo)->with('erro', 'Pedido cancelado.');
        }

        $model->skipValidation(true);
        $model->update($pedido['id'], ['instalacao_confirmada_em' => date('Y-m-d H:i:s')]);

        return redirect()->to('/pedido/' . $codigo)->with('msg', 'Data de instalação confirmada. Até lá!');
    }
}
