<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Pedidos extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'codigo'          => ['type' => 'VARCHAR', 'constraint' => 20],
            'orcamento_id'    => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'cliente_id'      => ['type' => 'INT', 'unsigned' => true, 'null' => true],

            // Snapshot do cliente
            'nome'            => ['type' => 'VARCHAR', 'constraint' => 200],
            'tipo_pessoa'     => ['type' => 'ENUM', 'constraint' => ['fisica', 'juridica'], 'default' => 'fisica'],
            'documento'       => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'razao_social'    => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'nome_fantasia'   => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'email'           => ['type' => 'VARCHAR', 'constraint' => 200],
            'telefone'        => ['type' => 'VARCHAR', 'constraint' => 30],

            // Endereço de instalação (pode ser igual ou diferente do cadastro)
            'instalacao_cep'         => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true],
            'instalacao_endereco'    => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'instalacao_numero'      => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'instalacao_complemento' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'instalacao_bairro'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'instalacao_cidade'      => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true],
            'instalacao_estado'      => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true],

            'instalacao_prevista' => ['type' => 'DATE', 'null' => true],
            'observacoes'         => ['type' => 'TEXT', 'null' => true],

            // Pagamento
            'forma_pagamento'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true],
            'valor_total'         => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'percentual_entrada'  => ['type' => 'DECIMAL', 'constraint' => '5,2', 'default' => 50],
            'valor_entrada'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'valor_saldo'         => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'entrada_paga_em'     => ['type' => 'DATETIME', 'null' => true],
            'saldo_pago_em'       => ['type' => 'DATETIME', 'null' => true],

            'status'      => ['type' => 'ENUM', 'constraint' => ['em_producao', 'aguardando_instalacao', 'finalizado', 'cancelado'], 'default' => 'em_producao'],
            'created_at'  => ['type' => 'DATETIME', 'null' => true],
            'updated_at'  => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('codigo');
        $this->forge->addKey('orcamento_id');
        $this->forge->addKey('cliente_id');
        $this->forge->addKey('status');
        $this->forge->addForeignKey('orcamento_id', 'orcamentos', 'id', '', 'SET NULL');
        $this->forge->addForeignKey('cliente_id', 'clientes', 'id', '', 'SET NULL');
        $this->forge->createTable('pedidos');

        $this->forge->addField([
            'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'pedido_id'         => ['type' => 'INT', 'unsigned' => true],
            'orcamento_item_id' => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'produto_id'        => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'produto_nome'      => ['type' => 'VARCHAR', 'constraint' => 200],
            'quantidade'        => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 1],
            'largura'           => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true],
            'altura'            => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true],
            'lado_b'            => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true],
            'lado_c'            => ['type' => 'DECIMAL', 'constraint' => '8,2', 'null' => true],
            'opcoes'            => ['type' => 'TEXT', 'null' => true],
            'observacoes'       => ['type' => 'TEXT', 'null' => true],
            'preco_unitario'    => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'preco_total'       => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
            'updated_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey('pedido_id');
        $this->forge->addForeignKey('pedido_id', 'pedidos', 'id', '', 'CASCADE');
        $this->forge->createTable('pedido_itens');
    }

    public function down()
    {
        $this->forge->dropTable('pedido_itens');
        $this->forge->dropTable('pedidos');
    }
}
