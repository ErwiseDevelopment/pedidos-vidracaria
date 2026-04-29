<?php

namespace App\Models;

use CodeIgniter\Model;

class PedidoItemModel extends Model
{
    protected $table         = 'pedido_itens';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'pedido_id', 'orcamento_item_id', 'produto_id', 'produto_nome', 'quantidade',
        'largura', 'altura', 'lado_b', 'lado_c',
        'opcoes', 'observacoes', 'preco_unitario', 'preco_total',
    ];
}
