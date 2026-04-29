<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Produtos extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'categoria_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'nome'         => ['type' => 'VARCHAR', 'constraint' => 200],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 220],
            'descricao'    => ['type' => 'TEXT', 'null' => true],
            'preco_base'   => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'unidade'      => ['type' => 'ENUM', 'constraint' => ['un', 'm2', 'ml'], 'default' => 'un'],
            'imagem'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'destaque'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'situacao'     => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('categoria_id');
        $this->forge->addForeignKey('categoria_id', 'categorias', 'id', '', 'SET NULL');
        $this->forge->createTable('produtos');
    }

    public function down()
    {
        $this->forge->dropTable('produtos');
    }
}
