<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FormaPagamentoEscolhida extends Migration
{
    public function up()
    {
        $this->forge->addColumn('orcamentos', [
            'forma_pagamento_escolhida' => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'parcelas_max'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('orcamentos', 'forma_pagamento_escolhida');
    }
}
