<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ConfiguracaoModel;

class Configuracoes extends BaseController
{
    private const PASTA_UPLOAD = FCPATH . 'uploads/';

    private array $campos = [
        'site_nome', 'site_slogan', 'site_descricao',
        'banner_titulo', 'banner_subtitulo',
        'contato_whatsapp', 'contato_telefone', 'contato_email', 'contato_endereco',
        'cor_primaria',
        'pagamento_aceita_pix', 'pagamento_aceita_cartao', 'pagamento_aceita_dinheiro',
        'pagamento_pix_chave', 'pagamento_pix_desconto_percentual',
        'pagamento_max_parcelas', 'pagamento_observacoes',
        'area_cidades_atendidas', 'area_aviso_fora_regiao',
        'home_stats_anos', 'home_stats_obras', 'home_stats_clientes',
        'home_dep1_texto', 'home_dep1_autor', 'home_dep1_cidade',
        'home_dep2_texto', 'home_dep2_autor', 'home_dep2_cidade',
        'home_dep3_texto', 'home_dep3_autor', 'home_dep3_cidade',
        'home_tema',
        // Integrações / tracking
        'tracking_gtm_id', 'tracking_ga4_id', 'tracking_meta_pixel',
        'tracking_search_console', 'tracking_rd_token', 'tracking_hotjar_id',
        'tracking_clarity_id', 'tracking_head_extra', 'tracking_body_extra',
    ];

    public function index()
    {
        return view('admin/configuracoes', [
            'titulo' => 'Configurações',
            'cfg'    => (new ConfiguracaoModel())->todas(),
        ]);
    }

    public function integracoes()
    {
        return view('admin/integracoes', [
            'titulo' => 'Integrações e marketing',
            'cfg'    => (new ConfiguracaoModel())->todas(),
        ]);
    }

    public function salvarIntegracoes()
    {
        $model = new ConfiguracaoModel();
        $campos = [
            'tracking_gtm_id', 'tracking_ga4_id', 'tracking_meta_pixel',
            'tracking_search_console', 'tracking_rd_token', 'tracking_hotjar_id',
            'tracking_clarity_id', 'tracking_head_extra', 'tracking_body_extra',
        ];
        foreach ($campos as $c) {
            $valor = trim((string) $this->request->getPost($c));
            $model->definir($c, $valor);
        }
        config_site_reset();
        return redirect()->to('/admin/configuracoes/integracoes')->with('msg', 'Integrações atualizadas. Verifique no site se os scripts estão carregando.');
    }

    public function tema()
    {
        return view('admin/tema_site', [
            'titulo'  => 'Conteúdo da home',
            'cfg'     => (new ConfiguracaoModel())->todas(),
            'secoes'  => self::SECOES_HOME,
            'presets' => self::PRESETS_HOME,
        ]);
    }

    public function salvarTema()
    {
        $cfgModel = new ConfiguracaoModel();

        $preset = (string) $this->request->getPost('preset');
        if ($preset !== '' && isset(self::PRESETS_HOME[$preset])) {
            // Aplica um preset: liga só as seções listadas, desliga as outras
            $ligadas = self::PRESETS_HOME[$preset]['secoes'];
            foreach (array_keys(self::SECOES_HOME) as $chave) {
                $cfgModel->definir('home_' . $chave, in_array($chave, $ligadas, true) ? '1' : '0');
            }
        } else {
            // Salva toggles individuais
            foreach (array_keys(self::SECOES_HOME) as $chave) {
                $cfgModel->definir('home_' . $chave, $this->request->getPost($chave) ? '1' : '0');
            }
        }

        config_site_reset();
        return redirect()->to('/admin/configuracoes/tema')->with('msg', 'Conteúdo da home atualizado.');
    }

    public const SECOES_HOME = [
        'secao_categorias' => [
            'nome'     => 'Categorias',
            'desc'     => 'Lista de categorias do catálogo (Portas, Janelas, Box…) com ícone.',
            'tipo'     => 'Catálogo',
        ],
        'secao_tipos' => [
            'nome'     => 'Tipos de vidro',
            'desc'     => 'Bloco educativo com 4 tipos de vidro (temperado, laminado, comum, acidato) e quando usar cada.',
            'tipo'     => 'Conteúdo',
        ],
        'secao_espessuras' => [
            'nome'     => 'Espessuras de vidro',
            'desc'     => 'Tabela com espessuras (4mm a 12mm+) e aplicação recomendada.',
            'tipo'     => 'Conteúdo',
        ],
        'secao_stats' => [
            'nome'     => 'Números (anos, obras, clientes)',
            'desc'     => 'Aparece se você preencher os campos de stats nas configurações.',
            'tipo'     => 'Prova social',
        ],
        'secao_destaques' => [
            'nome'     => 'Mais procurados',
            'desc'     => 'Grid com até 8 produtos marcados como destaque.',
            'tipo'     => 'Catálogo',
        ],
        'secao_faq' => [
            'nome'     => 'Dúvidas técnicas',
            'desc'     => '6 perguntas frequentes em formato sanfonado, em fundo escuro.',
            'tipo'     => 'Conteúdo',
        ],
        'secao_depoimentos' => [
            'nome'     => 'Depoimentos',
            'desc'     => 'Aparece se você cadastrar depoimentos nas configurações.',
            'tipo'     => 'Prova social',
        ],
        'secao_visita' => [
            'nome'     => 'CTA de visita técnica',
            'desc'     => 'Bloco escuro chamando o cliente para agendar uma visita gratuita.',
            'tipo'     => 'Conversão',
        ],
    ];

    public const PRESETS_HOME = [
        'enxuto' => [
            'nome'   => 'Enxuto',
            'desc'   => 'Só o essencial: catálogo + visita. Página curta e direta.',
            'secoes' => ['secao_categorias', 'secao_destaques', 'secao_visita'],
        ],
        'padrao' => [
            'nome'   => 'Padrão',
            'desc'   => 'Catálogo + prova social + visita. Bom equilíbrio.',
            'secoes' => ['secao_categorias', 'secao_destaques', 'secao_stats', 'secao_depoimentos', 'secao_visita'],
        ],
        'completo' => [
            'nome'   => 'Completo',
            'desc'   => 'Tudo ligado. Conteúdo educativo + catálogo + prova social.',
            'secoes' => ['secao_categorias', 'secao_tipos', 'secao_espessuras', 'secao_stats', 'secao_destaques', 'secao_faq', 'secao_depoimentos', 'secao_visita'],
        ],
    ];

    public function salvar()
    {
        $model = new ConfiguracaoModel();
        $boolFields = ['pagamento_aceita_pix', 'pagamento_aceita_cartao', 'pagamento_aceita_dinheiro'];

        foreach ($this->campos as $c) {
            $valor = $this->request->getPost($c);
            if (in_array($c, $boolFields, true)) {
                $valor = $valor ? '1' : '0';
            }
            $model->definir($c, (string) $valor);
        }

        $extImagens = ['png', 'jpg', 'jpeg', 'webp', 'gif', 'svg'];
        $mimeImagens = ['image/png', 'image/jpeg', 'image/webp', 'image/gif', 'image/svg+xml'];

        $regras = [
            'logo'    => ['exts' => $extImagens, 'mimes' => $mimeImagens, 'tamanhoMax' => 5 * 1024 * 1024],
            'banner'  => ['exts' => $extImagens, 'mimes' => $mimeImagens, 'tamanhoMax' => 8 * 1024 * 1024],
            'favicon' => ['exts' => array_merge(['ico'], $extImagens), 'mimes' => array_merge(['image/x-icon', 'image/vnd.microsoft.icon'], $mimeImagens), 'tamanhoMax' => 1024 * 1024],
        ];

        foreach ($regras as $campo => $regra) {
            $arquivo = $this->request->getFile($campo);
            if (! $arquivo || ! $arquivo->isValid() || $arquivo->hasMoved()) continue;

            $ext  = strtolower($arquivo->getExtension());
            $mime = (string) $arquivo->getMimeType();
            if (! in_array($ext, $regra['exts'], true) || ! in_array($mime, $regra['mimes'], true)) continue;
            if ($arquivo->getSize() > $regra['tamanhoMax']) continue;

            if (! is_dir(self::PASTA_UPLOAD)) mkdir(self::PASTA_UPLOAD, 0775, true);
            $atual = $model->obter($campo);
            if ($atual && is_file(self::PASTA_UPLOAD . $atual)) @unlink(self::PASTA_UPLOAD . $atual);
            $novo = $arquivo->getRandomName();
            $arquivo->move(self::PASTA_UPLOAD, $novo);
            $model->definir($campo, $novo);
        }

        return redirect()->to('/admin/configuracoes')->with('msg', 'Configurações salvas.');
    }
}
