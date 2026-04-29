<?php

namespace App\Models;

use CodeIgniter\Model;

class OrcamentoItemModel extends Model
{
    protected $table         = 'orcamento_itens';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'orcamento_id', 'produto_id', 'produto_nome', 'quantidade',
        'largura', 'altura', 'lado_b', 'lado_c',
        'opcoes', 'observacoes', 'preco_unitario', 'preco_total', 'desconto_valor', 'aprovado',
    ];
}
