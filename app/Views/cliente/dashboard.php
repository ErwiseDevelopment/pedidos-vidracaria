<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<?= view('partials/cliente_nav') ?>

<div class="max-w-5xl mx-auto px-4 pb-12">
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <a href="<?= base_url('cliente/orcamentos') ?>" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs text-slate-500 uppercase font-semibold tracking-wider">Orçamentos</div>
                    <div class="text-3xl font-bold text-slate-900 mt-1"><?= (int) $totalOrcamentos ?></div>
                    <?php if ($orcAbertos > 0): ?>
                        <div class="text-xs text-amber-700 mt-1"><?= $orcAbertos ?> em andamento</div>
                    <?php endif; ?>
                </div>
                <div class="h-12 w-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                </div>
            </div>
        </a>

        <a href="<?= base_url('cliente/pedidos') ?>" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs text-slate-500 uppercase font-semibold tracking-wider">Pedidos</div>
                    <div class="text-3xl font-bold text-slate-900 mt-1"><?= (int) $totalPedidos ?></div>
                    <?php if ($pedidosAndamento > 0): ?>
                        <div class="text-xs text-sky-700 mt-1"><?= $pedidosAndamento ?> em andamento</div>
                    <?php endif; ?>
                </div>
                <div class="h-12 w-12 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"/></svg>
                </div>
            </div>
        </a>

        <a href="<?= base_url('cliente/visitas') ?>" class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 hover:shadow-md transition">
            <div class="flex items-center justify-between">
                <div>
                    <div class="text-xs text-slate-500 uppercase font-semibold tracking-wider">Visitas técnicas</div>
                    <div class="text-3xl font-bold text-slate-900 mt-1"><?= (int) $totalVisitas ?></div>
                    <?php if ($visitasAbertas > 0): ?>
                        <div class="text-xs text-emerald-700 mt-1"><?= $visitasAbertas ?> agendadas</div>
                    <?php endif; ?>
                </div>
                <div class="h-12 w-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="font-semibold text-slate-900">Atividade recente</h2>
                <p class="text-xs text-slate-500 mt-0.5">Suas últimas interações</p>
            </div>
            <div class="divide-y divide-slate-100">
                <?php if (empty($atividade)): ?>
                    <div class="p-12 text-center">
                        <div class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 mb-3">
                            <svg class="h-7 w-7 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <p class="text-slate-500">Nenhuma atividade ainda.</p>
                        <a href="<?= base_url('catalogo') ?>" class="inline-block mt-3 text-sm text-brand font-medium hover:underline">Ver catálogo →</a>
                    </div>
                <?php else: foreach ($atividade as $a): $i = $a['item']; ?>
                    <?php if ($a['tipo'] === 'orcamento'):
                        $url = base_url('orcamento/' . $i['codigo']);
                        $cor = 'amber';
                        $rotuloTipo = 'Orçamento';
                        $svg = '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>';
                        $statusBadge = status_badge($i['status']);
                    elseif ($a['tipo'] === 'pedido'):
                        $url = base_url('pedido/' . $i['codigo']);
                        $cor = 'sky';
                        $rotuloTipo = 'Pedido';
                        $svg = '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"/></svg>';
                        $statusBadge = status_pedido_badge($i['status']);
                    else:
                        $url = base_url('visita/' . $i['codigo']);
                        $cor = 'emerald';
                        $rotuloTipo = 'Visita';
                        $svg = '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>';
                        $statusBadge = status_visita_badge($i['status']);
                    endif; ?>
                    <a href="<?= esc($url) ?>" class="flex items-center justify-between gap-3 p-4 hover:bg-slate-50 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="h-10 w-10 rounded-xl bg-<?= $cor ?>-50 text-<?= $cor ?>-600 flex items-center justify-center flex-shrink-0">
                                <?= $svg ?>
                            </div>
                            <div class="min-w-0">
                                <div class="font-medium text-slate-900 truncate"><?= esc($rotuloTipo) ?> <?= esc($i['codigo']) ?></div>
                                <div class="text-xs text-slate-500 truncate"><?= esc(date('d/m/Y H:i', strtotime($a['data']))) ?></div>
                            </div>
                        </div>
                        <?= $statusBadge ?>
                    </a>
                <?php endforeach; endif; ?>
            </div>
        </div>

        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
                <h2 class="font-semibold text-slate-900 mb-3">Ações rápidas</h2>
                <div class="space-y-2">
                    <a href="<?= base_url('catalogo') ?>" class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-xl transition group">
                        <div class="h-10 w-10 rounded-xl bg-brand-soft text-brand flex items-center justify-center group-hover:scale-105 transition">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <div>
                            <div class="font-medium text-slate-900 text-sm">Ver catálogo</div>
                            <div class="text-xs text-slate-500">Solicitar novo orçamento</div>
                        </div>
                    </a>
                    <a href="<?= base_url('orcamento-presencial') ?>" class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-xl transition group">
                        <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-105 transition">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <div class="font-medium text-slate-900 text-sm">Visita técnica</div>
                            <div class="text-xs text-slate-500">Para casos complexos</div>
                        </div>
                    </a>
                    <a href="<?= base_url('cliente/perfil') ?>" class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-xl transition group">
                        <div class="h-10 w-10 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center group-hover:scale-105 transition">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <div class="font-medium text-slate-900 text-sm">Meu perfil</div>
                            <div class="text-xs text-slate-500">Atualizar dados / senha</div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
