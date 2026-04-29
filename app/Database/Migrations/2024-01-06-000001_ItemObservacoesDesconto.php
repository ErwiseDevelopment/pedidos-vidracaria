<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ItemObservacoesDesconto extends Migration
{
    public function up()
    {
        $this->forge->addColumn('orcamento_itens', [
            'observacoes'    => ['type' => 'TEXT', 'null' => true, 'after' => 'opcoes'],
            'desconto_valor' => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true, 'after' => 'preco_total'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('orcamento_itens', ['observacoes', 'desconto_valor']);
    }
}
