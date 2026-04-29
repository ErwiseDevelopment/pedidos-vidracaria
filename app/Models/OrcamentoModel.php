<?php

namespace App\Models;

use CodeIgniter\Model;

class OrcamentoModel extends Model
{
    protected $table         = 'orcamentos';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'cliente_id', 'codigo',
        'nome', 'tipo_pessoa', 'documento', 'razao_social', 'nome_fantasia',
        'email', 'telefone',
        'cep', 'endereco', 'numero', 'complemento', 'bairro', 'cidade', 'estado',
        'observacoes', 'valor_estimado', 'valor_final', 'resposta_admin',
        'formas_pagamento', 'parcelas_max', 'forma_pagamento_escolhida', 'desconto_valor', 'desconto_percentual', 'entrega_prevista',
        'status',
    ];

    protected $validationRules = [
        'nome'     => 'required|min_length[3]|max_length[200]',
        'email'    => 'required|valid_email|max_length[200]',
        'telefone' => 'required|max_length[30]',
    ];

    public static function gerarCodigo(): string
    {
        return 'ORC' . date('Ymd') . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
    }

    public function porCliente(int $clienteId): array
    {
        return $this->where('cliente_id', $clienteId)->orderBy('id', 'DESC')->findAll();
    }

    public function comItens(int $id): ?array
    {
        $orc = $this->find($id);
        if (! $orc) return null;
        $orc['itens'] = (new OrcamentoItemModel())->where('orcamento_id', $id)->findAll();
        return $orc;
    }

    public function listarFiltrado(?string $status = null): array
    {
        $b = $this->orderBy('id', 'DESC');
        if ($status) $b = $b->where('status', $status);
        return $b->findAll();
    }
}
