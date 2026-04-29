<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<?= view('partials/cliente_nav') ?>

<div class="max-w-5xl mx-auto px-4 pb-12">
    <h1 class="text-2xl font-bold mb-6">Meus pedidos</h1>

    <?php if (empty($pedidos)): ?>
        <div class="bg-white rounded-2xl border border-slate-100 p-12 text-center text-slate-500">
            <svg class="h-12 w-12 text-slate-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"/></svg>
            <p>Você ainda não tem pedidos confirmados.</p>
            <a href="<?= base_url('cliente/orcamentos') ?>" class="inline-block mt-4 text-brand font-medium hover:underline">Ver meus orçamentos →</a>
        </div>
    <?php else: ?>
        <div class="grid gap-3">
            <?php foreach ($pedidos as $p): ?>
                <a href="<?= base_url('pedido/' . $p['codigo']) ?>"
                   class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-bold text-slate-900"><?= esc($p['codigo']) ?></span>
                            <?= status_pedido_badge($p['status']) ?>
                        </div>
                        <div class="text-xs text-slate-500 mt-1">
                            Confirmado em <?= esc(date('d/m/Y', strtotime($p['created_at']))) ?>
                        </div>
                        <?php if (!empty($p['instalacao_prevista'])): ?>
                            <div class="text-sm text-slate-700 mt-1">
                                <svg class="h-4 w-4 inline -mt-0.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                Instalação: <strong><?= esc(data_br($p['instalacao_prevista'])) ?></strong>
                                <?php if (!empty($p['instalacao_confirmada_em'])): ?>
                                    <span class="text-emerald-600 font-medium">✓ confirmada</span>
                                <?php else: ?>
                                    <span class="text-amber-600 font-medium">aguardando confirmação</span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <div class="text-xs text-slate-500">Total</div>
                        <div class="text-xl font-bold text-brand"><?= moeda($p['valor_total']) ?></div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
