<?php

namespace App\Services;

use App\Models\ConfiguracaoModel;
use App\Models\MensagemWhatsappModel;
use App\Models\ReguaWhatsappModel;
use App\Models\UsuarioModel;

class WhatsappService
{
    private string $apiUrl;
    private string $apiKey;
    private string $instancia;
    private bool   $ativo;

    public function __construct()
    {
        $cfg = config_site();
        $this->apiUrl    = rtrim((string) (env('whatsapp.api_url') ?: 'https://api.meucorte.app.br'), '/');
        $this->apiKey    = (string) (env('whatsapp.api_key') ?: '');
        $this->instancia = $cfg['whatsapp_instancia'] ?? '';
        $this->ativo     = (string) ($cfg['whatsapp_ativo'] ?? '0') === '1';
    }

    public function credenciaisOk(): bool
    {
        return $this->apiUrl !== '' && $this->apiKey !== '';
    }

    public function ativo(): bool
    {
        return $this->ativo && $this->instancia !== '' && $this->apiKey !== '';
    }

    public function instanciaNome(): string
    {
        return $this->instancia;
    }

    /** Cria nova instância na Evolution API. */
    public function criarInstancia(string $nome): array
    {
        $resp = $this->request('POST', '/instance/create', [
            'instanceName' => $nome,
            'qrcode'       => true,
            'integration'  => 'WHATSAPP-BAILEYS',
        ]);

        if (!empty($resp['ok']) && !empty($resp['data']['instance']['instanceName'])) {
            $cfgModel = new ConfiguracaoModel();
            $cfgModel->definir('whatsapp_instancia', $resp['data']['instance']['instanceName']);
            $token = is_array($resp['data']['hash'] ?? null) ? ($resp['data']['hash']['apikey'] ?? '') : ($resp['data']['hash'] ?? '');
            $cfgModel->definir('whatsapp_instancia_token', (string) $token);
            config_site_reset();
        }

        return $resp;
    }

    public function deletarInstancia(): array
    {
        if (! $this->instancia) return ['ok' => false, 'erro' => 'Sem instância configurada.'];
        $resp = $this->request('DELETE', '/instance/delete/' . urlencode($this->instancia));

        if (!empty($resp['ok'])) {
            $cfg = new ConfiguracaoModel();
            $cfg->definir('whatsapp_instancia', '');
            $cfg->definir('whatsapp_instancia_token', '');
            $cfg->definir('whatsapp_ativo', '0');
            config_site_reset();
        }
        return $resp;
    }

    /** Status de conexão (open / connecting / close). */
    public function status(): array
    {
        if (! $this->instancia) return ['ok' => false, 'state' => 'no_instance'];
        $resp = $this->request('GET', '/instance/connectionState/' . urlencode($this->instancia));
        $resp['state'] = $resp['data']['instance']['state'] ?? ($resp['data']['state'] ?? 'unknown');
        return $resp;
    }

    /** Retorna QR code (base64) para conectar a instância. */
    public function qrCode(): array
    {
        if (! $this->instancia) return ['ok' => false, 'erro' => 'Sem instância configurada.'];
        $resp = $this->request('GET', '/instance/connect/' . urlencode($this->instancia));
        $resp['qr_base64'] = $resp['data']['base64'] ?? ($resp['data']['qrcode']['base64'] ?? null);
        return $resp;
    }

    /** Envia mensagem de texto. Loga sempre. */
    public function enviarTexto(string $numero, string $texto, array $contexto = []): array
    {
        $log = new MensagemWhatsappModel();
        $registro = array_merge([
            'destinatario'    => preg_replace('/\D/', '', $numero),
            'destino'         => 'cliente',
            'texto'           => $texto,
            'origem'          => 'manual',
            'gatilho'         => null,
            'referencia_tipo' => null,
            'referencia_id'   => null,
            'usuario_id'      => null,
            'destinatario_nome' => null,
            'status'          => 'fila',
        ], $contexto);

        if (! $this->ativo()) {
            $registro['status'] = 'erro';
            $registro['resposta_api'] = 'Integração WhatsApp inativa ou sem instância configurada.';
            $log->insert($registro);
            return ['ok' => false, 'erro' => $registro['resposta_api']];
        }

        $numeroLimpo = telefone_normalizado($numero);
        if (! $numeroLimpo) {
            $registro['status'] = 'erro';
            $registro['resposta_api'] = 'Número inválido.';
            $log->insert($registro);
            return ['ok' => false, 'erro' => $registro['resposta_api']];
        }
        $registro['destinatario'] = $numeroLimpo;

        $resp = $this->request('POST', '/message/sendText/' . urlencode($this->instancia), [
            'number' => $numeroLimpo,
            'text'   => $texto,
        ]);

        if (!empty($resp['ok'])) {
            $registro['status']       = 'enviada';
            $registro['enviada_em']   = date('Y-m-d H:i:s');
            $registro['resposta_api'] = json_encode($resp['data']);
        } else {
            $registro['status']       = 'erro';
            $registro['resposta_api'] = $resp['erro'] ?? json_encode($resp['data'] ?? null);
        }

        $log->insert($registro);
        return $resp;
    }

    /**
     * Dispara um gatilho da régua. Substitui variáveis e envia.
     *
     * @param string $chave  Chave do gatilho (visita_confirmada, etc.)
     * @param array  $vars   Variáveis para substituição: ['cliente_nome' => ..., 'codigo' => ...]
     * @param array  $opcoes ['cliente_telefone' => '...', 'referencia_tipo' => 'visita', 'referencia_id' => 1, 'apenas_uma_vez' => true]
     */
    public function dispararGatilho(string $chave, array $vars, array $opcoes = []): array
    {
        if (! $this->ativo()) {
            return ['ok' => false, 'erro' => 'WhatsApp inativo'];
        }

        $regua = (new ReguaWhatsappModel())->ativaPorChave($chave);
        if (! $regua) return ['ok' => false, 'erro' => 'Gatilho inativo ou inexistente.'];

        $apenasUmaVez = $opcoes['apenas_uma_vez'] ?? true;
        $tipo = $opcoes['referencia_tipo'] ?? null;
        $id   = $opcoes['referencia_id'] ?? null;

        if ($apenasUmaVez && $tipo && $id && (new MensagemWhatsappModel())->jaEnviada($chave, $tipo, (int) $id)) {
            return ['ok' => false, 'erro' => 'Já enviada antes.', 'duplicada' => true];
        }

        $cfg = config_site();
        $vars = array_merge([
            'site_nome' => $cfg['site_nome'] ?? 'Vidraçaria',
        ], $vars);

        $texto = self::interpolar($regua['template'], $vars);

        $destinos = $this->resolverDestinos($regua['destino'], $opcoes);
        if (empty($destinos)) return ['ok' => false, 'erro' => 'Sem destinatário com WhatsApp configurado.'];

        $resultados = [];
        foreach ($destinos as $d) {
            $resultados[] = $this->enviarTexto($d['numero'], $texto, [
                'destinatario_nome' => $d['nome'] ?? null,
                'destino'           => $regua['destino'],
                'origem'            => 'automatico',
                'gatilho'           => $chave,
                'referencia_tipo'   => $tipo,
                'referencia_id'     => $id,
                'usuario_id'        => $d['usuario_id'] ?? null,
            ]);
        }

        $algumOk = (bool) array_filter($resultados, fn($r) => !empty($r['ok']));
        return ['ok' => $algumOk, 'resultados' => $resultados];
    }

    private function resolverDestinos(string $destino, array $opcoes): array
    {
        if ($destino === 'cliente') {
            $tel = $opcoes['cliente_telefone'] ?? null;
            if (! $tel) return [];
            return [['numero' => $tel, 'nome' => $opcoes['cliente_nome'] ?? null]];
        }

        $admins = (new UsuarioModel())
            ->where('tipo', 'admin')
            ->where('situacao', 1)
            ->where('recebe_notificacoes', 1)
            ->where('whatsapp IS NOT NULL', null, false)
            ->where("whatsapp != ''", null, false)
            ->findAll();

        return array_map(fn($a) => [
            'numero'     => $a['whatsapp'],
            'nome'       => $a['nome'],
            'usuario_id' => $a['id'],
        ], $admins);
    }

    public static function interpolar(string $template, array $vars): string
    {
        $busca = []; $sub = [];
        foreach ($vars as $k => $v) {
            $busca[] = '{' . $k . '}';
            $sub[]   = (string) $v;
        }
        return str_replace($busca, $sub, $template);
    }

    private function request(string $metodo, string $endpoint, ?array $body = null): array
    {
        $url = $this->apiUrl . $endpoint;
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_CUSTOMREQUEST  => $metodo,
            CURLOPT_HTTPHEADER     => [
                'Content-Type: application/json',
                'apikey: ' . $this->apiKey,
            ],
        ]);
        if ($body !== null) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($body));
        }

        $raw = curl_exec($ch);
        $http = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($raw === false) {
            return ['ok' => false, 'erro' => 'Falha na conexão: ' . $err, 'http' => $http];
        }

        $data = json_decode($raw, true);
        $ok = $http >= 200 && $http < 300;

        return [
            'ok'   => $ok,
            'http' => $http,
            'data' => $data ?: $raw,
            'erro' => !$ok ? ($data['message'] ?? $data['error'] ?? "HTTP {$http}") : null,
        ];
    }
}
