<?php

namespace App\Models;

use CodeIgniter\Model;

class ClienteModel extends Model
{
    protected $table         = 'clientes';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'nome', 'tipo_pessoa', 'documento', 'razao_social', 'nome_fantasia',
        'email', 'senha', 'telefone',
        'cep', 'endereco', 'numero', 'complemento', 'bairro', 'cidade', 'estado',
        'observacoes', 'situacao',
    ];

    protected $validationRules = [
        'nome'  => 'required|min_length[3]|max_length[200]',
        'email' => 'required|valid_email|max_length[200]|is_unique[clientes.email,id,{id}]',
    ];

    protected $validationMessages = [
        'email' => [
            'is_unique' => 'Este e-mail já está cadastrado.',
        ],
    ];

    public function autenticar(string $email, string $senha): ?array
    {
        $cliente = $this->where('email', $email)->where('situacao', 1)->first();
        if ($cliente && password_verify($senha, $cliente['senha'])) {
            unset($cliente['senha']);
            return $cliente;
        }
        return null;
    }

    public function buscar(string $termo): array
    {
        $termo = trim($termo);
        if ($termo === '') return $this->orderBy('nome')->findAll(20);

        return $this
            ->groupStart()
                ->like('nome', $termo)
                ->orLike('razao_social', $termo)
                ->orLike('nome_fantasia', $termo)
                ->orLike('documento', $termo)
                ->orLike('email', $termo)
                ->orLike('telefone', $termo)
            ->groupEnd()
            ->orderBy('nome')
            ->findAll(20);
    }
}
