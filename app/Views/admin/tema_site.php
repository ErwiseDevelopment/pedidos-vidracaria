<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<?php
$secaoLigada = function (string $chave) use ($cfg) {
    return ($cfg['home_' . $chave] ?? '1') !== '0';
};

$ligadas = array_filter(array_keys($secoes), fn($c) => $secaoLigada($c));
$presetAtivo = null;
foreach ($presets as $chave => $p) {
    if (count($ligadas) === count($p['secoes']) && empty(array_diff($ligadas, $p['secoes']))) {
        $presetAtivo = $chave;
        break;
    }
}

$tipoIcones = [
    'Catálogo'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>',
    'Conteúdo'      => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
    'Prova social'  => '<path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>',
    'Conversão'     => '<path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>',
];
?>

<div class="mb-6">
    <a href="<?= base_url('admin/configuracoes') ?>" class="text-sm text-slate-500 hover:text-brand inline-flex items-center gap-1 mb-2">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Configurações
    </a>
    <p class="text-sm text-slate-500">Escolha o que aparece na sua página inicial. O Hero (capa) e o Catálogo no menu são fixos. Tudo que está abaixo pode ser ligado ou desligado.</p>
</div>

<form method="post" action="<?= base_url('admin/configuracoes/tema/salvar') ?>">
    <?= csrf_field() ?>

    <div class="bg-white rounded-xl border border-slate-200 p-6 mb-6">
        <h2 class="font-bold text-slate-900 mb-1">Atalhos rápidos</h2>
        <p class="text-sm text-slate-500 mb-5">Aplica uma combinação pronta de seções. Você pode ajustar individualmente depois.</p>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
            <?php foreach ($presets as $chave => $p): $ativo = $presetAtivo === $chave; ?>
                <button type="submit" name="preset" value="<?= esc($chave) ?>"
                        class="text-left p-5 rounded-lg border-2 transition <?= $ativo ? 'border-brand bg-brand/5' : 'border-slate-200 hover:border-slate-400 bg-white' ?>">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="font-semibold text-slate-900"><?= esc($p['nome']) ?></span>
                        <?php if ($ativo): ?>
                            <span class="text-[10px] font-semibold uppercase tracking-wider bg-brand text-white px-1.5 py-0.5 rounded">Ativo</span>
                        <?php endif; ?>
                    </div>
                    <p class="text-sm text-slate-600 leading-relaxed mb-3"><?= esc($p['desc']) ?></p>
                    <div class="text-xs text-slate-500"><?= count($p['secoes']) ?> seções ligadas</div>
                </button>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-bold text-slate-900">Seções da home</h2>
                <p class="text-sm text-slate-500 mt-0.5">Marque as que devem aparecer na ordem em que estão listadas abaixo.</p>
            </div>
            <button class="bg-slate-900 text-white px-5 py-2 rounded-lg font-medium hover:bg-slate-800 transition text-sm">
                Salvar seleção
            </button>
        </div>

        <div class="divide-y divide-slate-100">
            <?php foreach ($secoes as $chave => $s):
                $marcado = $secaoLigada($chave);
                $icone = $tipoIcones[$s['tipo']] ?? '<path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2"/>';
            ?>
                <label class="flex items-start gap-4 p-5 hover:bg-slate-50 cursor-pointer transition">
                    <input type="checkbox" name="<?= esc($chave) ?>" value="1" <?= $marcado ? 'checked' : '' ?>
                           class="mt-1 h-5 w-5 rounded border-slate-300 text-brand focus:ring-brand">

                    <div class="flex-1 min-w-0">
                        <div class="flex items-start justify-between gap-3 flex-wrap">
                            <div>
                                <div class="font-semibold text-slate-900"><?= esc($s['nome']) ?></div>
                                <p class="text-sm text-slate-600 mt-1 leading-relaxed"><?= esc($s['desc']) ?></p>
                            </div>
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-medium uppercase tracking-wider text-slate-600 bg-slate-100 px-2 py-1 rounded whitespace-nowrap">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <?= $icone ?>
                                </svg>
                                <?= esc($s['tipo']) ?>
                            </span>
                        </div>
                    </div>
                </label>
            <?php endforeach; ?>
        </div>

        <div class="px-6 py-4 border-t border-slate-100 bg-slate-50 flex items-center justify-between gap-3 flex-wrap">
            <a href="<?= base_url('/') ?>" target="_blank" rel="noopener" class="text-sm text-slate-600 hover:text-brand inline-flex items-center gap-1.5">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                Ver site atual
            </a>
            <button class="bg-slate-900 text-white px-6 py-2.5 rounded-lg font-medium hover:bg-slate-800 transition">
                Salvar seleção
            </button>
        </div>
    </div>
</form>

<?= $this->endSection() ?>
