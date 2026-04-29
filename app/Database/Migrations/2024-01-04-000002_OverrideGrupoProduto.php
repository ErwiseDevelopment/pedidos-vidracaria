<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class OverrideGrupoProduto extends Migration
{
    public function up()
    {
        $this->forge->addColumn('produto_grupo', [
            'valores_override' => [
                'type' => 'TEXT',
                'null' => true,
                'after' => 'obrigatorio',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('produto_grupo', 'valores_override');
    }
}
