<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<div class="max-w-5xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Finalizar solicitação</h1>

    <?php if (!logado_cliente()): ?>
        <div class="bg-sky-50 border border-sky-200 text-sky-800 rounded-xl p-4 mb-6 flex items-center justify-between gap-4">
            <p class="text-sm">Já tem cadastro? Entre para acompanhar seus orçamentos.</p>
            <div class="flex gap-2">
                <a href="<?= base_url('cliente/login') ?>" class="px-4 py-2 bg-white border border-sky-300 rounded-lg text-sm">Entrar</a>
                <a href="<?= base_url('cliente/cadastro') ?>" class="px-4 py-2 bg-sky-600 text-white rounded-lg text-sm">Cadastrar</a>
            </div>
        </div>
    <?php endif; ?>

    <div class="grid md:grid-cols-[1fr_320px] gap-6">
        <form method="post" action="<?= base_url('carrinho/finalizar') ?>" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 space-y-5">
            <?= csrf_field() ?>
            <h2 class="font-semibold text-slate-900">Seus dados</h2>

            <?= view('partials/campos_cliente', ['prefixo' => 'campo', 'tema' => 'claro', 'dados' => $cliente ?? []]) ?>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Observações</label>
                <textarea name="observacoes" rows="3" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand" placeholder="Detalhes adicionais, prazo desejado, local de instalação..."></textarea>
            </div>

            <?php if (!logado_cliente()): ?>
                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex items-start gap-3">
                    <svg class="h-5 w-5 text-emerald-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <div class="text-sm text-emerald-900">
                        <strong>Conta automática:</strong> ao enviar, criaremos uma conta com seu e-mail para você acompanhar este e os próximos orçamentos. Suas credenciais aparecerão na próxima tela.
                    </div>
                </div>

                <label class="flex items-start gap-3 p-4 bg-slate-50 border border-slate-200 rounded-xl cursor-pointer">
                    <input type="checkbox" name="consentimento" value="1" required class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand focus:ring-brand">
                    <span class="text-sm text-slate-700 leading-relaxed">
                        Li e aceito a <a href="<?= base_url('privacidade') ?>" target="_blank" class="text-brand font-medium hover:underline">Política de Privacidade</a>
                        e autorizo a criação de uma conta para acompanhamento do orçamento.
                    </span>
                </label>
            <?php endif; ?>

            <button class="w-full btn-brand text-white font-semibold py-3 rounded-xl">Enviar solicitação</button>
        </form>

        <aside class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 h-fit">
            <h2 class="font-semibold mb-4">Itens da solicitação</h2>
            <ul class="text-sm space-y-3">
                <?php foreach ($itens as $item): ?>
                    <li class="flex items-start gap-2">
                        <span class="h-6 w-6 rounded-full bg-brand-soft text-brand flex items-center justify-center font-semibold text-xs flex-shrink-0"><?= esc($item['quantidade']) ?></span>
                        <span class="text-slate-700"><?= esc($item['produto_nome']) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="border-t border-slate-100 mt-4 pt-4 text-xs text-slate-500 leading-relaxed">
                Após enviar, você receberá o valor final por e-mail e na área do cliente em até 24h.
            </div>
        </aside>
    </div>
</div>

<?= $this->endSection() ?>
