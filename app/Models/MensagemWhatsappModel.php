<?php

namespace App\Models;

use CodeIgniter\Model;

class MensagemWhatsappModel extends Model
{
    protected $table         = 'mensagens_whatsapp';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $updatedField  = '';
    protected $allowedFields = [
        'destinatario', 'destinatario_nome', 'destino', 'texto', 'origem', 'gatilho',
        'referencia_tipo', 'referencia_id', 'usuario_id',
        'status', 'resposta_api', 'enviada_em',
    ];

    public function recentes(int $limit = 100): array
    {
        return $this->orderBy('id', 'DESC')->findAll($limit);
    }

    public function jaEnviada(string $gatilho, string $tipo, int $id): bool
    {
        return (bool) $this->where('gatilho', $gatilho)
                           ->where('referencia_tipo', $tipo)
                           ->where('referencia_id', $id)
                           ->where('status', 'enviada')
                           ->first();
    }
}
