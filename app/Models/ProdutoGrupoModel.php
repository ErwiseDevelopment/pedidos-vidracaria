<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutoGrupoModel extends Model
{
    protected $table         = 'produto_grupo';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = ['produto_id', 'grupo_id', 'obrigatorio', 'valores_override', 'ordem'];

    public function gruposDoProduto(int $produtoId): array
    {
        return $this->select('produto_grupo.*, grupos_opcoes.nome, grupos_opcoes.chave, grupos_opcoes.descricao')
            ->join('grupos_opcoes', 'grupos_opcoes.id = produto_grupo.grupo_id')
            ->where('produto_grupo.produto_id', $produtoId)
            ->where('grupos_opcoes.situacao', 1)
            ->orderBy('produto_grupo.ordem')
            ->findAll();
    }

    public function idsDoProduto(int $produtoId): array
    {
        return array_column($this->where('produto_id', $produtoId)->findAll(), 'grupo_id');
    }

    /**
     * Retorna mapa [grupo_id => override JSON decodado].
     * Vazio = sem override (usa valores centrais).
     */
    public function overridesDoProduto(int $produtoId): array
    {
        $rows = $this->where('produto_id', $produtoId)
            ->where('valores_override IS NOT NULL', null, false)
            ->findAll();
        $out = [];
        foreach ($rows as $r) {
            $decoded = json_decode($r['valores_override'] ?? '', true);
            if (is_array($decoded) && !empty($decoded)) {
                $out[(int) $r['grupo_id']] = $decoded;
            }
        }
        return $out;
    }

    /**
     * Sincroniza vinculação. $overrides é mapa [grupo_id => array de valores].
     */
    public function sincronizar(int $produtoId, array $gruposIds, array $overrides = []): void
    {
        $this->where('produto_id', $produtoId)->delete();
        foreach (array_values($gruposIds) as $i => $grupoId) {
            $gid = (int) $grupoId;
            $override = $overrides[$gid] ?? null;
            $this->insert([
                'produto_id'       => $produtoId,
                'grupo_id'         => $gid,
                'obrigatorio'      => 1,
                'valores_override' => $override ? json_encode($override, JSON_UNESCAPED_UNICODE) : null,
                'ordem'            => $i,
            ]);
        }
    }
}
