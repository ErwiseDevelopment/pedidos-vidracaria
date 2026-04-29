<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Contas extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'tipo'            => ['type' => 'ENUM', 'constraint' => ['receber', 'pagar'], 'default' => 'receber'],
            'descricao'       => ['type' => 'VARCHAR', 'constraint' => 255],
            'pedido_id'       => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'categoria'       => ['type' => 'VARCHAR', 'constraint' => 40, 'null' => true],
            'valor'           => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'vencimento'      => ['type' => 'DATE', 'null' => true],
            'pago_em'         => ['type' => 'DATETIME', 'null' => true],
            'forma_pagamento' => ['type' => 'VARCHAR', 'constraint' => 50, 'null' => true],
            'observacoes'     => ['type' => 'TEXT', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
            'updated_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('tipo');
        $this->forge->addKey('pedido_id');
        $this->forge->addKey('vencimento');
        $this->forge->addKey('pago_em');
        $this->forge->addForeignKey('pedido_id', 'pedidos', 'id', '', 'SET NULL');
        $this->forge->createTable('contas');
    }

    public function down()
    {
        $this->forge->dropTable('contas');
    }
}
