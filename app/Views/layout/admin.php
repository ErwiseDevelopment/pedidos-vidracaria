<?php
$cfg = config_site();
$nomeSite = $cfg['site_nome'] ?? 'Vidraçaria';
$corPrimaria = $cfg['cor_primaria'] ?? '#0ea5e9';
$logo = upload_url($cfg['logo'] ?? null);
$admin = admin_atual();
$rota = trim(service('request')->getUri()->getPath(), '/');
$rota = preg_replace('#^index\.php/#', '', $rota);

$itemAtivo = function ($prefixo) use ($rota) {
    if ($prefixo === 'admin' && $rota === 'admin') return true;
    if ($prefixo !== 'admin' && str_starts_with($rota, $prefixo)) return true;
    return false;
};

$itens = [
    ['rota' => 'admin',                  'titulo' => 'Dashboard',         'icone' => 'home',     'vidraceiro' => true],
    ['rota' => 'admin/pedidos',          'titulo' => 'Pedidos',           'icone' => 'box',      'vidraceiro' => true],
    ['rota' => 'admin/orcamentos',       'titulo' => 'Orçamentos',        'icone' => 'document', 'vidraceiro' => true],
    ['rota' => 'admin/visitas',          'titulo' => 'Visitas técnicas',  'icone' => 'pin',      'vidraceiro' => true],
    ['rota' => 'admin/contas',           'titulo' => 'Financeiro',        'icone' => 'cash',     'vidraceiro' => false],
    ['rota' => 'admin/produtos',         'titulo' => 'Produtos',          'icone' => 'cube',     'vidraceiro' => false],
    ['rota' => 'admin/grupos-opcoes',    'titulo' => 'Grupos de opções',  'icone' => 'layers',   'vidraceiro' => false],
    ['rota' => 'admin/categorias',       'titulo' => 'Categorias',        'icone' => 'tag',      'vidraceiro' => false],
    ['rota' => 'admin/clientes',         'titulo' => 'Clientes',          'icone' => 'users',    'vidraceiro' => false],
    ['rota' => 'admin/usuarios',         'titulo' => 'Usuários',          'icone' => 'shield',   'vidraceiro' => false],
    ['rota' => 'admin/whatsapp',         'titulo' => 'WhatsApp',          'icone' => 'chat',     'vidraceiro' => false],
    ['rota' => 'admin/configuracoes',    'titulo' => 'Configurações',     'icone' => 'cog',      'vidraceiro' => false],
    ['rota' => 'admin/sistema',          'titulo' => 'Sistema',           'icone' => 'server',   'vidraceiro' => false],
];

if (is_vidraceiro()) {
    $itens = array_values(array_filter($itens, fn($i) => $i['vidraceiro']));
}

$icones = [
    'home'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>',
    'document' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
    'cube'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>',
    'tag'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>',
    'users'    => '<path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>',
    'shield'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>',
    'cog'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>',
    'layers'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 11l-7-7-7 7M19 18l-7-7-7 7"/>',
    'box'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>',
    'cash'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>',
    'pin'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>',
    'chat'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>',
    'server'   => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 12H3v8a2 2 0 002 2h14a2 2 0 002-2v-8h-2M5 12V6a2 2 0 012-2h10a2 2 0 012 2v6M5 12h14M9 16h.01M9 20h.01"/>',
];
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= esc($titulo ?? 'Admin') ?> — <?= esc($nomeSite) ?></title>

    <link rel="manifest" href="<?= base_url('manifest_admin.json') ?>">
    <meta name="theme-color" content="<?= esc($corPrimaria) ?>">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="<?= esc($nomeSite) ?>">
    <?php $fav = !empty($cfg['favicon']) ? upload_url($cfg['favicon']) : base_url('icons/icon.svg'); ?>
    <link rel="apple-touch-icon" href="<?= esc($fav) ?>">
    <link rel="icon" href="<?= esc($fav) ?>">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { theme: { extend: { colors: { brand: '<?= esc($corPrimaria) ?>' } } } };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }
        .nav-item { transition: all .15s ease; }
        .nav-item:hover { background: #f1f5f9; color: #0f172a; }
        .nav-item.active { background: <?= esc($corPrimaria) ?>14; color: <?= esc($corPrimaria) ?>; font-weight: 600; }
        .nav-item.active svg { color: <?= esc($corPrimaria) ?>; }
        .nav-item.active::before { content: ''; position: absolute; left: 0; top: 8px; bottom: 8px; width: 3px; border-radius: 0 4px 4px 0; background: <?= esc($corPrimaria) ?>; }
        .btn-brand { background: <?= esc($corPrimaria) ?>; color: white; }
        .btn-brand:hover { filter: brightness(0.92); }
        .ring-brand:focus { outline: none; box-shadow: 0 0 0 3px <?= esc($corPrimaria) ?>33; border-color: <?= esc($corPrimaria) ?>; }
        .text-brand { color: <?= esc($corPrimaria) ?>; }
        .bg-brand { background: <?= esc($corPrimaria) ?>; }
        .bg-brand-soft { background: <?= esc($corPrimaria) ?>14; }
        .scrollbar-thin::-webkit-scrollbar { width: 6px; }
        .scrollbar-thin::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen text-slate-800">

<div class="flex min-h-screen">
    <aside id="sidebar" class="bg-white border-r border-slate-200 w-64 flex-shrink-0 hidden md:flex flex-col fixed md:sticky top-0 h-screen z-30">
        <div class="px-5 py-5 border-b border-slate-100 flex items-center gap-3">
            <?php if ($logo): ?>
                <img src="<?= esc($logo) ?>" alt="" class="h-9 w-9 rounded-lg object-cover">
            <?php else: ?>
                <div class="h-9 w-9 rounded-lg bg-brand text-white flex items-center justify-center font-bold text-sm">
                    <?= esc(mb_substr($nomeSite, 0, 1)) ?>
                </div>
            <?php endif; ?>
            <div class="flex-1 min-w-0">
                <div class="font-bold text-slate-900 text-sm leading-tight truncate"><?= esc($nomeSite) ?></div>
                <div class="text-xs text-slate-500"><?= is_vidraceiro() ? 'Painel vidraceiro' : 'Painel admin' ?></div>
            </div>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-0.5 overflow-y-auto scrollbar-thin">
            <?php foreach ($itens as $item): $ativo = $itemAtivo($item['rota']); ?>
                <a href="<?= base_url($item['rota']) ?>"
                   class="nav-item relative flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-slate-600 <?= $ativo ? 'active' : '' ?>">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <?= $icones[$item['icone']] ?? '' ?>
                    </svg>
                    <span><?= esc($item['titulo']) ?></span>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="px-3 py-3 border-t border-slate-100">
            <div class="flex items-center gap-3 px-2 py-2 rounded-lg hover:bg-slate-50">
                <div class="h-9 w-9 rounded-full bg-gradient-to-br from-slate-700 to-slate-900 text-white flex items-center justify-center font-semibold text-sm">
                    <?= esc(mb_substr($admin['nome'] ?? 'A', 0, 1)) ?>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="text-sm font-medium text-slate-900 truncate"><?= esc($admin['nome'] ?? '') ?></div>
                    <a href="<?= base_url('admin/sair') ?>" class="text-xs text-slate-500 hover:text-brand">Sair</a>
                </div>
                <a href="<?= base_url('/') ?>" target="_blank" rel="noopener" class="p-1.5 hover:bg-slate-100 rounded text-slate-400 hover:text-slate-700" title="Ver site">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
            </div>
        </div>
    </aside>

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-white/80 backdrop-blur border-b border-slate-200 sticky top-0 z-20">
            <div class="flex items-center justify-between px-4 md:px-8 py-3">
                <div class="flex items-center gap-3">
                    <button id="toggle-sidebar" class="md:hidden p-2 hover:bg-slate-100 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div>
                        <div class="text-xs text-slate-500">Painel</div>
                        <h1 class="text-lg font-bold text-slate-900 leading-tight"><?= esc($titulo ?? 'Admin') ?></h1>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <a href="<?= base_url('/') ?>" target="_blank" rel="noopener" class="hidden sm:flex items-center gap-2 px-3 py-1.5 text-sm text-slate-600 hover:text-slate-900 hover:bg-slate-100 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        Ver site
                    </a>
                </div>
            </div>
        </header>

        <main class="flex-1 p-4 md:p-8">
            <?php if (session()->getFlashdata('msg')): ?>
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <?= esc(session()->getFlashdata('msg')) ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('erro')): ?>
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <?= esc(session()->getFlashdata('erro')) ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('errores')): ?>
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-4">
                    <ul class="list-disc list-inside text-sm space-y-1">
                    <?php foreach ((array) session()->getFlashdata('errores') as $e): ?>
                        <li><?= esc($e) ?></li>
                    <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('conteudo') ?>
        </main>
    </div>
</div>

<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('<?= base_url('sw.js') ?>').catch(() => {});
    });
}

document.getElementById('toggle-sidebar')?.addEventListener('click', () => {
    const s = document.getElementById('sidebar');
    s.classList.toggle('hidden');
    s.classList.toggle('flex');
});

document.querySelectorAll('[data-doc-toggle]').forEach(wrap => {
    const btn = wrap.querySelector('.btn-toggle-doc');
    if (!btn) return;
    btn.addEventListener('click', () => {
        const oculto = wrap.querySelector('.doc-real').classList.contains('hidden');
        wrap.querySelector('.doc-real').classList.toggle('hidden');
        wrap.querySelector('.doc-mask').classList.toggle('hidden');
        btn.textContent = oculto ? 'ocultar' : 'mostrar';
    });
});
</script>
</body>
</html>
