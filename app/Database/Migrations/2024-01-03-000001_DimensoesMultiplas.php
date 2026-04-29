<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class DimensoesMultiplas extends Migration
{
    public function up()
    {
        $this->forge->modifyColumn('produtos', [
            'unidade' => [
                'name'       => 'unidade',
                'type'       => 'ENUM',
                'constraint' => ['un', 'm2', 'm2_l', 'm2_u', 'ml'],
                'default'    => 'un',
            ],
        ]);

        $this->forge->addColumn('orcamento_itens', [
            'lado_b' => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true, 'after' => 'altura'],
            'lado_c' => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true, 'after' => 'lado_b'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('orcamento_itens', ['lado_b', 'lado_c']);

        $this->forge->modifyColumn('produtos', [
            'unidade' => [
                'name'       => 'unidade',
                'type'       => 'ENUM',
                'constraint' => ['un', 'm2', 'ml'],
                'default'    => 'un',
            ],
        ]);
    }
}
