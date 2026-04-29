<?php

namespace Config;

use App\Filters\AdminApenas;
use App\Filters\AdminAuth;
use App\Filters\ClienteAuth;
use App\Filters\HeadersExtras;
use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseFilters
{
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors'          => Cors::class,
        'forcehttps'    => ForceHTTPS::class,
        'pagecache'     => PageCache::class,
        'performance'   => PerformanceMetrics::class,
        'adminAuth'     => AdminAuth::class,
        'adminApenas'   => AdminApenas::class,
        'clienteAuth'   => ClienteAuth::class,
        'headersExtras' => HeadersExtras::class,
    ];

    public array $required = [
        'before' => [
            'forcehttps',
            'pagecache',
        ],
        'after' => [
            'pagecache',
            'performance',
            'toolbar',
        ],
    ];

    public array $globals = [
        'before' => [
            'csrf' => ['except' => ['api/*']],
            'invalidchars',
        ],
        'after' => [
            'secureheaders',
            'headersExtras',
        ],
    ];

    public array $methods = [];

    public array $filters = [
        'adminAuth'   => ['before' => ['admin', 'admin/*']],
        'adminApenas' => ['before' => [
            'admin/usuarios', 'admin/usuarios/*',
            'admin/configuracoes', 'admin/configuracoes/*',
            'admin/sistema', 'admin/sistema/*',
            'admin/whatsapp', 'admin/whatsapp/config', 'admin/whatsapp/instancia/*',
            'admin/whatsapp/regua', 'admin/whatsapp/regua/*',
            'admin/whatsapp/mensagens',
            'admin/produtos', 'admin/produtos/*',
            'admin/categorias', 'admin/categorias/*',
            'admin/grupos-opcoes', 'admin/grupos-opcoes/*',
            'admin/clientes', 'admin/clientes/*',
            'admin/contas', 'admin/contas/*',
            'admin/orcamentos/criar',
            'admin/orcamentos/salvar',
            'admin/orcamentos/responder/*',
            'admin/orcamentos/atualizar-itens/*',
            'admin/orcamentos/entrega/*',
            'admin/orcamentos/status/*',
            'admin/pedidos/gerar/*',
            'admin/pedidos/atualizar/*',
            'admin/pedidos/pagamento/*',
        ]],
        'clienteAuth' => ['before' => [
            'cliente',
            'cliente/orcamentos', 'cliente/orcamentos/*',
            'cliente/perfil', 'cliente/perfil/*',
            'cliente/pedidos', 'cliente/pedidos/*',
            'cliente/visitas', 'cliente/visitas/*',
        ]],
    ];
}
