<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AtribuirVidraceiroEFinalizacaoVisita extends Migration
{
    public function up()
    {
        $this->forge->addColumn('visitas', [
            'usuario_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
                'after'    => 'orcamento_id',
            ],
            'medidas' => [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'observacoes_admin',
            ],
            'fotos' => [
                'type'  => 'TEXT',
                'null'  => true,
                'after' => 'medidas',
            ],
            'cliente_confirmou_em' => [
                'type'  => 'DATETIME',
                'null'  => true,
                'after' => 'fotos',
            ],
            'cliente_confirmou_nome' => [
                'type'       => 'VARCHAR',
                'constraint' => 200,
                'null'       => true,
                'after'      => 'cliente_confirmou_em',
            ],
            'realizada_em' => [
                'type'  => 'DATETIME',
                'null'  => true,
                'after' => 'cliente_confirmou_nome',
            ],
        ]);
        $this->forge->addForeignKey('usuario_id', 'usuarios', 'id', '', 'SET NULL', 'visitas');

        $this->forge->addColumn('pedidos', [
            'usuario_id' => [
                'type'     => 'INT',
                'unsigned' => true,
                'null'     => true,
                'after'    => 'cliente_id',
            ],
        ]);
        $this->forge->addForeignKey('usuario_id', 'usuarios', 'id', '', 'SET NULL', 'pedidos');
    }

    public function down()
    {
        $this->forge->dropForeignKey('visitas', 'visitas_usuario_id_foreign');
        $this->forge->dropColumn('visitas', [
            'usuario_id', 'medidas', 'fotos',
            'cliente_confirmou_em', 'cliente_confirmou_nome', 'realizada_em',
        ]);
        $this->forge->dropForeignKey('pedidos', 'pedidos_usuario_id_foreign');
        $this->forge->dropColumn('pedidos', 'usuario_id');
    }
}
