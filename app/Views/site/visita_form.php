<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<?php $minDate = date('Y-m-d', strtotime('+1 day')); ?>

<div class="max-w-2xl mx-auto px-4 py-10">
    <div class="text-center mb-6">
        <div class="inline-flex h-14 w-14 rounded-full bg-brand-soft text-brand items-center justify-center mb-3">
            <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        </div>
        <h1 class="text-3xl font-bold text-slate-900 mb-2">Solicitar visita técnica</h1>
        <p class="text-slate-600">Para orçamentos sob medida ou casos complexos. Vamos até você medir e avaliar.</p>
    </div>

    <form method="post" action="<?= base_url('orcamento-presencial') ?>" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-5">
        <?= csrf_field() ?>

        <?= view('partials/campos_cliente', ['prefixo' => 'campo', 'tema' => 'claro', 'dados' => $cliente ?? []]) ?>

        <div class="border-t border-slate-100 pt-5 space-y-4">
            <h2 class="font-semibold text-slate-900">Quando fica bom para você?</h2>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Data sugerida *</label>
                    <input type="date" name="data_sugerida" required min="<?= $minDate ?>" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand">
                    <p class="text-xs text-slate-500 mt-1">Confirmamos a disponibilidade em até 24h.</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Período *</label>
                    <div class="grid grid-cols-2 gap-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="periodo" value="manha" checked class="peer sr-only">
                            <div class="border-2 border-slate-200 rounded-xl p-3 peer-checked:border-brand peer-checked:bg-brand-soft transition text-center">
                                <div class="text-2xl">☀️</div>
                                <div class="font-semibold text-sm">Manhã</div>
                                <div class="text-xs text-slate-500">8h-12h</div>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="periodo" value="tarde" class="peer sr-only">
                            <div class="border-2 border-slate-200 rounded-xl p-3 peer-checked:border-brand peer-checked:bg-brand-soft transition text-center">
                                <div class="text-2xl">🌤️</div>
                                <div class="font-semibold text-sm">Tarde</div>
                                <div class="text-xs text-slate-500">13h-17h</div>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Descreva o que você precisa</label>
                <textarea name="descricao" rows="4" placeholder="Ex: Box para banheiro 1,20m × 1,90m, vidro temperado fumê. Tem uma curva na parede que precisa ser medida no local."
                          class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand"></textarea>
                <p class="text-xs text-slate-500 mt-1">Quanto mais detalhes, melhor a gente prepara a visita.</p>
            </div>
        </div>

        <?php if (! logado_cliente()): ?>
            <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex items-start gap-3">
                <svg class="h-5 w-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                <div class="text-sm text-emerald-900">
                    <strong>Conta automática:</strong> ao enviar, criaremos uma conta com seu e-mail. Suas credenciais aparecerão na próxima tela.
                </div>
            </div>

            <label class="flex items-start gap-3 p-4 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer">
                <input type="checkbox" name="consentimento" value="1" required class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand">
                <span class="text-sm text-slate-700 leading-relaxed">
                    Li e aceito a <a href="<?= base_url('privacidade') ?>" target="_blank" class="text-brand font-medium hover:underline">Política de Privacidade</a>
                    e autorizo o tratamento dos meus dados.
                </span>
            </label>
        <?php else: ?>
            <input type="hidden" name="consentimento" value="1">
        <?php endif; ?>

        <button class="w-full btn-brand text-white font-semibold py-3 rounded-xl">Solicitar visita técnica</button>
    </form>
</div>

<?= $this->endSection() ?>
