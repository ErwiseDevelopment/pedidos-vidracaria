<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdutoModel extends Model
{
    protected $table         = 'produtos';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;

    protected $allowedFields = [
        'categoria_id', 'nome', 'slug', 'descricao', 'preco_base',
        'unidade', 'imagem', 'destaque', 'situacao',
    ];

    protected $validationRules = [
        'nome'       => 'required|min_length[2]|max_length[200]',
        'slug'       => 'required|alpha_dash|max_length[220]|is_unique[produtos.slug,id,{id}]',
        'preco_base' => 'permit_empty|decimal',
        'unidade'    => 'required|in_list[un,m2,m2_l,m2_u,ml]',
    ];

    public function ativos(): array
    {
        return $this->where('situacao', 1)->orderBy('nome', 'ASC')->findAll();
    }

    public function destaques(int $limit = 8): array
    {
        return $this->where('situacao', 1)->where('destaque', 1)->orderBy('id', 'DESC')->findAll($limit);
    }

    public function porCategoria(int $categoriaId): array
    {
        return $this->where('situacao', 1)->where('categoria_id', $categoriaId)->orderBy('nome', 'ASC')->findAll();
    }

    public function buscar(string $termo): array
    {
        return $this->where('situacao', 1)
            ->groupStart()->like('nome', $termo)->orLike('descricao', $termo)->groupEnd()
            ->findAll();
    }

    /**
     * Retorna o produto com TODAS as opções resolvidas:
     *   - opções específicas do produto (produto_opcoes)
     *   - grupos vinculados (produto_grupo → grupos_opcoes)
     *
     * IDs ficam prefixados ('p' = produto-específico, 'g' = grupo) pra evitar colisão.
     */
    public function comOpcoes(int $id): ?array
    {
        $produto = $this->find($id);
        if (! $produto) return null;

        $opcoes = [];

        $linksGrupos = (new ProdutoGrupoModel())->gruposDoProduto($id);
        $valoresGrupoModel = new GrupoOpcaoValorModel();
        foreach ($linksGrupos as $link) {
            $override = $link['valores_override'] ? json_decode($link['valores_override'], true) : null;
            if (is_array($override) && !empty($override)) {
                $valoresPrefixados = [];
                foreach ($override as $i => $v) {
                    $valoresPrefixados[] = [
                        'id'              => 'o' . $link['grupo_id'] . '_' . $i,
                        'valor'           => $v['valor'] ?? '',
                        'preco_adicional' => (float) ($v['preco_adicional'] ?? 0),
                        'ordem'           => $i,
                    ];
                }
            } else {
                $valores = $valoresGrupoModel->where('grupo_id', $link['grupo_id'])->orderBy('ordem')->findAll();
                $valoresPrefixados = array_map(fn($v) => array_merge($v, ['id' => 'g' . $v['id']]), $valores);
            }
            $opcoes[] = [
                'id'          => 'g' . $link['grupo_id'],
                'nome'        => $link['nome'],
                'tipo'        => 'select',
                'obrigatorio' => (int) $link['obrigatorio'],
                'ordem'       => (int) $link['ordem'],
                'valores'     => $valoresPrefixados,
                '_origem'     => $override ? 'grupo_override' : 'grupo',
            ];
        }

        // Nomes dos grupos já vinculados (em minúsculas, sem acentos) — para evitar duplicar
        // opções específicas legacy que tenham o mesmo nome de um grupo.
        $nomesGruposVinculados = array_map(
            fn($n) => self::normalizarNome((string) $n),
            array_column($linksGrupos, 'nome')
        );

        $opcoesProduto = (new ProdutoOpcaoModel())->where('produto_id', $id)->orderBy('ordem')->findAll();
        $valoresProdutoModel = new ProdutoOpcaoValorModel();
        foreach ($opcoesProduto as $op) {
            if (in_array(self::normalizarNome($op['nome']), $nomesGruposVinculados, true)) {
                continue; // já existe como grupo central — ignora a versão específica legacy
            }
            $valores = $valoresProdutoModel->where('opcao_id', $op['id'])->orderBy('ordem')->findAll();
            $valoresPrefixados = array_map(fn($v) => array_merge($v, ['id' => 'p' . $v['id']]), $valores);
            $opcoes[] = [
                'id'          => 'p' . $op['id'],
                'nome'        => $op['nome'],
                'tipo'        => $op['tipo'],
                'obrigatorio' => (int) $op['obrigatorio'],
                'ordem'       => (int) $op['ordem'] + 1000,
                'valores'     => $valoresPrefixados,
                '_origem'     => 'produto',
            ];
        }

        usort($opcoes, fn($a, $b) => $a['ordem'] <=> $b['ordem']);
        $produto['opcoes'] = $opcoes;
        return $produto;
    }

    private static function normalizarNome(string $nome): string
    {
        $n = mb_strtolower(trim($nome));
        $n = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $n) ?: $n;
        return preg_replace('/\s+/', ' ', $n);
    }
}
