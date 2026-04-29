<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AdicionaCamposClienteOrcamento extends Migration
{
    public function up()
    {
        $colunasCliente = [
            'tipo_pessoa'   => ['type' => 'ENUM', 'constraint' => ['fisica', 'juridica'], 'default' => 'fisica', 'after' => 'nome'],
            'documento'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'tipo_pessoa'],
            'razao_social'  => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true, 'after' => 'documento'],
            'nome_fantasia' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true, 'after' => 'razao_social'],
            'cep'           => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true, 'after' => 'endereco'],
            'numero'        => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'cep'],
            'complemento'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'numero'],
            'bairro'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'complemento'],
            'estado'        => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true, 'after' => 'cidade'],
            'observacoes'   => ['type' => 'TEXT', 'null' => true, 'after' => 'estado'],
        ];
        $this->forge->addColumn('clientes', $colunasCliente);

        $colunasOrcamento = [
            'tipo_pessoa'   => ['type' => 'ENUM', 'constraint' => ['fisica', 'juridica'], 'default' => 'fisica', 'after' => 'nome'],
            'documento'     => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'tipo_pessoa'],
            'razao_social'  => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true, 'after' => 'documento'],
            'nome_fantasia' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true, 'after' => 'razao_social'],
            'cep'           => ['type' => 'VARCHAR', 'constraint' => 10, 'null' => true, 'after' => 'endereco'],
            'numero'        => ['type' => 'VARCHAR', 'constraint' => 20, 'null' => true, 'after' => 'cep'],
            'complemento'   => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'numero'],
            'bairro'        => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'complemento'],
            'estado'        => ['type' => 'VARCHAR', 'constraint' => 2, 'null' => true, 'after' => 'cidade'],
        ];
        $this->forge->addColumn('orcamentos', $colunasOrcamento);
    }

    public function down()
    {
        $this->forge->dropColumn('clientes', ['tipo_pessoa', 'documento', 'razao_social', 'nome_fantasia', 'cep', 'numero', 'complemento', 'bairro', 'estado', 'observacoes']);
        $this->forge->dropColumn('orcamentos', ['tipo_pessoa', 'documento', 'razao_social', 'nome_fantasia', 'cep', 'numero', 'complemento', 'bairro', 'estado']);
    }
}
