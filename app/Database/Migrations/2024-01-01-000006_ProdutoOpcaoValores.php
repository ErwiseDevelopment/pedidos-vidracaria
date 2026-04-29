<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ProdutoOpcaoValores extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'opcao_id'        => ['type' => 'INT', 'unsigned' => true],
            'valor'           => ['type' => 'VARCHAR', 'constraint' => 150],
            'preco_adicional' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'ordem'           => ['type' => 'INT', 'default' => 0],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('opcao_id');
        $this->forge->addForeignKey('opcao_id', 'produto_opcoes', 'id', '', 'CASCADE');
        $this->forge->createTable('produto_opcao_valores');
    }

    public function down()
    {
        $this->forge->dropTable('produto_opcao_valores');
    }
}
