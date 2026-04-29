<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutoOpcaoModel extends Model
{
    protected $table         = 'produto_opcoes';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = ['produto_id', 'nome', 'tipo', 'obrigatorio', 'ordem'];

    protected $validationRules = [
        'produto_id' => 'required|integer',
        'nome'       => 'required|max_length[100]',
        'tipo'       => 'required|in_list[select,numero,texto,dimensao]',
    ];
}
