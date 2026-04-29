<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Orcamentos extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'cliente_id'      => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'codigo'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'nome'            => ['type' => 'VARCHAR', 'constraint' => 200],
            'email'           => ['type' => 'VARCHAR', 'constraint' => 200],
            'telefone'        => ['type' => 'VARCHAR', 'constraint' => 30],
            'cidade'          => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'endereco'        => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'observacoes'     => ['type' => 'TEXT', 'null' => true],
            'valor_estimado'  => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'valor_final'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'null' => true],
            'resposta_admin'  => ['type' => 'TEXT', 'null' => true],
            'status'          => ['type' => 'ENUM', 'constraint' => ['pendente', 'respondido', 'aprovado', 'recusado', 'concluido', 'cancelado'], 'default' => 'pendente'],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);

        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('codigo');
        $this->forge->addKey('cliente_id');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('cliente_id', 'clientes', 'id', '', 'SET NULL');
        $this->forge->createTable('orcamentos');
    }

    public function down()
    {
        $this->forge->dropTable('orcamentos');
    }
}
