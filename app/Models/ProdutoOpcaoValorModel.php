<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutoOpcaoValorModel extends Model
{
    protected $table         = 'produto_opcao_valores';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = ['opcao_id', 'valor', 'preco_adicional', 'ordem'];

    protected $validationRules = [
        'opcao_id' => 'required|integer',
        'valor'    => 'required|max_length[150]',
    ];
}
