<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialDataSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->table('usuarios')->insert([
            'nome'       => 'Administrador',
            'email'      => 'admin@vidracaria.local',
            'senha'      => password_hash('admin123', PASSWORD_DEFAULT),
            'situacao'   => 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $configs = [
            'site_nome'        => 'Vidraçaria',
            'site_slogan'      => 'Vidros, espelhos e box sob medida',
            'site_descricao'   => 'Trabalhamos com vidros temperados, comuns, espelhos e box para banheiro. Solicite seu orçamento online.',
            'logo'             => '',
            'banner'           => '',
            'banner_titulo'    => 'Vidros sob medida para sua casa',
            'banner_subtitulo' => 'Orçamento rápido e instalação profissional',
            'contato_whatsapp' => '5511999999999',
            'contato_telefone' => '(11) 99999-9999',
            'contato_email'    => 'contato@vidracaria.local',
            'contato_endereco' => 'Rua Exemplo, 123 - São Paulo/SP',
            'cor_primaria'     => '#0ea5e9',
        ];

        foreach ($configs as $chave => $valor) {
            $this->db->table('configuracoes')->insert([
                'chave'      => $chave,
                'valor'      => $valor,
                'updated_at' => $now,
            ]);
        }

        $categorias = [
            ['nome' => 'Box para Banheiro', 'slug' => 'box-banheiro', 'ordem' => 1],
            ['nome' => 'Espelhos',          'slug' => 'espelhos',     'ordem' => 2],
            ['nome' => 'Vidros Temperados', 'slug' => 'temperados',   'ordem' => 3],
            ['nome' => 'Janelas',           'slug' => 'janelas',      'ordem' => 4],
        ];

        foreach ($categorias as $cat) {
            $this->db->table('categorias')->insert(array_merge($cat, [
                'situacao' => 1, 'created_at' => $now, 'updated_at' => $now,
            ]));
        }

        $this->db->table('produtos')->insert([
            'categoria_id' => 1,
            'nome'         => 'Box Frontal Padrão',
            'slug'         => 'box-frontal-padrao',
            'descricao'    => 'Box frontal em vidro temperado 8mm, perfis em alumínio, instalação inclusa.',
            'preco_base'   => 350.00,
            'unidade'      => 'm2',
            'destaque'     => 1,
            'situacao'     => 1,
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);

        $produtoId = $this->db->insertID();

        $this->db->table('produto_opcoes')->insert([
            'produto_id'  => $produtoId,
            'nome'        => 'Dimensões (m)',
            'tipo'        => 'dimensao',
            'obrigatorio' => 1,
            'ordem'       => 1,
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);

        $this->db->table('produto_opcoes')->insert([
            'produto_id'  => $produtoId,
            'nome'        => 'Cor do Vidro',
            'tipo'        => 'select',
            'obrigatorio' => 1,
            'ordem'       => 2,
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);
        $opcaoCor = $this->db->insertID();

        foreach ([
            ['valor' => 'Incolor', 'preco_adicional' => 0, 'ordem' => 1],
            ['valor' => 'Fumê', 'preco_adicional' => 80, 'ordem' => 2],
            ['valor' => 'Verde', 'preco_adicional' => 100, 'ordem' => 3],
        ] as $v) {
            $this->db->table('produto_opcao_valores')->insert(array_merge($v, [
                'opcao_id' => $opcaoCor, 'created_at' => $now, 'updated_at' => $now,
            ]));
        }

        $this->db->table('produto_opcoes')->insert([
            'produto_id'  => $produtoId,
            'nome'        => 'Perfil',
            'tipo'        => 'select',
            'obrigatorio' => 1,
            'ordem'       => 3,
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);
        $opcaoPerfil = $this->db->insertID();

        foreach ([
            ['valor' => 'Branco', 'preco_adicional' => 0, 'ordem' => 1],
            ['valor' => 'Preto', 'preco_adicional' => 50, 'ordem' => 2],
            ['valor' => 'Cromado', 'preco_adicional' => 90, 'ordem' => 3],
        ] as $v) {
            $this->db->table('produto_opcao_valores')->insert(array_merge($v, [
                'opcao_id' => $opcaoPerfil, 'created_at' => $now, 'updated_at' => $now,
            ]));
        }
    }
}
