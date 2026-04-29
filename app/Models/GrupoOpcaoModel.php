<?php

namespace App\Models;

use CodeIgniter\Model;

class GrupoOpcaoModel extends Model
{
    protected $table         = 'grupos_opcoes';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = ['nome', 'chave', 'descricao', 'situacao', 'ordem'];

    protected $validationRules = [
        'nome'  => 'required|min_length[2]|max_length[100]',
        'chave' => 'required|alpha_dash|max_length[60]|is_unique[grupos_opcoes.chave,id,{id}]',
    ];

    public function ativos(): array
    {
        return $this->where('situacao', 1)->orderBy('ordem')->orderBy('nome')->findAll();
    }

    public function comValores(int $id): ?array
    {
        $grupo = $this->find($id);
        if (! $grupo) return null;
        $grupo['valores'] = (new GrupoOpcaoValorModel())->where('grupo_id', $id)->orderBy('ordem')->findAll();
        return $grupo;
    }

    public function todosComValores(): array
    {
        $grupos = $this->ativos();
        $valoresModel = new GrupoOpcaoValorModel();
        foreach ($grupos as &$g) {
            $g['valores'] = $valoresModel->where('grupo_id', $g['id'])->orderBy('ordem')->findAll();
        }
        return $grupos;
    }
}
