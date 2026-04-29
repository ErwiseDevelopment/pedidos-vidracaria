<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<?= view('partials/cliente_nav') ?>

<div class="max-w-5xl mx-auto px-4 pb-12">
    <div class="flex items-center justify-between gap-3 mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Minhas visitas técnicas</h1>
        <a href="<?= base_url('orcamento-presencial') ?>" class="btn-brand text-white text-sm font-semibold px-4 py-2.5 rounded-xl inline-flex items-center gap-1.5">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Agendar
        </a>
    </div>

    <?php if (empty($visitas)): ?>
        <div class="bg-white rounded-2xl border border-slate-100 p-12 text-center text-slate-500">
            <svg class="h-12 w-12 text-slate-300 mx-auto mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            <p>Nenhuma visita técnica solicitada.</p>
            <a href="<?= base_url('orcamento-presencial') ?>" class="inline-block mt-4 text-brand font-medium hover:underline">Agendar visita técnica →</a>
        </div>
    <?php else: ?>
        <div class="grid gap-3">
            <?php foreach ($visitas as $v): ?>
                <a href="<?= base_url('visita/' . $v['codigo']) ?>"
                   class="bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-md transition p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="font-bold text-slate-900"><?= esc($v['codigo']) ?></span>
                            <?= status_visita_badge($v['status']) ?>
                        </div>
                        <div class="text-sm text-slate-700 mt-1">
                            <svg class="h-4 w-4 inline -mt-0.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <?= esc(data_br($v['data_sugerida'])) ?> · <?= $v['periodo'] === 'manha' ? 'Manhã' : 'Tarde' ?>
                            <?php if (!empty($v['data_confirmada']) && $v['data_confirmada'] !== $v['data_sugerida']): ?>
                                <span class="text-emerald-600 font-medium">→ confirmada para <?= esc(data_br($v['data_confirmada'])) ?></span>
                            <?php endif; ?>
                        </div>
                        <?php if (!empty($v['descricao'])): ?>
                            <div class="text-xs text-slate-500 mt-1 line-clamp-1"><?= esc($v['descricao']) ?></div>
                        <?php endif; ?>
                    </div>
                    <svg class="h-5 w-5 text-slate-400 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
