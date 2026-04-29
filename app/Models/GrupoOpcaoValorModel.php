<?php

namespace App\Models;

use CodeIgniter\Model;

class GrupoOpcaoValorModel extends Model
{
    protected $table         = 'grupo_opcao_valores';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = ['grupo_id', 'valor', 'preco_adicional', 'ordem'];

    protected $validationRules = [
        'grupo_id' => 'required|integer',
        'valor'    => 'required|max_length[150]',
    ];
}
