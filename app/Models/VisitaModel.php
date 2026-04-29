<?php

namespace App\Models;

use CodeIgniter\Model;

class VisitaModel extends Model
{
    protected $table         = 'visitas';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'codigo', 'cliente_id',
        'nome', 'email', 'telefone', 'documento',
        'cep', 'endereco', 'numero', 'complemento', 'bairro', 'cidade', 'estado',
        'data_sugerida', 'periodo', 'descricao',
        'status', 'data_confirmada', 'periodo_confirmado', 'observacoes_admin',
        'orcamento_id', 'usuario_id',
        'medidas', 'fotos', 'cliente_confirmou_em', 'cliente_confirmou_nome', 'realizada_em',
    ];

    public static function gerarCodigo(): string
    {
        return 'VIS' . date('Ymd') . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
    }

    public function listarFiltrado(?string $status = null, ?int $usuarioId = null): array
    {
        $b = $this->orderBy('data_sugerida', 'ASC')->orderBy('id', 'DESC');
        if ($status)    $b = $b->where('status', $status);
        if ($usuarioId) $b = $b->where('usuario_id', $usuarioId);
        return $b->findAll();
    }

    public function doDia(string $data, ?int $usuarioId = null): array
    {
        $b = $this->where('data_confirmada', $data)
                  ->orWhere('data_sugerida', $data);
        if ($usuarioId) $b = $b->where('usuario_id', $usuarioId);
        return $b->orderBy('periodo_confirmado', 'ASC')
                 ->orderBy('periodo', 'ASC')
                 ->findAll();
    }
}
