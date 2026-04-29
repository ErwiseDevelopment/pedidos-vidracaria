<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Configuracoes extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'chave'      => ['type' => 'VARCHAR', 'constraint' => 60],
            'valor'      => ['type' => 'TEXT', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('chave');
        $this->forge->createTable('configuracoes');
    }

    public function down()
    {
        $this->forge->dropTable('configuracoes');
    }
}
