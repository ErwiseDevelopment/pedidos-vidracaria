<?php
$nomeSite = $cfg['site_nome'] ?? 'Vidraçaria';
$logo = upload_url($cfg['logo'] ?? null);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Croqui — Pedido <?= esc($pedido['codigo']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .quadriculado {
            background-color: #ffffff;
            background-image:
                linear-gradient(to right, #cbd5e1 1px, transparent 1px),
                linear-gradient(to bottom, #cbd5e1 1px, transparent 1px),
                linear-gradient(to right, #e2e8f0 1px, transparent 1px),
                linear-gradient(to bottom, #e2e8f0 1px, transparent 1px);
            background-size: 50px 50px, 50px 50px, 10px 10px, 10px 10px;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: white; }
            .pagina { box-shadow: none !important; margin: 0; padding: 0; max-width: none; }
        }
        @page { size: A4; margin: 0; }
    </style>
</head>
<body class="bg-slate-100">

<div class="no-print sticky top-0 bg-white border-b border-slate-200 px-6 py-3 flex items-center justify-between z-10">
    <a href="<?= base_url('admin/pedidos/' . $pedido['id']) ?>" class="text-sm text-slate-600 hover:text-slate-900 inline-flex items-center gap-1">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Voltar
    </a>
    <div class="flex items-center gap-2">
        <select id="folhas" class="text-sm border border-slate-200 rounded-lg px-3 py-2">
            <option value="1">1 folha</option>
            <option value="2" selected>2 folhas</option>
            <option value="3">3 folhas</option>
            <option value="4">4 folhas</option>
        </select>
        <button onclick="window.print()" class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-2 rounded-lg text-sm font-semibold inline-flex items-center gap-2">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Imprimir
        </button>
    </div>
</div>

<div id="folhas-container">
<?php for ($f = 1; $f <= 4; $f++): ?>
<div class="pagina folha-croqui max-w-[21cm] min-h-[29.7cm] mx-auto bg-white shadow-lg my-4 break-after-page" data-folha="<?= $f ?>" style="<?= $f > 2 ? 'display:none' : '' ?>">

    <header class="border-b-2 border-slate-900 px-6 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <?php if ($logo): ?>
                <img src="<?= esc($logo) ?>" alt="" class="h-10 w-auto">
            <?php endif; ?>
            <div>
                <div class="font-extrabold text-base"><?= esc($nomeSite) ?></div>
                <div class="text-[10px] text-slate-500 leading-tight">
                    <?php if (!empty($cfg['contato_telefone'])): ?>Tel: <?= esc($cfg['contato_telefone']) ?> · <?php endif; ?>
                    <?php if (!empty($cfg['contato_email'])): ?><?= esc($cfg['contato_email']) ?><?php endif; ?>
                </div>
            </div>
        </div>
        <div class="text-right">
            <div class="text-[10px] uppercase tracking-wider text-slate-500 font-semibold">Pedido</div>
            <div class="font-extrabold text-lg"><?= esc($pedido['codigo']) ?></div>
            <div class="text-[10px] text-slate-500"><?= esc(mb_strimwidth($pedido['nome'], 0, 30, '...')) ?> · Folha <?= $f ?></div>
        </div>
    </header>

    <div class="quadriculado h-[26cm] m-2 border border-slate-300"></div>
</div>
<?php endfor; ?>
</div>

<script>
document.getElementById('folhas')?.addEventListener('change', (e) => {
    const n = parseInt(e.target.value);
    document.querySelectorAll('.folha-croqui').forEach(f => {
        f.style.display = parseInt(f.dataset.folha) <= n ? '' : 'none';
    });
});
</script>

</body>
</html>
