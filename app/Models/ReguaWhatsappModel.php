<?php

namespace App\Models;

use CodeIgniter\Model;

class ReguaWhatsappModel extends Model
{
    protected $table         = 'regua_whatsapp';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['chave', 'nome', 'descricao', 'destino', 'template', 'momento', 'dias', 'ativo'];

    public function porChave(string $chave): ?array
    {
        return $this->where('chave', $chave)->first();
    }

    public function ativaPorChave(string $chave): ?array
    {
        return $this->where('chave', $chave)->where('ativo', 1)->first();
    }

    public function agendadasParaHoje(): array
    {
        return $this->where('ativo', 1)
                    ->whereIn('momento', ['antes', 'depois'])
                    ->findAll();
    }

    public static function gatilhosPadrao(): array
    {
        return [
            // VISITA
            ['chave' => 'visita_solicitada', 'nome' => 'Visita técnica solicitada', 'descricao' => 'Quando cliente solicita visita pelo site.', 'destino' => 'admin', 'momento' => 'imediato', 'dias' => 0,
             'template' => "🔔 Nova visita técnica\n\nCódigo: {codigo}\nCliente: {cliente_nome}\nTel: {cliente_telefone}\nData sugerida: {data} ({periodo})\nEndereço: {endereco}\n\n{descricao}\n\n{link}"],

            ['chave' => 'visita_confirmada', 'nome' => 'Visita confirmada', 'descricao' => 'Aviso ao cliente quando a visita é confirmada.', 'destino' => 'cliente', 'momento' => 'imediato', 'dias' => 0,
             'template' => "Olá {cliente_nome}! ✅\n\nSua visita técnica *{codigo}* está confirmada para {data} ({periodo}).\n\nEndereço: {endereco}\n\nPor favor, mantenha alguém em casa no horário marcado. Qualquer imprevisto, é só responder esta mensagem.\n\n— {site_nome}"],

            ['chave' => 'visita_lembrete', 'nome' => 'Lembrete de visita (1 dia antes)', 'descricao' => 'Lembrete enviado 1 dia antes da visita.', 'destino' => 'cliente', 'momento' => 'antes', 'dias' => 1,
             'template' => "Olá {cliente_nome}! 📅\n\nLembrete: amanhã ({data}) faremos a visita técnica *{codigo}* no período da {periodo}.\n\nEndereço: {endereco}\n\nQualquer imprevisto, é só responder esta mensagem.\n\n— {site_nome}"],

            ['chave' => 'visita_realizada', 'nome' => 'Visita realizada', 'descricao' => 'Confirmação ao cliente quando a visita é finalizada.', 'destino' => 'cliente', 'momento' => 'imediato', 'dias' => 0,
             'template' => "Olá {cliente_nome}! Visita *{codigo}* finalizada com sucesso.\n\nEm breve enviaremos seu orçamento. Obrigado pela confiança!\n\n— {site_nome}"],

            // ORÇAMENTO
            ['chave' => 'orcamento_novo', 'nome' => 'Novo orçamento solicitado', 'descricao' => 'Quando um cliente solicita orçamento pelo site.', 'destino' => 'admin', 'momento' => 'imediato', 'dias' => 0,
             'template' => "🔔 Novo orçamento\n\nCódigo: {codigo}\nCliente: {cliente_nome}\nTel: {cliente_telefone}\nValor estimado: {valor}\n\n{link}"],

            ['chave' => 'orcamento_respondido', 'nome' => 'Orçamento respondido', 'descricao' => 'Aviso ao cliente quando o orçamento é respondido.', 'destino' => 'cliente', 'momento' => 'imediato', 'dias' => 0,
             'template' => "Olá {cliente_nome}! 💰\n\nSeu orçamento *{codigo}* está pronto.\nValor: {valor}\n\nVeja os detalhes e aprove pelo link:\n{link}\n\n— {site_nome}"],

            ['chave' => 'orcamento_aprovado', 'nome' => 'Orçamento aprovado pelo cliente', 'descricao' => 'Aviso ao admin quando o cliente aprova um orçamento.', 'destino' => 'admin', 'momento' => 'imediato', 'dias' => 0,
             'template' => "✅ Orçamento aprovado\n\nCódigo: {codigo}\nCliente: {cliente_nome}\nValor aprovado: {valor}\n\n{link}"],

            ['chave' => 'orcamento_recusado', 'nome' => 'Orçamento recusado pelo cliente', 'descricao' => 'Aviso ao admin quando o cliente recusa.', 'destino' => 'admin', 'momento' => 'imediato', 'dias' => 0,
             'template' => "❌ Orçamento recusado\n\nCódigo: {codigo}\nCliente: {cliente_nome}\n\n{link}"],

            // PEDIDO
            ['chave' => 'pedido_gerado', 'nome' => 'Pedido gerado', 'descricao' => 'Aviso ao cliente quando o pedido é criado.', 'destino' => 'cliente', 'momento' => 'imediato', 'dias' => 0,
             'template' => "Olá {cliente_nome}! 📦\n\nSeu pedido *{codigo}* foi confirmado.\nValor total: {valor}\n\nAcompanhe pelo link:\n{link}\n\n— {site_nome}"],

            ['chave' => 'pedido_status_alterado', 'nome' => 'Status do pedido alterado', 'descricao' => 'Aviso ao cliente quando muda o status (em produção, aguardando, finalizado).', 'destino' => 'cliente', 'momento' => 'imediato', 'dias' => 0,
             'template' => "Olá {cliente_nome}! Atualização do pedido *{codigo}*: {status}\n\n{link}\n\n— {site_nome}"],

            ['chave' => 'pedido_finalizado', 'nome' => 'Pedido finalizado / instalado', 'descricao' => 'Aviso ao cliente após instalação concluída.', 'destino' => 'cliente', 'momento' => 'imediato', 'dias' => 0,
             'template' => "Olá {cliente_nome}! 🎉\n\nSeu pedido *{codigo}* foi finalizado/instalado. Obrigado pela confiança!\n\nFique à vontade para nos avaliar ou indicar.\n\n— {site_nome}"],

            // FINANCEIRO
            ['chave' => 'conta_vencendo', 'nome' => 'Conta vencendo (3 dias antes)', 'descricao' => 'Aviso interno ao admin de contas próximas do vencimento.', 'destino' => 'admin', 'momento' => 'antes', 'dias' => 3,
             'template' => "⏰ Conta vence em 3 dias\n\n{descricao}\nValor: {valor}\nVencimento: {data}"],

            ['chave' => 'conta_vencida', 'nome' => 'Conta vencida', 'descricao' => 'Aviso interno ao admin de contas vencidas (rodando diariamente).', 'destino' => 'admin', 'momento' => 'depois', 'dias' => 0,
             'template' => "🚨 Conta vencida\n\n{descricao}\nValor: {valor}\nVencia em: {data}"],
        ];
    }

    public function instalarPadrao(): void
    {
        foreach (self::gatilhosPadrao() as $g) {
            if ($this->where('chave', $g['chave'])->first()) continue;
            $this->insert($g);
        }
    }
}
