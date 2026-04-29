<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class PagamentoEntrega extends Migration
{
    public function up()
    {
        $this->forge->addColumn('orcamentos', [
            'formas_pagamento'    => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'resposta_admin'],
            'parcelas_max'        => ['type' => 'TINYINT', 'unsigned' => true, 'null' => true, 'after' => 'formas_pagamento'],
            'desconto_valor'      => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true, 'after' => 'parcelas_max'],
            'desconto_percentual' => ['type' => 'DECIMAL', 'constraint' => '5,2', 'null' => true, 'after' => 'desconto_valor'],
            'entrega_prevista'    => ['type' => 'DATE', 'null' => true, 'after' => 'desconto_percentual'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('orcamentos', ['formas_pagamento', 'parcelas_max', 'desconto_valor', 'desconto_percentual', 'entrega_prevista']);
    }
}
