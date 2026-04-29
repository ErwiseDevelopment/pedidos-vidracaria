<?php
$cliente = cliente_atual();
$rota = trim(service('request')->getUri()->getPath(), '/');
$rota = preg_replace('#^index\.php/#', '', $rota);

$ativo = function ($prefixo) use ($rota) {
    if ($prefixo === 'cliente' && ($rota === 'cliente' || $rota === '')) return true;
    return $rota === $prefixo;
};

$itens = [
    ['rota' => 'cliente',             'titulo' => 'Início',      'icone' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>'],
    ['rota' => 'cliente/orcamentos',  'titulo' => 'Orçamentos',  'icone' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>'],
    ['rota' => 'cliente/pedidos',     'titulo' => 'Pedidos',     'icone' => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>'],
    ['rota' => 'cliente/visitas',     'titulo' => 'Visitas',     'icone' => '<path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>'],
    ['rota' => 'cliente/perfil',      'titulo' => 'Perfil',      'icone' => '<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>'],
];
?>

<div class="bg-white border-b border-slate-200 mb-6 -mt-4">
    <div class="max-w-5xl mx-auto px-4 pt-6 pb-3">
        <div class="flex items-center justify-between flex-wrap gap-3 mb-4">
            <div class="flex items-center gap-3">
                <div class="h-12 w-12 rounded-full bg-gradient-to-br from-brand to-slate-800 text-white flex items-center justify-center font-bold text-lg flex-shrink-0">
                    <?= esc(mb_substr($cliente['nome'] ?? 'C', 0, 1)) ?>
                </div>
                <div>
                    <div class="text-xs text-slate-500">Olá,</div>
                    <div class="font-bold text-lg text-slate-900"><?= esc(explode(' ', $cliente['nome'] ?? '')[0]) ?></div>
                </div>
            </div>
            <a href="<?= base_url('cliente/sair') ?>" class="text-sm text-slate-500 hover:text-slate-900 inline-flex items-center gap-1">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                Sair
            </a>
        </div>

        <nav class="flex gap-1 overflow-x-auto -mx-1 px-1 pb-1">
            <?php foreach ($itens as $item): $isAtivo = $ativo($item['rota']); ?>
                <a href="<?= base_url($item['rota']) ?>"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition <?= $isAtivo ? 'bg-brand text-white shadow-sm' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' ?>">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><?= $item['icone'] ?></svg>
                    <?= esc($item['titulo']) ?>
                </a>
            <?php endforeach; ?>
        </nav>
    </div>
</div>
