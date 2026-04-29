<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class OrcamentoItens extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'orcamento_id'    => ['type' => 'INT', 'unsigned' => true],
            'produto_id'      => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'produto_nome'    => ['type' => 'VARCHAR', 'constraint' => 200],
            'quantidade'      => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 1],
            'largura'         => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true],
            'altura'          => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true],
            'opcoes'          => ['type' => 'TEXT', 'null' => true],
            'preco_unitario'  => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'preco_total'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('orcamento_id');
        $this->forge->addForeignKey('orcamento_id', 'orcamentos', 'id', '', 'CASCADE');
        $this->forge->addForeignKey('produto_id', 'produtos', 'id', '', 'SET NULL');
        $this->forge->createTable('orcamento_itens');
    }

    public function down()
    {
        $this->forge->dropTable('orcamento_itens');
    }
}
