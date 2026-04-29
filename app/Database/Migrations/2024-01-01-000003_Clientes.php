<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Clientes extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'nome'       => ['type' => 'VARCHAR', 'constraint' => 200],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 200],
            'senha'      => ['type' => 'VARCHAR', 'constraint' => 255],
            'telefone'   => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'cidade'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'endereco'   => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'situacao'   => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('email');
        $this->forge->createTable('clientes');
    }

    public function down()
    {
        $this->forge->dropTable('clientes');
    }
}
