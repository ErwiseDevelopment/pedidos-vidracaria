<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AprovadoPorItem extends Migration
{
    public function up()
    {
        $this->forge->addColumn('orcamento_itens', [
            'aprovado' => ['type' => 'TINYINT', 'constraint' => 1, 'null' => true, 'after' => 'desconto_valor'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('orcamento_itens', 'aprovado');
    }
}
