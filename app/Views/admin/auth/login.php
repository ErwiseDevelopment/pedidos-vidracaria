<?php
$cfg = config_site();
$nomeSite = $cfg['site_nome'] ?? 'Vidraçaria';
$slogan = $cfg['site_slogan'] ?? 'Vidros sob medida com qualidade';
$cor = $cfg['cor_primaria'] ?? '#0ea5e9';
$logo = upload_url($cfg['logo'] ?? null);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — <?= esc($nomeSite) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; -webkit-font-smoothing: antialiased; }
        .ring-brand:focus { outline: none; box-shadow: 0 0 0 3px <?= esc($cor) ?>33; border-color: <?= esc($cor) ?>; }
        .btn-brand { background: <?= esc($cor) ?>; }
        .btn-brand:hover { filter: brightness(0.92); }
        .gradient-side { background: linear-gradient(135deg, <?= esc($cor) ?> 0%, #1e293b 100%); }
        .pattern-dots { background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.15) 1px, transparent 0); background-size: 24px 24px; }
    </style>
</head>
<body class="min-h-screen bg-slate-50">

<div class="min-h-screen flex">
    <div class="hidden lg:flex lg:w-1/2 gradient-side relative overflow-hidden">
        <div class="absolute inset-0 pattern-dots opacity-30"></div>
        <div class="relative z-10 flex flex-col justify-between p-12 text-white">
            <div class="flex items-center gap-3">
                <?php if ($logo): ?>
                    <img src="<?= esc($logo) ?>" alt="" class="h-10 w-10 rounded-lg bg-white/10 p-1 object-contain">
                <?php else: ?>
                    <div class="h-10 w-10 rounded-lg bg-white/15 backdrop-blur flex items-center justify-center font-bold text-lg">
                        <?= esc(mb_substr($nomeSite, 0, 1)) ?>
                    </div>
                <?php endif; ?>
                <span class="font-bold text-lg"><?= esc($nomeSite) ?></span>
            </div>

            <div class="max-w-md">
                <h2 class="text-4xl font-bold leading-tight mb-3">Painel administrativo</h2>
                <p class="text-white/80 text-lg leading-relaxed">
                    Gerencie produtos, orçamentos e clientes em um só lugar.
                </p>
                <div class="grid grid-cols-3 gap-4 mt-10">
                    <div class="bg-white/10 backdrop-blur rounded-xl p-4 border border-white/10">
                        <svg class="h-6 w-6 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        <div class="text-xs text-white/80">Orçamentos</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur rounded-xl p-4 border border-white/10">
                        <svg class="h-6 w-6 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                        <div class="text-xs text-white/80">Catálogo</div>
                    </div>
                    <div class="bg-white/10 backdrop-blur rounded-xl p-4 border border-white/10">
                        <svg class="h-6 w-6 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <div class="text-xs text-white/80">Configurações</div>
                    </div>
                </div>
            </div>

            <div class="text-xs text-white/50">© <?= date('Y') ?> <?= esc($nomeSite) ?></div>
        </div>
    </div>

    <div class="flex-1 flex items-center justify-center p-6 lg:p-12">
        <div class="w-full max-w-md">
            <div class="lg:hidden flex items-center gap-3 mb-8">
                <?php if ($logo): ?>
                    <img src="<?= esc($logo) ?>" alt="" class="h-10 w-10 rounded-lg object-contain">
                <?php else: ?>
                    <div class="h-10 w-10 rounded-lg flex items-center justify-center font-bold text-white" style="background: <?= esc($cor) ?>">
                        <?= esc(mb_substr($nomeSite, 0, 1)) ?>
                    </div>
                <?php endif; ?>
                <span class="font-bold text-lg text-slate-900"><?= esc($nomeSite) ?></span>
            </div>

            <h1 class="text-3xl font-bold text-slate-900 mb-2">Bem-vindo de volta</h1>
            <p class="text-slate-500 mb-8">Faça login para acessar o painel.</p>

            <?php if (session()->getFlashdata('erro')): ?>
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-4 text-sm flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <?= esc(session()->getFlashdata('erro')) ?>
                </div>
            <?php endif; ?>
            <?php if (session()->getFlashdata('msg')): ?>
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 rounded-xl mb-4 text-sm"><?= esc(session()->getFlashdata('msg')) ?></div>
            <?php endif; ?>

            <form method="post" action="<?= base_url('admin/login') ?>" class="space-y-4">
                <?= csrf_field() ?>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">E-mail</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </span>
                        <input type="email" name="email" required autofocus
                               class="w-full pl-11 pr-4 py-3 border border-slate-200 bg-slate-50 rounded-xl text-slate-900 placeholder-slate-400 ring-brand transition"
                               placeholder="seu@email.com">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Senha</label>
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                        </span>
                        <input type="password" name="senha" required
                               class="w-full pl-11 pr-4 py-3 border border-slate-200 bg-slate-50 rounded-xl text-slate-900 placeholder-slate-400 ring-brand transition"
                               placeholder="••••••••">
                    </div>
                </div>
                <button class="w-full btn-brand text-white font-semibold py-3 rounded-xl transition shadow-sm">
                    Entrar no painel
                </button>
            </form>

            <div class="text-center mt-8">
                <a href="<?= base_url('/') ?>" class="text-sm text-slate-500 hover:text-slate-900 inline-flex items-center gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Voltar ao site
                </a>
            </div>
        </div>
    </div>
</div>

</body>
</html>
