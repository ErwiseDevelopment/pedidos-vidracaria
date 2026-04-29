<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ConfiguracaoModel;
use App\Models\MensagemWhatsappModel;
use App\Models\ReguaWhatsappModel;
use App\Services\WhatsappService;

class Whatsapp extends BaseController
{
    public function index()
    {
        $svc = new WhatsappService();
        $regua = new ReguaWhatsappModel();
        $regua->instalarPadrao();

        $cfg = config_site();
        $status = ['state' => 'no_instance'];
        if (!empty($cfg['whatsapp_instancia'])) {
            $resp = $svc->status();
            $status = ['state' => $resp['state'] ?? 'unknown', 'ok' => $resp['ok'] ?? false];
        }

        return view('admin/whatsapp/painel', [
            'titulo'   => 'WhatsApp',
            'cfg'      => $cfg,
            'status'   => $status,
            'gatilhos' => $regua->orderBy('destino', 'ASC')->orderBy('nome', 'ASC')->findAll(),
        ]);
    }

    public function salvarConfig()
    {
        (new ConfiguracaoModel())->definir('whatsapp_ativo', $this->request->getPost('whatsapp_ativo') ? '1' : '0');
        config_site_reset();
        return redirect()->to('/admin/whatsapp')->with('msg', 'Configurações salvas.');
    }

    public function criarInstancia()
    {
        $cfg = config_site();
        $sugestao = slugify((string) ($cfg['site_nome'] ?? 'vidracaria'));
        $nomeBase = preg_replace('/[^a-z0-9_]/', '_', strtolower($sugestao)) ?: 'vidracaria';
        $nome     = $nomeBase . '_' . substr(bin2hex(random_bytes(2)), 0, 4);

        $svc = new WhatsappService();
        $resp = $svc->criarInstancia($nome);

        if (!empty($resp['ok'])) {
            return redirect()->to('/admin/whatsapp')->with('msg', 'Instância criada: ' . $nome . '. Escaneie o QR code para conectar.');
        }

        return redirect()->to('/admin/whatsapp')->with('erro', 'Falha: ' . ($resp['erro'] ?? 'erro desconhecido'));
    }

    public function deletarInstancia()
    {
        $resp = (new WhatsappService())->deletarInstancia();
        if (!empty($resp['ok'])) return redirect()->to('/admin/whatsapp')->with('msg', 'Instância removida.');
        return redirect()->to('/admin/whatsapp')->with('erro', 'Falha: ' . ($resp['erro'] ?? 'erro'));
    }

    public function qrcode()
    {
        $resp = (new WhatsappService())->qrCode();
        return $this->response->setJSON([
            'ok'  => $resp['ok'] ?? false,
            'qr'  => $resp['qr_base64'] ?? null,
            'erro'=> $resp['erro'] ?? null,
        ]);
    }

    public function statusJson()
    {
        $resp = (new WhatsappService())->status();
        return $this->response->setJSON([
            'ok'    => $resp['ok'] ?? false,
            'state' => $resp['state'] ?? 'unknown',
        ]);
    }

    public function regua()
    {
        $regua = new ReguaWhatsappModel();
        $regua->instalarPadrao();

        $aba = $this->request->getGet('aba') === 'admin' ? 'admin' : 'cliente';

        $todos = $regua->orderBy('nome', 'ASC')->findAll();
        $gatilhos = array_values(array_filter($todos, fn($g) => $g['destino'] === $aba));
        $totais = [
            'cliente' => count(array_filter($todos, fn($g) => $g['destino'] === 'cliente')),
            'admin'   => count(array_filter($todos, fn($g) => $g['destino'] === 'admin')),
        ];

        return view('admin/whatsapp/regua', [
            'titulo'   => 'Régua de comunicação',
            'gatilhos' => $gatilhos,
            'aba'      => $aba,
            'totais'   => $totais,
        ]);
    }

    public function reguaSalvar(int $id)
    {
        $r = (new ReguaWhatsappModel())->find($id);
        if (! $r) return redirect()->to('/admin/whatsapp/regua');

        (new ReguaWhatsappModel())->update($id, [
            'template' => (string) $this->request->getPost('template'),
            'ativo'    => $this->request->getPost('ativo') ? 1 : 0,
            'dias'     => max(0, (int) $this->request->getPost('dias')),
        ]);

        return redirect()->to('/admin/whatsapp/regua')->with('msg', 'Gatilho atualizado.');
    }

    public function mensagens()
    {
        $aba = $this->request->getGet('aba') === 'admin' ? 'admin' : 'cliente';
        $model = new MensagemWhatsappModel();

        $mensagens = $model->where('destino', $aba)
                           ->orderBy('id', 'DESC')
                           ->findAll(200);

        $totais = [
            'cliente' => $model->where('destino', 'cliente')->countAllResults(),
            'admin'   => $model->where('destino', 'admin')->countAllResults(),
        ];

        return view('admin/whatsapp/mensagens', [
            'titulo'    => 'Mensagens enviadas',
            'mensagens' => $mensagens,
            'aba'       => $aba,
            'totais'    => $totais,
        ]);
    }

    public function enviarManual()
    {
        $numero = (string) $this->request->getPost('numero');
        $texto  = (string) $this->request->getPost('texto');
        $tipo   = (string) $this->request->getPost('referencia_tipo');
        $id     = (int)    $this->request->getPost('referencia_id');
        $voltar = (string) $this->request->getPost('voltar') ?: '/admin/whatsapp/mensagens';

        if (trim($texto) === '') {
            return redirect()->to($voltar)->with('erro', 'Mensagem vazia.');
        }

        $resp = (new WhatsappService())->enviarTexto($numero, $texto, [
            'origem'          => 'manual',
            'destino'         => 'cliente',
            'referencia_tipo' => $tipo ?: null,
            'referencia_id'   => $id ?: null,
            'usuario_id'      => (int) session()->get('admin_id') ?: null,
        ]);

        if (!empty($resp['ok'])) {
            return redirect()->to($voltar)->with('msg', 'Mensagem enviada.');
        }
        return redirect()->to($voltar)->with('erro', 'Falha ao enviar: ' . ($resp['erro'] ?? 'erro'));
    }
}
