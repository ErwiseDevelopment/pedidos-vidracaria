<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class GruposOpcoes extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nome'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'chave'       => ['type' => 'VARCHAR', 'constraint' => 60],
            'descricao'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'situacao'    => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'ordem'       => ['type' => 'INT', 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('chave');
        $this->forge->createTable('grupos_opcoes');

        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'grupo_id'        => ['type' => 'INT', 'unsigned' => true],
            'valor'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'preco_adicional' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'ordem'           => ['type' => 'INT', 'default' => 0],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('grupo_id');
        $this->forge->addForeignKey('grupo_id', 'grupos_opcoes', 'id', '', 'CASCADE');
        $this->forge->createTable('grupo_opcao_valores');

        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'produto_id'  => ['type' => 'INT', 'unsigned' => true],
            'grupo_id'    => ['type' => 'INT', 'unsigned' => true],
            'obrigatorio' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'ordem'       => ['type' => 'INT', 'default' => 0],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('produto_id');
        $this->forge->addKey('grupo_id');
        $this->forge->addUniqueKey(['produto_id', 'grupo_id']);
        $this->forge->addForeignKey('produto_id', 'produtos', 'id', '', 'CASCADE');
        $this->forge->addForeignKey('grupo_id', 'grupos_opcoes', 'id', '', 'CASCADE');
        $this->forge->createTable('produto_grupo');

        $this->seedGruposPadrao();
    }

    public function down()
    {
        $this->forge->dropTable('produto_grupo');
        $this->forge->dropTable('grupo_opcao_valores');
        $this->forge->dropTable('grupos_opcoes');
    }

    private function seedGruposPadrao(): void
    {
        $now = date('Y-m-d H:i:s');
        $grupos = [
            'cor_vidro' => ['nome' => 'Cor do Vidro', 'descricao' => 'Cor / tonalidade do vidro temperado', 'valores' => [
                ['Incolor', 0], ['Fumê', 80], ['Verde', 100], ['Bronze', 110], ['Reflexivo', 150],
            ]],
            'espessura' => ['nome' => 'Espessura', 'descricao' => 'Espessura do vidro em milímetros', 'valores' => [
                ['4mm', 0], ['6mm', 30], ['8mm', 60], ['10mm', 100],
            ]],
            'perfil' => ['nome' => 'Perfil de Alumínio', 'descricao' => 'Cor / acabamento do perfil de alumínio', 'valores' => [
                ['Branco', 0], ['Preto', 50], ['Bronze', 80], ['Cromado', 100], ['Fosco', 120],
            ]],
            'borda' => ['nome' => 'Acabamento da Borda', 'descricao' => 'Tipo de acabamento das bordas do vidro/espelho', 'valores' => [
                ['Lapidada', 0], ['Bisotê 1cm', 40], ['Bisotê 2cm', 70],
            ]],
            'abertura_janela' => ['nome' => 'Tipo de Abertura', 'descricao' => 'Tipo de abertura para janelas', 'valores' => [
                ['De correr 2 folhas', 0], ['De correr 4 folhas', 120], ['Maxim-ar', 80], ['Basculante', 60], ['Pivotante', 150],
            ]],
            'lado_fechadura' => ['nome' => 'Lado da Fechadura', 'descricao' => 'Lado em que a fechadura/abertura é instalada', 'valores' => [
                ['Esquerda', 0], ['Direita', 0],
            ]],
            'fixacao_espelho' => ['nome' => 'Fixação', 'descricao' => 'Tipo de fixação do espelho na parede', 'valores' => [
                ['Cola dupla face', 0], ['Botões cromados', 35], ['Botões dourados', 45], ['Moldura de alumínio', 90],
            ]],
        ];

        $i = 0;
        foreach ($grupos as $chave => $g) {
            $this->db->table('grupos_opcoes')->insert([
                'nome' => $g['nome'], 'chave' => $chave, 'descricao' => $g['descricao'],
                'situacao' => 1, 'ordem' => $i++, 'created_at' => $now, 'updated_at' => $now,
            ]);
            $grupoId = $this->db->insertID();
            $j = 0;
            foreach ($g['valores'] as [$valor, $preco]) {
                $this->db->table('grupo_opcao_valores')->insert([
                    'grupo_id' => $grupoId, 'valor' => $valor, 'preco_adicional' => $preco,
                    'ordem' => $j++, 'created_at' => $now, 'updated_at' => $now,
                ]);
            }
        }
    }
}
