<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<?php
$icones = [
    'box-frontal' => '<rect x="6" y="4" width="12" height="16" rx="1" stroke="currentColor" stroke-width="1.5" fill="none"/><line x1="6" y1="12" x2="18" y2="12" stroke="currentColor" stroke-width="1.5" opacity="0.4"/>',
    'box-l'       => '<path d="M5 4 L5 20 L13 20 L13 13 L19 13 L19 4 Z" stroke="currentColor" stroke-width="1.5" fill="none"/>',
    'box-u'       => '<path d="M4 4 L4 20 L20 20 L20 4 M4 4 L4 12 M20 4 L20 12 M4 12 L20 12" stroke="currentColor" stroke-width="1.5" fill="none"/>',
    'janela'      => '<rect x="4" y="5" width="16" height="14" rx="1" stroke="currentColor" stroke-width="1.5" fill="none"/><line x1="12" y1="5" x2="12" y2="19" stroke="currentColor" stroke-width="1.5"/><line x1="4" y1="12" x2="20" y2="12" stroke="currentColor" stroke-width="1.5"/>',
    'porta'       => '<rect x="6" y="3" width="12" height="18" rx="1" stroke="currentColor" stroke-width="1.5" fill="none"/><circle cx="14" cy="12" r="0.8" fill="currentColor"/>',
    'espelho'     => '<rect x="5" y="3" width="14" height="18" rx="7" stroke="currentColor" stroke-width="1.5" fill="none"/><path d="M9 7 Q12 5 15 7" stroke="currentColor" stroke-width="1.2" fill="none" opacity="0.5"/>',
    'vidro'       => '<rect x="5" y="5" width="14" height="14" stroke="currentColor" stroke-width="1.5" fill="none" stroke-dasharray="2,2"/>',
    'corrimao'    => '<line x1="3" y1="20" x2="21" y2="6" stroke="currentColor" stroke-width="1.5"/><rect x="3" y="11" width="18" height="9" stroke="currentColor" stroke-width="1.5" fill="none" opacity="0.5"/>',
];
?>

<a href="<?= base_url('admin/produtos') ?>" class="text-sm text-slate-500 hover:text-brand inline-flex items-center gap-1 mb-4">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Voltar
</a>

<div class="mb-8">
    <h1 class="text-2xl font-bold text-slate-900 mb-2">Comece com um modelo pronto</h1>
    <p class="text-slate-600">Escolha um modelo abaixo. O cadastro vem preenchido com nome, descrição, forma de cálculo e opções típicas. Você só ajusta o que precisar e salva.</p>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
    <?php foreach ($modelos as $chave => $m): ?>
        <a href="<?= base_url('admin/produtos/criar?modelo=' . urlencode($chave)) ?>"
           class="group bg-white rounded-2xl border border-slate-200 hover:border-brand hover:shadow-lg transition p-5 flex flex-col">
            <div class="h-16 w-16 rounded-2xl bg-brand-soft text-brand flex items-center justify-center mb-4 group-hover:scale-105 transition">
                <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none">
                    <?= $icones[$m['icone']] ?? '<rect x="4" y="4" width="16" height="16" stroke="currentColor" stroke-width="1.5" fill="none"/>' ?>
                </svg>
            </div>
            <h3 class="font-semibold text-slate-900 mb-1"><?= esc($m['titulo']) ?></h3>
            <p class="text-sm text-slate-500 flex-1"><?= esc($m['descricao']) ?></p>
            <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">
                    <?= match ($m['produto']['unidade']) {
                        'm2' => 'Cobra por m²',
                        'm2_l' => 'Box em L (3 medidas)',
                        'm2_u' => 'Box em U (4 medidas)',
                        'ml' => 'Por metro linear',
                        default => 'Por unidade',
                    } ?>
                </span>
                <span class="text-brand font-semibold inline-flex items-center gap-1">
                    Usar este
                    <svg class="h-3 w-3 group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </span>
            </div>
        </a>
    <?php endforeach; ?>

    <a href="<?= base_url('admin/produtos/criar') ?>"
       class="group bg-slate-50 hover:bg-white rounded-2xl border-2 border-dashed border-slate-300 hover:border-brand transition p-5 flex flex-col items-center justify-center text-center">
        <div class="h-16 w-16 rounded-2xl bg-slate-200 group-hover:bg-brand-soft text-slate-600 group-hover:text-brand flex items-center justify-center mb-3 transition">
            <svg class="h-9 w-9" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        </div>
        <h3 class="font-semibold text-slate-700">Criar do zero</h3>
        <p class="text-xs text-slate-500 mt-1">Sem usar modelo</p>
    </a>
</div>

<?= $this->endSection() ?>
