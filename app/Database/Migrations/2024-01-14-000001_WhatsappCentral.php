<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class WhatsappCentral extends Migration
{
    public function up()
    {
        $this->forge->addColumn('usuarios', [
            'whatsapp' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => true,
                'after'      => 'email',
            ],
            'recebe_notificacoes' => [
                'type'    => 'TINYINT',
                'constraint' => 1,
                'default' => 1,
                'after'   => 'whatsapp',
            ],
        ]);

        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'chave'      => ['type' => 'VARCHAR', 'constraint' => 80],
            'nome'       => ['type' => 'VARCHAR', 'constraint' => 200],
            'descricao'  => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'destino'    => ['type' => 'ENUM', 'constraint' => ['cliente', 'admin'], 'default' => 'cliente'],
            'template'   => ['type' => 'TEXT'],
            'momento'    => ['type' => 'ENUM', 'constraint' => ['imediato', 'antes', 'depois'], 'default' => 'imediato'],
            'dias'       => ['type' => 'INT', 'default' => 0],
            'ativo'      => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 1],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addUniqueKey('chave');
        $this->forge->createTable('regua_whatsapp');

        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'destinatario'    => ['type' => 'VARCHAR', 'constraint' => 30],
            'destinatario_nome' => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
            'destino'         => ['type' => 'ENUM', 'constraint' => ['cliente', 'admin'], 'default' => 'cliente'],
            'texto'           => ['type' => 'TEXT'],
            'origem'          => ['type' => 'ENUM', 'constraint' => ['manual', 'automatico'], 'default' => 'automatico'],
            'gatilho'         => ['type' => 'VARCHAR', 'constraint' => 80, 'null' => true],
            'referencia_tipo' => ['type' => 'VARCHAR', 'constraint' => 30, 'null' => true],
            'referencia_id'   => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'usuario_id'      => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'status'          => ['type' => 'ENUM', 'constraint' => ['enviada', 'erro', 'fila'], 'default' => 'fila'],
            'resposta_api'    => ['type' => 'TEXT', 'null' => true],
            'enviada_em'      => ['type' => 'DATETIME', 'null' => true],
            'created_at'      => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addPrimaryKey('id');
        $this->forge->addKey(['referencia_tipo', 'referencia_id']);
        $this->forge->addKey('gatilho');
        $this->forge->addKey('created_at');
        $this->forge->createTable('mensagens_whatsapp');
    }

    public function down()
    {
        $this->forge->dropTable('mensagens_whatsapp');
        $this->forge->dropTable('regua_whatsapp');
        $this->forge->dropColumn('usuarios', ['whatsapp', 'recebe_notificacoes']);
    }
}
