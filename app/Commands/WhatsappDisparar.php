<?php

namespace App\Commands;

use App\Models\ContaModel;
use App\Models\MensagemWhatsappModel;
use App\Models\ReguaWhatsappModel;
use App\Models\VisitaModel;
use App\Services\WhatsappService;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

class WhatsappDisparar extends BaseCommand
{
    protected $group       = 'Vidracaria';
    protected $name        = 'whatsapp:disparar';
    protected $description = 'Dispara mensagens agendadas: lembrete de visitas e contas a vencer/vencidas.';

    public function run(array $params)
    {
        helper('app');
        helper('whatsapp');

        $svc = new WhatsappService();
        if (! $svc->ativo()) {
            CLI::error('WhatsApp inativo nas configurações. Abortando.');
            return;
        }

        $regua = new ReguaWhatsappModel();
        $log = new MensagemWhatsappModel();

        $hoje = date('Y-m-d');
        $totais = ['enviadas' => 0, 'puladas' => 0, 'erros' => 0];

        // === Lembrete de visita (X dias antes da data confirmada/sugerida) ===
        $g = $regua->ativaPorChave('visita_lembrete');
        if ($g) {
            $dias = (int) ($g['dias'] ?? 1);
            $alvo = date('Y-m-d', strtotime("+{$dias} days"));
            $visitas = (new VisitaModel())
                ->whereIn('status', ['pendente', 'confirmada'])
                ->groupStart()
                    ->where('data_confirmada', $alvo)
                    ->orGroupStart()
                        ->where('data_confirmada IS NULL')
                        ->where('data_sugerida', $alvo)
                    ->groupEnd()
                ->groupEnd()
                ->findAll();

            foreach ($visitas as $v) {
                if ($log->jaEnviada('visita_lembrete', 'visita', (int) $v['id'])) {
                    $totais['puladas']++;
                    continue;
                }
                $resp = $svc->dispararGatilho('visita_lembrete', [
                    'codigo'       => $v['codigo'],
                    'cliente_nome' => $v['nome'],
                    'data'         => data_br($v['data_confirmada'] ?: $v['data_sugerida']),
                    'periodo'      => ($v['periodo_confirmado'] ?: $v['periodo']) === 'manha' ? 'manhã' : 'tarde',
                    'endereco'     => endereco_resumo($v),
                ], [
                    'referencia_tipo' => 'visita',
                    'referencia_id'   => (int) $v['id'],
                    'cliente_telefone'=> $v['telefone'],
                    'cliente_nome'    => $v['nome'],
                ]);
                $totais[$resp['ok'] ? 'enviadas' : 'erros']++;
                CLI::write(($resp['ok'] ? '✓' : '✗') . " Lembrete visita {$v['codigo']} → {$v['telefone']}");
            }
        }

        // === Conta vencendo (X dias antes do vencimento) ===
        $g = $regua->ativaPorChave('conta_vencendo');
        if ($g) {
            $dias = (int) ($g['dias'] ?? 3);
            $alvo = date('Y-m-d', strtotime("+{$dias} days"));
            $contas = (new ContaModel())
                ->where('pago_em IS NULL', null, false)
                ->where('vencimento', $alvo)
                ->findAll();

            foreach ($contas as $c) {
                if ($log->jaEnviada('conta_vencendo', 'conta', (int) $c['id'])) {
                    $totais['puladas']++;
                    continue;
                }
                $resp = $svc->dispararGatilho('conta_vencendo', [
                    'descricao' => $c['descricao'],
                    'valor'     => moeda($c['valor']),
                    'data'      => data_br($c['vencimento']),
                ], ['referencia_tipo' => 'conta', 'referencia_id' => (int) $c['id']]);
                $totais[$resp['ok'] ? 'enviadas' : 'erros']++;
                CLI::write(($resp['ok'] ? '✓' : '✗') . " Conta vencendo: {$c['descricao']}");
            }
        }

        // === Conta vencida (vence hoje, sem pagamento) ===
        $g = $regua->ativaPorChave('conta_vencida');
        if ($g) {
            $contas = (new ContaModel())
                ->where('pago_em IS NULL', null, false)
                ->where('vencimento', $hoje)
                ->findAll();

            foreach ($contas as $c) {
                if ($log->jaEnviada('conta_vencida', 'conta', (int) $c['id'])) {
                    $totais['puladas']++;
                    continue;
                }
                $resp = $svc->dispararGatilho('conta_vencida', [
                    'descricao' => $c['descricao'],
                    'valor'     => moeda($c['valor']),
                    'data'      => data_br($c['vencimento']),
                ], ['referencia_tipo' => 'conta', 'referencia_id' => (int) $c['id']]);
                $totais[$resp['ok'] ? 'enviadas' : 'erros']++;
                CLI::write(($resp['ok'] ? '✓' : '✗') . " Conta vencida: {$c['descricao']}");
            }
        }

        CLI::newLine();
        CLI::write("Concluído. Enviadas: {$totais['enviadas']} · Puladas: {$totais['puladas']} · Erros: {$totais['erros']}", 'green');
    }
}
