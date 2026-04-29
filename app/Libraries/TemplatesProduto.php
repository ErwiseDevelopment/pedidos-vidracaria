<?php

namespace App\Libraries;

class TemplatesProduto
{
    /**
     * Modelos prontos de produto. Cada modelo aponta para chaves de grupos
     * (que existem em grupos_opcoes). O admin pode criar/editar grupos
     * em /admin/grupos-opcoes — e os modelos só os referenciam.
     */
    public static function modelos(): array
    {
        return [
            'box_frontal' => [
                'titulo'    => 'Box Frontal',
                'descricao' => 'Box reto com 1 vidro fixo. Ideal para banheiros pequenos.',
                'icone'     => 'box-frontal',
                'produto'   => [
                    'nome'       => 'Box Frontal',
                    'descricao'  => 'Box frontal em vidro temperado, perfis em alumínio, instalação inclusa.',
                    'unidade'    => 'm2',
                    'preco_base' => 350.00,
                ],
                'grupos' => ['cor_vidro', 'espessura', 'perfil'],
            ],
            'box_l' => [
                'titulo'    => 'Box em L',
                'descricao' => 'Box com 2 vidros formando um L (canto).',
                'icone'     => 'box-l',
                'produto'   => [
                    'nome'       => 'Box em L',
                    'descricao'  => 'Box em L em vidro temperado, perfis em alumínio, instalação inclusa.',
                    'unidade'    => 'm2_l',
                    'preco_base' => 380.00,
                ],
                'grupos' => ['cor_vidro', 'espessura', 'perfil'],
            ],
            'box_u' => [
                'titulo'    => 'Box em U',
                'descricao' => 'Box com 3 vidros formando um U (entre paredes).',
                'icone'     => 'box-u',
                'produto'   => [
                    'nome'       => 'Box em U',
                    'descricao'  => 'Box em U em vidro temperado, perfis em alumínio, instalação inclusa.',
                    'unidade'    => 'm2_u',
                    'preco_base' => 420.00,
                ],
                'grupos' => ['cor_vidro', 'espessura', 'perfil'],
            ],
            'janela' => [
                'titulo'    => 'Janela',
                'descricao' => 'Janela com diversos tipos de abertura.',
                'icone'     => 'janela',
                'produto'   => [
                    'nome'       => 'Janela',
                    'descricao'  => 'Janela em vidro temperado com perfis de alumínio. Diversas opções de abertura.',
                    'unidade'    => 'm2',
                    'preco_base' => 280.00,
                ],
                'grupos' => ['abertura_janela', 'cor_vidro', 'espessura', 'perfil'],
            ],
            'porta' => [
                'titulo'    => 'Porta de Vidro',
                'descricao' => 'Porta de vidro temperado com fechadura.',
                'icone'     => 'porta',
                'produto'   => [
                    'nome'       => 'Porta de Vidro',
                    'descricao'  => 'Porta em vidro temperado, dobradiças e fechadura inclusas.',
                    'unidade'    => 'm2',
                    'preco_base' => 450.00,
                ],
                'grupos' => ['cor_vidro', 'espessura', 'lado_fechadura'],
            ],
            'espelho' => [
                'titulo'    => 'Espelho',
                'descricao' => 'Espelho sob medida, diversos acabamentos.',
                'icone'     => 'espelho',
                'produto'   => [
                    'nome'       => 'Espelho',
                    'descricao'  => 'Espelho sob medida com diversas opções de borda e fixação.',
                    'unidade'    => 'm2',
                    'preco_base' => 220.00,
                ],
                'grupos' => ['borda', 'fixacao_espelho'],
            ],
            'vidro_avulso' => [
                'titulo'    => 'Vidro Avulso',
                'descricao' => 'Tampo, prateleira ou peça avulsa sob medida.',
                'icone'     => 'vidro',
                'produto'   => [
                    'nome'       => 'Vidro Avulso',
                    'descricao'  => 'Vidro cortado sob medida para tampos, prateleiras e peças avulsas.',
                    'unidade'    => 'm2',
                    'preco_base' => 180.00,
                ],
                'grupos' => ['cor_vidro', 'espessura', 'borda'],
            ],
            'corrimao' => [
                'titulo'    => 'Corrimão / Guarda-corpo',
                'descricao' => 'Vidro lateral para escadas e mezaninos (cobrança por metro linear).',
                'icone'     => 'corrimao',
                'produto'   => [
                    'nome'       => 'Guarda-corpo de Vidro',
                    'descricao'  => 'Guarda-corpo em vidro temperado para escadas e mezaninos.',
                    'unidade'    => 'ml',
                    'preco_base' => 320.00,
                ],
                'grupos' => ['cor_vidro', 'espessura'],
            ],
        ];
    }

    public static function montar(string $chave): ?array
    {
        $modelos = self::modelos();
        if (! isset($modelos[$chave])) return null;

        $m = $modelos[$chave];
        return [
            'produto'        => $m['produto'],
            'grupos_chaves'  => $m['grupos'] ?? [],
        ];
    }
}
