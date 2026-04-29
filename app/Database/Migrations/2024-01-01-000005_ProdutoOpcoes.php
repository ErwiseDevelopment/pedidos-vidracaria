<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ProdutoOpcoes extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'produto_id'   => ['type' => 'INT', 'unsigned' => true],
            'nome'         => ['type' => 'VARCHAR', 'constraint' => 100],
            'tipo'         => ['type' => 'ENUM', 'constraint' => ['select', 'numero', 'texto', 'dimensao'], 'default' => 'select'],
            'obrigatorio'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'ordem'        => ['type' => 'INT', 'default' => 0],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('produto_id');
        $this->forge->addForeignKey('produto_id', 'produtos', 'id', '', 'CASCADE');
        $this->forge->createTable('produto_opcoes');
    }

    public function down()
    {
        $this->forge->dropTable('produto_opcoes');
    }
}
