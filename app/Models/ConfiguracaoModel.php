<?php

namespace App\Models;

use CodeIgniter\Model;

class ConfiguracaoModel extends Model
{
    protected $table         = 'configuracoes';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $useSoftDeletes = false;
    protected $createdField  = '';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = ['chave', 'valor'];

    public function todas(): array
    {
        $rows = $this->findAll();
        $out = [];
        foreach ($rows as $r) $out[$r['chave']] = $r['valor'];
        return $out;
    }

    public function obter(string $chave, ?string $padrao = null): ?string
    {
        $r = $this->where('chave', $chave)->first();
        return $r ? $r['valor'] : $padrao;
    }

    public function definir(string $chave, ?string $valor): void
    {
        $existe = $this->where('chave', $chave)->first();
        if ($existe) {
            $this->update($existe['id'], ['valor' => $valor]);
        } else {
            $this->insert(['chave' => $chave, 'valor' => $valor]);
        }
    }
}
