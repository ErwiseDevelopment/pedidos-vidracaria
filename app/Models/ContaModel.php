<?php

namespace App\Models;

use CodeIgniter\Model;

class ContaModel extends Model
{
    protected $table         = 'contas';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'tipo', 'descricao', 'pedido_id', 'categoria',
        'valor', 'vencimento', 'pago_em', 'forma_pagamento', 'observacoes',
    ];

    public function listarFiltrado(?string $tipo = null, ?string $situacao = null, ?string $mes = null): array
    {
        $b = $this->orderBy('vencimento', 'ASC')->orderBy('id', 'DESC');

        if ($tipo) $b = $b->where('tipo', $tipo);

        if ($situacao === 'pago')      $b = $b->where('pago_em IS NOT NULL', null, false);
        elseif ($situacao === 'pendente') $b = $b->where('pago_em IS NULL', null, false);
        elseif ($situacao === 'vencidas') {
            $b = $b->where('pago_em IS NULL', null, false)
                   ->where('vencimento <', date('Y-m-d'));
        }

        if ($mes) {
            // formato YYYY-MM
            $ini = $mes . '-01';
            $fim = date('Y-m-t', strtotime($ini));
            $b = $b->where('vencimento >=', $ini)->where('vencimento <=', $fim);
        }

        return $b->findAll();
    }

    public function totaisPorTipo(?string $mes = null): array
    {
        $base = $this->builder();
        if ($mes) {
            $ini = $mes . '-01';
            $fim = date('Y-m-t', strtotime($ini));
            $base->where('vencimento >=', $ini)->where('vencimento <=', $fim);
        }

        $totais = ['receber' => 0, 'pago_receber' => 0, 'pagar' => 0, 'pago_pagar' => 0];

        $rows = (clone $base)->select('tipo, SUM(valor) as total')
            ->where('pago_em IS NULL', null, false)
            ->groupBy('tipo')->get()->getResultArray();
        foreach ($rows as $r) $totais[$r['tipo']] = (float) $r['total'];

        $rows = (clone $base)->select('tipo, SUM(valor) as total')
            ->where('pago_em IS NOT NULL', null, false)
            ->groupBy('tipo')->get()->getResultArray();
        foreach ($rows as $r) $totais['pago_' . $r['tipo']] = (float) $r['total'];

        return $totais;
    }

    public function vencidasNaoPagas(): int
    {
        return $this
            ->where('pago_em IS NULL', null, false)
            ->where('vencimento <', date('Y-m-d'))
            ->countAllResults();
    }
}
