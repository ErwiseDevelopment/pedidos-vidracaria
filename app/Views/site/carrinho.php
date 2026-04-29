<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<div class="max-w-5xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-2">Meu pedido de orçamento</h1>
    <p class="text-sm text-slate-500 mb-6">Revise os itens abaixo e envie a solicitação. Nossa equipe responde com o valor final em até 24h.</p>

    <?php if (empty($itens)): ?>
        <div class="bg-white rounded-2xl border border-slate-100 p-12 text-center text-slate-500">
            <svg class="h-12 w-12 text-slate-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            <p>Você ainda não adicionou itens.</p>
            <a href="<?= base_url('catalogo') ?>" class="inline-block mt-4 btn-brand text-white px-6 py-2.5 rounded-xl font-medium">Ver catálogo</a>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm divide-y divide-slate-100">
            <?php foreach ($itens as $item): ?>
                <div class="p-4 flex gap-4">
                    <div class="w-20 h-20 bg-gradient-to-br from-slate-100 to-slate-200 rounded-xl flex-shrink-0 overflow-hidden">
                        <?php if (!empty($item['imagem'])): ?>
                            <img src="<?= esc(upload_url($item['imagem'])) ?>" alt="<?= esc($item['produto_nome'] ?? '') ?>" loading="lazy" decoding="async" class="w-full h-full object-cover">
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="font-medium text-slate-900"><?= esc($item['produto_nome']) ?></div>
                        <div class="text-sm text-slate-600 mt-1">Qtd: <?= esc($item['quantidade']) ?></div>
                        <?php if (!empty($item['opcoes'])): ?>
                            <div class="text-xs text-slate-500 mt-1 space-y-0.5">
                                <?php foreach ($item['opcoes'] as $k => $v): ?>
                                    <div><span class="text-slate-400"><?= esc($k) ?>:</span> <strong class="text-slate-700"><?= esc($v) ?></strong></div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($item['observacoes'])): ?>
                            <div class="text-xs text-slate-600 mt-2 bg-slate-50 border-l-2 border-slate-300 pl-2 py-1 italic">
                                <?= esc($item['observacoes']) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <form method="post" action="<?= base_url('carrinho/remover/' . $item['hash']) ?>" class="flex-shrink-0">
                        <?= csrf_field() ?>
                        <button class="text-xs text-red-600 hover:text-red-700 hover:underline">Remover</button>
                    </form>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="bg-white border-2 border-dashed border-slate-300 rounded-2xl p-5 mt-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3">
            <div class="flex items-start gap-3">
                <div class="h-10 w-10 rounded-lg bg-brand-soft text-brand flex items-center justify-center flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                </div>
                <div>
                    <div class="font-semibold text-slate-900">Quer adicionar mais itens?</div>
                    <p class="text-sm text-slate-600 mt-0.5">Pode incluir outros produtos ou outra variação do mesmo (cor/perfil diferente) no mesmo orçamento.</p>
                </div>
            </div>
            <a href="<?= base_url('catalogo') ?>" class="border-2 border-brand text-brand font-semibold px-5 py-2.5 rounded-xl text-sm hover:bg-brand-soft whitespace-nowrap">
                + Adicionar outro item
            </a>
        </div>

        <div class="bg-sky-50 border border-sky-200 rounded-2xl p-5 mt-4 flex items-start gap-3">
            <svg class="h-5 w-5 flex-shrink-0 text-sky-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <p class="text-sm text-sky-900">Quando finalizar, nossa equipe analisa tecnicamente e envia o valor final em até 24h.</p>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mt-4">
            <form method="post" action="<?= base_url('carrinho/limpar') ?>">
                <?= csrf_field() ?>
                <button class="px-4 py-2.5 border border-slate-200 rounded-xl hover:bg-slate-50 text-sm">Limpar lista</button>
            </form>
            <a href="<?= base_url('carrinho/checkout') ?>" class="btn-brand text-white px-6 py-3 rounded-xl font-semibold inline-flex items-center justify-center gap-2">
                Solicitar orçamento
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
