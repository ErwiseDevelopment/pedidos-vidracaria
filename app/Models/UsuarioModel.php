<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table         = 'usuarios';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = ['nome', 'email', 'senha', 'tipo', 'situacao', 'whatsapp', 'recebe_notificacoes'];

    protected $validationRules = [
        'nome'  => 'required|min_length[3]|max_length[200]',
        'email' => 'required|valid_email|max_length[200]|is_unique[usuarios.email,id,{id}]',
        'tipo'  => 'in_list[admin,vidraceiro]',
    ];

    protected $validationMessages = [
        'email' => [
            'is_unique' => 'Este e-mail já está cadastrado.',
        ],
    ];

    public function autenticar(string $email, string $senha): ?array
    {
        $usuario = $this->where('email', $email)->where('situacao', 1)->first();
        if ($usuario && password_verify($senha, $usuario['senha'])) {
            unset($usuario['senha']);
            return $usuario;
        }
        return null;
    }
}
