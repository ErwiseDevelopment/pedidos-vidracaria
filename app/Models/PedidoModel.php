<?php

namespace App\Models;

use CodeIgniter\Model;

class PedidoModel extends Model
{
    protected $table         = 'pedidos';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'codigo', 'orcamento_id', 'cliente_id', 'usuario_id',
        'nome', 'tipo_pessoa', 'documento', 'razao_social', 'nome_fantasia', 'email', 'telefone',
        'instalacao_cep', 'instalacao_endereco', 'instalacao_numero', 'instalacao_complemento',
        'instalacao_bairro', 'instalacao_cidade', 'instalacao_estado',
        'instalacao_prevista', 'instalacao_confirmada_em', 'observacoes',
        'forma_pagamento', 'valor_total', 'percentual_entrada', 'valor_entrada', 'valor_saldo',
        'entrada_paga_em', 'saldo_pago_em',
        'status',
    ];

    public static function gerarCodigo(): string
    {
        return 'PED' . date('Ymd') . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
    }

    public function listarFiltrado(?string $status = null): array
    {
        $b = $this->orderBy('id', 'DESC');
        if ($status) $b = $b->where('status', $status);
        return $b->findAll();
    }

    public function porCliente(int $clienteId): array
    {
        return $this->where('cliente_id', $clienteId)->orderBy('id', 'DESC')->findAll();
    }

    public function comItens(int $id): ?array
    {
        $pedido = $this->find($id);
        if (! $pedido) return null;
        $pedido['itens'] = (new PedidoItemModel())->where('pedido_id', $id)->findAll();
        foreach ($pedido['itens'] as &$it) $it['opcoes'] = json_decode($it['opcoes'] ?? '[]', true) ?? [];
        $pedido['parcelas'] = (new ContaModel())
            ->where('pedido_id', $id)
            ->orderBy('vencimento', 'ASC')
            ->orderBy('id', 'ASC')
            ->findAll();
        return $pedido;
    }
}
