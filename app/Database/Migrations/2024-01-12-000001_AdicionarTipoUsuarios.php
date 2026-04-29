<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AdicionarTipoUsuarios extends Migration
{
    public function up()
    {
        $this->forge->addColumn('usuarios', [
            'tipo' => [
                'type'       => 'ENUM',
                'constraint' => ['admin', 'vidraceiro'],
                'default'    => 'admin',
                'after'      => 'senha',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('usuarios', 'tipo');
    }
}
