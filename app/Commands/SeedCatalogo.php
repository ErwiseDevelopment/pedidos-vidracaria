<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Carga inicial de catálogo: 5 categorias + 16 produtos vinculados aos grupos de opções
 * já criados pela migration GruposOpcoes. Idempotente — pula o que já existe.
 */
class SeedCatalogo extends BaseCommand
{
    protected $group       = 'Vidracaria';
    protected $name        = 'vidracaria:seed-catalogo';
    protected $description = 'Carga inicial de categorias e produtos (portas, janelas, box, espelhos, coberturas).';

    public function run(array $params)
    {
        helper('app');

        $db    = \Config\Database::connect();
        $now   = date('Y-m-d H:i:s');
        $stats = ['categorias' => 0, 'produtos' => 0, 'vinculos' => 0, 'pulados' => 0];

        $grupos = [];
        foreach ($db->table('grupos_opcoes')->get()->getResultArray() as $g) {
            $grupos[$g['chave']] = (int) $g['id'];
        }
        if (empty($grupos)) {
            CLI::error('Nenhum grupo de opções encontrado. Rode "php spark migrate" antes.');
            return;
        }

        $categorias = [
            'portas'        => 'Portas',
            'janelas'       => 'Janelas',
            'box-banheiro'  => 'Box de Banheiro',
            'espelhos'      => 'Espelhos',
            'coberturas'    => 'Coberturas',
        ];
        $catId = [];
        $ordem = 0;
        foreach ($categorias as $slug => $nome) {
            $existente = $db->table('categorias')->where('slug', $slug)->get()->getRowArray();
            if ($existente) {
                $catId[$slug] = (int) $existente['id'];
                $stats['pulados']++;
                CLI::write("• categoria '{$nome}' já existe (id={$existente['id']})", 'yellow');
                continue;
            }
            $db->table('categorias')->insert([
                'nome' => $nome, 'slug' => $slug, 'ordem' => $ordem++, 'situacao' => 1,
                'created_at' => $now, 'updated_at' => $now,
            ]);
            $catId[$slug] = (int) $db->insertID();
            $stats['categorias']++;
            CLI::write("✓ categoria '{$nome}' criada", 'green');
        }

        $produtos = $this->dadosProdutos();

        foreach ($produtos as $p) {
            $existente = $db->table('produtos')->where('slug', $p['slug'])->get()->getRowArray();
            if ($existente) {
                $stats['pulados']++;
                CLI::write("• produto '{$p['nome']}' já existe", 'yellow');
                continue;
            }

            $db->table('produtos')->insert([
                'categoria_id' => $catId[$p['categoria']] ?? null,
                'nome'         => $p['nome'],
                'slug'         => $p['slug'],
                'descricao'    => $p['descricao'],
                'preco_base'   => $p['preco_base'],
                'unidade'      => $p['unidade'],
                'destaque'     => $p['destaque'] ?? 0,
                'situacao'     => 1,
                'created_at'   => $now, 'updated_at' => $now,
            ]);
            $produtoId = (int) $db->insertID();
            $stats['produtos']++;
            CLI::write("✓ produto '{$p['nome']}' criado (id={$produtoId})", 'green');

            $ordemGrupo = 0;
            foreach ($p['grupos'] as $chaveGrupo => $obrigatorio) {
                if (! isset($grupos[$chaveGrupo])) {
                    CLI::write("  ! grupo '{$chaveGrupo}' não existe, pulando", 'red');
                    continue;
                }
                $db->table('produto_grupo')->insert([
                    'produto_id'  => $produtoId,
                    'grupo_id'    => $grupos[$chaveGrupo],
                    'obrigatorio' => $obrigatorio ? 1 : 0,
                    'ordem'       => $ordemGrupo++,
                    'created_at'  => $now, 'updated_at' => $now,
                ]);
                $stats['vinculos']++;
            }
        }

        CLI::newLine();
        CLI::write('=== Resumo ===', 'white');
        CLI::write("Categorias criadas: {$stats['categorias']}", 'green');
        CLI::write("Produtos criados:   {$stats['produtos']}", 'green');
        CLI::write("Vínculos de grupo:  {$stats['vinculos']}", 'green');
        CLI::write("Itens pulados:      {$stats['pulados']}", 'yellow');
    }

    private function dadosProdutos(): array
    {
        return [
            // ===== PORTAS =====
            [
                'categoria' => 'portas', 'nome' => 'Porta de vidro temperado', 'slug' => 'porta-vidro-temperado',
                'unidade' => 'm2', 'preco_base' => 380, 'destaque' => 1,
                'descricao' => "Porta de vidro temperado sob medida, ideal para áreas internas e externas. Acabamento moderno e durável.\n\n• Vidro temperado de segurança\n• Acabamento das bordas lapidado\n• Ferragens em aço inox\n• Instalação inclusa",
                'grupos' => ['cor_vidro' => 1, 'espessura' => 1, 'lado_fechadura' => 1],
            ],
            [
                'categoria' => 'portas', 'nome' => 'Porta pivotante de vidro', 'slug' => 'porta-pivotante-vidro',
                'unidade' => 'un', 'preco_base' => 1800, 'destaque' => 1,
                'descricao' => "Porta pivotante de alto impacto visual. Sistema de eixo central que permite abertura suave em ambos os sentidos.\n\n• Estrutura reforçada\n• Mola de piso de alta durabilidade\n• Ideal para entradas principais",
                'grupos' => ['cor_vidro' => 1, 'espessura' => 1, 'lado_fechadura' => 1],
            ],
            [
                'categoria' => 'portas', 'nome' => 'Porta de correr 2 folhas', 'slug' => 'porta-correr-2-folhas',
                'unidade' => 'un', 'preco_base' => 2200,
                'descricao' => "Porta de correr com 2 folhas em vidro temperado e perfil de alumínio. Solução elegante para sacadas, varandas e divisórias.\n\n• Sistema de roldanas em aço inox\n• Trilho superior reforçado\n• Veda contra ruído e poeira",
                'grupos' => ['cor_vidro' => 1, 'espessura' => 1, 'perfil' => 1],
            ],
            [
                'categoria' => 'portas', 'nome' => 'Porta de alumínio com vidro', 'slug' => 'porta-aluminio-vidro',
                'unidade' => 'un', 'preco_base' => 1450,
                'descricao' => "Porta com estrutura de alumínio e painel de vidro. Resistente, leve e com excelente isolamento térmico.\n\n• Perfil reforçado\n• Fechadura tetra integrada\n• Vedação em borracha",
                'grupos' => ['cor_vidro' => 1, 'espessura' => 1, 'perfil' => 1, 'lado_fechadura' => 1],
            ],

            // ===== JANELAS =====
            [
                'categoria' => 'janelas', 'nome' => 'Janela de correr 2 folhas', 'slug' => 'janela-correr-2-folhas',
                'unidade' => 'm2', 'preco_base' => 480, 'destaque' => 1,
                'descricao' => "Janela de correr com 2 folhas em vidro temperado e perfil de alumínio. Modelo mais procurado para quartos e salas.\n\n• Tela mosquiteira opcional\n• Trava de segurança\n• Vedação em borracha",
                'grupos' => ['cor_vidro' => 1, 'espessura' => 1, 'perfil' => 1],
            ],
            [
                'categoria' => 'janelas', 'nome' => 'Janela basculante', 'slug' => 'janela-basculante',
                'unidade' => 'un', 'preco_base' => 320,
                'descricao' => "Janela basculante ideal para banheiros e áreas de serviço. Permite ventilação sem comprometer a privacidade.\n\n• Folha única ou múltipla\n• Acionamento por manivela\n• Vidro fumê opcional",
                'grupos' => ['cor_vidro' => 1, 'espessura' => 1, 'perfil' => 1],
            ],
            [
                'categoria' => 'janelas', 'nome' => 'Janela Maxim-ar', 'slug' => 'janela-maxim-ar',
                'unidade' => 'un', 'preco_base' => 380,
                'descricao' => "Janela Maxim-ar com abertura para fora. Excelente para cozinhas e ambientes com pouco espaço interno.\n\n• Abertura controlada\n• Não invade o ambiente interno\n• Ideal para chuva leve",
                'grupos' => ['cor_vidro' => 1, 'espessura' => 1, 'perfil' => 1],
            ],
            [
                'categoria' => 'janelas', 'nome' => 'Janela de vidro fixo', 'slug' => 'janela-vidro-fixo',
                'unidade' => 'm2', 'preco_base' => 250,
                'descricao' => "Painel de vidro fixo para iluminação natural. Solução econômica e moderna para fachadas e divisórias internas.\n\n• Sem partes móveis\n• Manutenção zero\n• Iluminação máxima",
                'grupos' => ['cor_vidro' => 1, 'espessura' => 1],
            ],

            // ===== BOX DE BANHEIRO =====
            [
                'categoria' => 'box-banheiro', 'nome' => 'Box frontal de vidro temperado', 'slug' => 'box-frontal-vidro-temperado',
                'unidade' => 'm2', 'preco_base' => 420, 'destaque' => 1,
                'descricao' => "Box frontal de vidro temperado para banheiros. Configuração mais comum, com 2 folhas de correr.\n\n• Vidro 8mm de segurança\n• Roldanas em aço inox 304\n• Puxador embutido\n• Veda água com perfeição",
                'grupos' => ['cor_vidro' => 1, 'espessura' => 1, 'perfil' => 1, 'lado_fechadura' => 1],
            ],
            [
                'categoria' => 'box-banheiro', 'nome' => 'Box de canto (90 graus)', 'slug' => 'box-canto-90-graus',
                'unidade' => 'm2', 'preco_base' => 480,
                'descricao' => "Box de canto em formato L para boxes esquineiros. Aproveita espaço e otimiza o ambiente.\n\n• 2 frentes de vidro\n• 1 abertura de correr\n• Vedação em todos os pontos",
                'grupos' => ['cor_vidro' => 1, 'espessura' => 1, 'perfil' => 1],
            ],
            [
                'categoria' => 'box-banheiro', 'nome' => 'Box articulado / abrir', 'slug' => 'box-articulado-abrir',
                'unidade' => 'un', 'preco_base' => 1500,
                'descricao' => "Box com porta articulada (de abrir). Visual mais limpo e moderno, sem trilhos no chão.\n\n• Dobradiças de inox\n• Sistema sem trilho inferior\n• Acabamento premium",
                'grupos' => ['cor_vidro' => 1, 'espessura' => 1, 'perfil' => 1, 'lado_fechadura' => 1],
            ],
            [
                'categoria' => 'box-banheiro', 'nome' => 'Box elegance (sem perfil)', 'slug' => 'box-elegance-sem-perfil',
                'unidade' => 'm2', 'preco_base' => 680,
                'descricao' => "Box em vidro temperado sem perfis aparentes. Visual minimalista e sofisticado.\n\n• Vidro 10mm de espessura\n• Ferragens em inox cromado\n• Look spa em casa",
                'grupos' => ['cor_vidro' => 1, 'espessura' => 1],
            ],

            // ===== ESPELHOS =====
            [
                'categoria' => 'espelhos', 'nome' => 'Espelho sob medida', 'slug' => 'espelho-sob-medida',
                'unidade' => 'm2', 'preco_base' => 280, 'destaque' => 1,
                'descricao' => "Espelho cortado sob medida para o seu ambiente. Acabamento de borda e fixação à escolha.\n\n• Espelho cristal 4mm\n• Bordas tratadas (sem corte)\n• Diversas opções de fixação",
                'grupos' => ['borda' => 1, 'fixacao_espelho' => 1],
            ],
            [
                'categoria' => 'espelhos', 'nome' => 'Espelho com bisotê', 'slug' => 'espelho-bisote',
                'unidade' => 'm2', 'preco_base' => 380,
                'descricao' => "Espelho com acabamento bisotado. Detalhe nas bordas que dá um ar clássico e elegante ao ambiente.\n\n• Bisotê 1cm ou 2cm\n• Visual sofisticado\n• Ideal para sala de jantar",
                'grupos' => ['borda' => 1, 'fixacao_espelho' => 1],
            ],
            [
                'categoria' => 'espelhos', 'nome' => 'Espelho para armário/closet', 'slug' => 'espelho-armario-closet',
                'unidade' => 'un', 'preco_base' => 220,
                'descricao' => "Espelho fixado em portas de armário ou closet. Aplicação interna ou externa.\n\n• Cola adesiva especial\n• Não distorce reflexo\n• Tamanhos personalizados",
                'grupos' => ['borda' => 1, 'fixacao_espelho' => 0],
            ],

            // ===== COBERTURAS =====
            [
                'categoria' => 'coberturas', 'nome' => 'Cobertura de vidro fixo', 'slug' => 'cobertura-vidro-fixo',
                'unidade' => 'm2', 'preco_base' => 580, 'destaque' => 1,
                'descricao' => "Cobertura em vidro temperado fixo, ideal para áreas externas, varandas e quintais.\n\n• Vidro laminado de segurança\n• Estrutura em alumínio\n• Resistente a chuva e sol\n• Garantia de 5 anos",
                'grupos' => ['cor_vidro' => 1, 'espessura' => 1, 'perfil' => 1],
            ],
            [
                'categoria' => 'coberturas', 'nome' => 'Cobertura retrátil de vidro', 'slug' => 'cobertura-retratil-vidro',
                'unidade' => 'm2', 'preco_base' => 880,
                'descricao' => "Cobertura retrátil de vidro com sistema deslizante. Permite abrir totalmente em dias agradáveis.\n\n• Sistema de roldanas premium\n• Acionamento manual\n• Painéis 100% removíveis",
                'grupos' => ['cor_vidro' => 1, 'espessura' => 1],
            ],
            [
                'categoria' => 'coberturas', 'nome' => 'Pergolado de vidro', 'slug' => 'pergolado-vidro',
                'unidade' => 'm2', 'preco_base' => 720,
                'descricao' => "Pergolado moderno em estrutura de alumínio com cobertura de vidro temperado.\n\n• Visual contemporâneo\n• Iluminação LED opcional\n• Resistente a intempéries",
                'grupos' => ['cor_vidro' => 1, 'espessura' => 1, 'perfil' => 1],
            ],
        ];
    }
}
