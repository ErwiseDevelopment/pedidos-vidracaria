<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoriaModel extends Model
{
    protected $table         = 'categorias';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = ['nome', 'slug', 'ordem', 'situacao'];

    protected $validationRules = [
        'nome' => 'required|min_length[2]|max_length[150]',
        'slug' => 'required|alpha_dash|max_length[160]|is_unique[categorias.slug,id,{id}]',
    ];

    public function ativas(): array
    {
        return $this->where('situacao', 1)->orderBy('ordem', 'ASC')->orderBy('nome', 'ASC')->findAll();
    }
}
