<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ConfirmarInstalacaoEVisitas extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pedidos', [
            'instalacao_confirmada_em' => ['type' => 'DATETIME', 'null' => true, 'after' => 'instalacao_prevista'],
        ]);

        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'codigo'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'cliente_id'      => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'nome'            => ['type' => 'VARCHAR', 'constraint' => 200],
            'email'           => ['type' => 'VARCHAR', 'constraint' => 200],
            'telefone'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'documento'       => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],

            'cep'             => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'endereco'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'numero'          => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'complemento'     => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'bairro'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'cidade'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'estado'          => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true],

            'data_sugerida'   => ['type' => 'DATE'],
            'periodo'         => ['type' => 'ENUM', 'constraint' => ['manha', 'tarde'], 'default' => 'manha'],
            'descricao'       => ['type' => 'TEXT', 'null' => true],

            'status'              => ['type' => 'ENUM', 'constraint' => ['pendente', 'confirmada', 'realizada', 'cancelada'], 'default' => 'pendente'],
            'data_confirmada'     => ['type' => 'DATE', 'null' => true],
            'periodo_confirmado'  => ['type' => 'ENUM', 'constraint' => ['manha', 'tarde'], 'null' => true],
            'observacoes_admin'   => ['type' => 'TEXT', 'null' => true],

            'orcamento_id'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('codigo');
        $this->forge->addKey('cliente_id');
        $this->forge->addKey('status');
        $this->forge->addKey('data_sugerida');
        $this->forge->addForeignKey('cliente_id', 'clientes', 'id', '', 'SET NULL');
        $this->forge->addForeignKey('orcamento_id', 'orcamentos', 'id', '', 'SET NULL');
        $this->forge->createTable('visitas');
    }

    public function down()
    {
        $this->forge->dropTable('visitas');
        $this->forge->dropColumn('pedidos', 'instalacao_confirmada_em');
    }
}
