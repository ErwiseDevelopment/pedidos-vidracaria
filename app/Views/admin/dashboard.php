<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<?php
$diasSemana = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
$mesesAbrev = [1 => 'jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
?>

<a href="<?= base_url('admin/roteiro') ?>" class="mb-4 group flex items-center gap-3 bg-gradient-to-r from-slate-900 to-slate-800 text-white rounded-2xl px-5 py-3 shadow-sm hover:shadow-md transition">
    <div class="bg-white/10 p-2 rounded-lg">
        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
    </div>
    <div class="flex-1">
        <div class="font-semibold text-sm">Meu roteiro do dia</div>
        <div class="text-xs text-slate-300">Visitas e instalações atribuídas a você, organizadas por horário.</div>
    </div>
    <svg class="h-5 w-5 text-slate-400 group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
</a>

<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-5 gap-4 mb-6">
    <a href="<?= base_url('admin/orcamentos?status=pendente') ?>" class="relative overflow-hidden bg-gradient-to-br from-amber-400 to-orange-500 rounded-2xl p-5 text-white shadow-sm hover:shadow-md transition">
        <div class="flex items-start justify-between">
            <div>
                <div class="text-xs text-amber-100 font-medium">Aguardando resposta</div>
                <div class="text-3xl font-bold mt-1"><?= (int) $pendentes ?></div>
            </div>
            <div class="bg-white/20 p-2 rounded-lg backdrop-blur">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <div class="absolute -right-3 -bottom-3 h-20 w-20 bg-white/10 rounded-full"></div>
    </a>

    <a href="<?= base_url('admin/orcamentos') ?>" class="relative overflow-hidden bg-gradient-to-br from-sky-500 to-blue-600 rounded-2xl p-5 text-white shadow-sm hover:shadow-md transition">
        <div class="flex items-start justify-between">
            <div>
                <div class="text-xs text-sky-100 font-medium">Orçamentos hoje</div>
                <div class="text-3xl font-bold mt-1"><?= (int) $totalOrcHoje ?></div>
            </div>
            <div class="bg-white/20 p-2 rounded-lg backdrop-blur">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
        </div>
        <div class="text-xs text-sky-100 mt-1"><?= (int) $totalOrc ?> no total</div>
        <div class="absolute -right-3 -bottom-3 h-20 w-20 bg-white/10 rounded-full"></div>
    </a>

    <a href="<?= base_url('admin/orcamentos?status=aprovado') ?>" class="relative overflow-hidden bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-5 text-white shadow-sm hover:shadow-md transition">
        <div class="flex items-start justify-between">
            <div>
                <div class="text-xs text-emerald-100 font-medium">Aprovados, gerar pedido</div>
                <div class="text-3xl font-bold mt-1"><?= count($aprovadosSemPedido) ?></div>
            </div>
            <div class="bg-white/20 p-2 rounded-lg backdrop-blur">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            </div>
        </div>
        <div class="absolute -right-3 -bottom-3 h-20 w-20 bg-white/10 rounded-full"></div>
    </a>

    <a href="<?= base_url('admin/pedidos?status=em_producao') ?>" class="relative overflow-hidden bg-gradient-to-br from-violet-500 to-purple-600 rounded-2xl p-5 text-white shadow-sm hover:shadow-md transition">
        <div class="flex items-start justify-between">
            <div>
                <div class="text-xs text-violet-100 font-medium">Em produção</div>
                <div class="text-3xl font-bold mt-1"><?= (int) $emProducao ?></div>
            </div>
            <div class="bg-white/20 p-2 rounded-lg backdrop-blur">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"/></svg>
            </div>
        </div>
        <div class="text-xs text-violet-100 mt-1"><?= (int) $totalPedidos ?> pedidos no total</div>
        <div class="absolute -right-3 -bottom-3 h-20 w-20 bg-white/10 rounded-full"></div>
    </a>

    <a href="<?= base_url('admin/clientes') ?>" class="relative overflow-hidden bg-white border border-slate-200 rounded-2xl p-5 shadow-sm hover:shadow-md transition">
        <div class="flex items-start justify-between">
            <div>
                <div class="text-xs text-slate-500 font-medium">Clientes</div>
                <div class="text-3xl font-bold text-slate-900 mt-1"><?= (int) $totalClientes ?></div>
            </div>
            <div class="bg-slate-100 p-2 rounded-lg">
                <svg class="h-5 w-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
            </div>
        </div>
        <div class="text-xs text-slate-500 mt-1"><?= (int) $totalProdutos ?> produtos cadastrados</div>
    </a>
</div>

<a href="<?= base_url('admin/contas') ?>" class="block bg-white rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition mb-6 overflow-hidden">
    <div class="grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-100">
        <div class="p-5">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">↓</div>
                <div>
                    <div class="text-xs text-slate-500 uppercase tracking-wider font-semibold">A receber este mês</div>
                    <div class="text-xl font-bold text-emerald-700"><?= moeda($totaisMes['receber'] ?? 0) ?></div>
                </div>
            </div>
        </div>
        <div class="p-5">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold">↑</div>
                <div>
                    <div class="text-xs text-slate-500 uppercase tracking-wider font-semibold">A pagar este mês</div>
                    <div class="text-xl font-bold text-rose-700"><?= moeda($totaisMes['pagar'] ?? 0) ?></div>
                </div>
            </div>
        </div>
        <div class="p-5">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 rounded-xl <?= $contasVencidas > 0 ? 'bg-red-50 text-red-600' : 'bg-slate-50 text-slate-500' ?> flex items-center justify-center">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div class="text-xs text-slate-500 uppercase tracking-wider font-semibold">Contas vencidas</div>
                    <div class="text-xl font-bold <?= $contasVencidas > 0 ? 'text-red-700' : 'text-slate-700' ?>"><?= (int) $contasVencidas ?></div>
                </div>
            </div>
        </div>
    </div>
</a>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-slate-900 flex items-center gap-2">
                    <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Aprovados aguardando pedido
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Cliente já aprovou — gere o pedido para iniciar produção</p>
            </div>
            <span class="text-2xl font-bold text-emerald-600"><?= count($aprovadosSemPedido) ?></span>
        </div>
        <div class="divide-y divide-slate-100 max-h-96 overflow-y-auto">
            <?php if (empty($aprovadosSemPedido)): ?>
                <div class="p-10 text-center">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 mb-2">
                        <svg class="h-6 w-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <p class="text-sm text-slate-500">Nenhum orçamento aguardando.</p>
                </div>
            <?php else: foreach ($aprovadosSemPedido as $o): ?>
                <div class="p-4 flex items-center gap-3 hover:bg-slate-50 transition">
                    <a href="<?= base_url('admin/orcamentos/' . $o['id']) ?>" class="flex-1 min-w-0">
                        <div class="font-medium text-slate-900"><?= esc($o['nome']) ?></div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            <?= esc($o['codigo']) ?> · aprovado em <?= esc(date('d/m/Y', strtotime($o['updated_at']))) ?>
                        </div>
                        <?php if ($o['valor_final'] !== null): ?>
                            <div class="text-sm font-semibold text-emerald-700 mt-1"><?= moeda($o['valor_final']) ?></div>
                        <?php endif; ?>
                    </a>
                    <?php if (is_admin()): ?>
                    <form method="post" action="<?= base_url('admin/pedidos/gerar/' . $o['id']) ?>" class="flex-shrink-0">
                        <?= csrf_field() ?>
                        <button class="bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3 py-2 rounded-lg inline-flex items-center gap-1">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            Gerar pedido
                        </button>
                    </form>
                    <?php endif; ?>
                </div>
            <?php endforeach; endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-slate-900 flex items-center gap-2">
                    <svg class="h-5 w-5 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Próximas instalações
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">Próximos 14 dias</p>
            </div>
            <span class="text-2xl font-bold text-violet-600"><?= array_sum(array_map('count', $instalacoesPorDia)) ?></span>
        </div>
        <div class="max-h-96 overflow-y-auto">
            <?php if (empty($instalacoesPorDia)): ?>
                <div class="p-10 text-center">
                    <div class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-slate-100 mb-2">
                        <svg class="h-6 w-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <p class="text-sm text-slate-500">Nenhuma instalação programada</p>
                    <p class="text-xs text-slate-400 mt-0.5">Datas aparecem aqui quando você preenche em cada pedido.</p>
                </div>
            <?php else: ?>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($instalacoesPorDia as $data => $pedidosDia):
                        $ts = strtotime($data);
                        $diaSem = $diasSemana[date('w', $ts)];
                        $dia = date('j', $ts);
                        $mes = $mesesAbrev[(int) date('n', $ts)] ?? '';
                        $isHoje = $data === date('Y-m-d');
                        $isAmanha = $data === date('Y-m-d', strtotime('+1 day'));
                    ?>
                        <div class="p-4 flex gap-4">
                            <div class="flex-shrink-0 w-16 text-center <?= $isHoje ? 'text-violet-600' : 'text-slate-700' ?>">
                                <div class="text-xs uppercase font-medium tracking-wider"><?= esc($diaSem) ?></div>
                                <div class="text-3xl font-extrabold leading-tight"><?= esc($dia) ?></div>
                                <div class="text-xs uppercase"><?= esc($mes) ?></div>
                                <?php if ($isHoje): ?>
                                    <div class="text-[10px] font-bold text-violet-700 bg-violet-100 rounded mt-1 px-1">HOJE</div>
                                <?php elseif ($isAmanha): ?>
                                    <div class="text-[10px] font-bold text-amber-700 bg-amber-100 rounded mt-1 px-1">AMANHÃ</div>
                                <?php endif; ?>
                            </div>
                            <div class="flex-1 min-w-0 space-y-2">
                                <?php foreach ($pedidosDia as $p): ?>
                                    <a href="<?= base_url('admin/pedidos/' . $p['id']) ?>" class="block p-3 bg-slate-50 hover:bg-slate-100 rounded-lg transition">
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="flex-1 min-w-0">
                                                <div class="font-medium text-slate-900 truncate"><?= esc($p['nome']) ?></div>
                                                <div class="text-xs text-slate-500 mt-0.5"><?= esc($p['codigo']) ?> · <?= esc($p['telefone']) ?></div>
                                                <?php if (!empty($p['instalacao_endereco']) || !empty($p['instalacao_cidade'])): ?>
                                                    <div class="text-xs text-slate-600 mt-1 flex items-start gap-1">
                                                        <svg class="h-3 w-3 mt-0.5 flex-shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                                        <span class="truncate">
                                                            <?= esc($p['instalacao_endereco']) ?><?php if (!empty($p['instalacao_numero'])): ?>, <?= esc($p['instalacao_numero']) ?><?php endif; ?>
                                                            <?php if (!empty($p['instalacao_cidade'])): ?> — <?= esc($p['instalacao_cidade']) ?><?php endif; ?>
                                                        </span>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <?= status_pedido_badge($p['status']) ?>
                                        </div>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h2 class="font-semibold text-slate-900">Orçamentos recentes</h2>
                <p class="text-xs text-slate-500 mt-0.5">Últimos 5 pedidos recebidos</p>
            </div>
            <a href="<?= base_url('admin/orcamentos') ?>" class="text-sm text-brand font-medium hover:underline">Ver todos →</a>
        </div>
        <div class="divide-y divide-slate-100">
            <?php if (empty($recentes)): ?>
                <div class="p-12 text-center">
                    <div class="inline-flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 mb-3">
                        <svg class="h-7 w-7 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <p class="text-slate-500">Nenhum orçamento ainda.</p>
                </div>
            <?php else: foreach ($recentes as $o): ?>
                <a href="<?= base_url('admin/orcamentos/' . $o['id']) ?>" class="flex items-center justify-between p-4 hover:bg-slate-50 transition">
                    <div class="flex items-center gap-3 min-w-0">
                        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-slate-700 to-slate-900 text-white flex items-center justify-center font-semibold text-sm flex-shrink-0">
                            <?= esc(mb_substr($o['nome'], 0, 1)) ?>
                        </div>
                        <div class="min-w-0">
                            <div class="font-medium text-slate-900 truncate"><?= esc($o['nome']) ?></div>
                            <div class="text-xs text-slate-500 truncate"><?= esc($o['codigo']) ?> · <?= esc($o['email']) ?></div>
                        </div>
                    </div>
                    <div class="text-right flex-shrink-0 ml-3">
                        <?= status_badge($o['status']) ?>
                        <div class="text-xs text-slate-400 mt-1"><?= esc(date('d/m/Y H:i', strtotime($o['created_at']))) ?></div>
                    </div>
                </a>
            <?php endforeach; endif; ?>
        </div>
    </div>

    <div class="space-y-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <h2 class="font-semibold text-slate-900 mb-4">Atalhos</h2>
            <div class="space-y-2">
                <a href="<?= base_url('admin/orcamentos/criar') ?>" class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-xl transition group">
                    <div class="h-10 w-10 rounded-xl bg-brand-soft text-brand flex items-center justify-center group-hover:scale-105 transition">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                    </div>
                    <div>
                        <div class="font-medium text-slate-900 text-sm">Novo orçamento</div>
                        <div class="text-xs text-slate-500">Cadastrar manualmente</div>
                    </div>
                </a>
                <a href="<?= base_url('admin/produtos/modelos') ?>" class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-xl transition group">
                    <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center group-hover:scale-105 transition">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <div>
                        <div class="font-medium text-slate-900 text-sm">Novo produto</div>
                        <div class="text-xs text-slate-500">A partir de modelo</div>
                    </div>
                </a>
                <a href="<?= base_url('admin/configuracoes') ?>" class="flex items-center gap-3 p-3 hover:bg-slate-50 rounded-xl transition group">
                    <div class="h-10 w-10 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center group-hover:scale-105 transition">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                    </div>
                    <div>
                        <div class="font-medium text-slate-900 text-sm">Configurações</div>
                        <div class="text-xs text-slate-500">Pagamento, área, contato</div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
