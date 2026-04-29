<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<?php
$saldoReceber = (float) ($totais['receber'] ?? 0);
$saldoPagar   = (float) ($totais['pagar'] ?? 0);
$pagoReceber  = (float) ($totais['pago_receber'] ?? 0);
$pagoPagar    = (float) ($totais['pago_pagar'] ?? 0);
$saldoLiquido = ($pagoReceber + $saldoReceber) - ($pagoPagar + $saldoPagar);

$mesNome = strftime('%B/%Y', strtotime($mes . '-01'));
$mesesPt = ['January'=>'Janeiro','February'=>'Fevereiro','March'=>'Março','April'=>'Abril','May'=>'Maio','June'=>'Junho','July'=>'Julho','August'=>'Agosto','September'=>'Setembro','October'=>'Outubro','November'=>'Novembro','December'=>'Dezembro'];
$dt = \DateTime::createFromFormat('Y-m', $mes);
$mesNome = $dt ? ($mesesPt[$dt->format('F')] ?? $dt->format('F')) . ' / ' . $dt->format('Y') : $mes;
?>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="relative overflow-hidden bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl p-5 text-white shadow-sm">
        <div class="text-xs text-emerald-100 font-medium">A receber em <?= esc($mesNome) ?></div>
        <div class="text-2xl font-bold mt-1"><?= moeda($saldoReceber) ?></div>
        <?php if ($pagoReceber > 0): ?>
            <div class="text-xs text-emerald-100 mt-1"><?= moeda($pagoReceber) ?> já recebido</div>
        <?php endif; ?>
    </div>
    <div class="relative overflow-hidden bg-gradient-to-br from-rose-500 to-red-600 rounded-2xl p-5 text-white shadow-sm">
        <div class="text-xs text-rose-100 font-medium">A pagar em <?= esc($mesNome) ?></div>
        <div class="text-2xl font-bold mt-1"><?= moeda($saldoPagar) ?></div>
        <?php if ($pagoPagar > 0): ?>
            <div class="text-xs text-rose-100 mt-1"><?= moeda($pagoPagar) ?> já pago</div>
        <?php endif; ?>
    </div>
    <div class="relative overflow-hidden <?= $saldoLiquido >= 0 ? 'bg-gradient-to-br from-sky-500 to-blue-600' : 'bg-gradient-to-br from-amber-500 to-orange-600' ?> rounded-2xl p-5 text-white shadow-sm">
        <div class="text-xs text-sky-100 font-medium">Saldo previsto do mês</div>
        <div class="text-2xl font-bold mt-1"><?= moeda($saldoLiquido) ?></div>
        <div class="text-xs text-sky-100 mt-1">Receber − Pagar</div>
    </div>
    <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
        <div class="text-xs text-slate-500 font-medium">Filtros</div>
        <form method="get" class="mt-2 flex gap-2">
            <input type="month" name="mes" value="<?= esc($mes) ?>" class="flex-1 px-3 py-2 border border-slate-200 rounded-lg text-sm">
            <input type="hidden" name="tipo" value="<?= esc($tipoAtivo) ?>">
            <input type="hidden" name="situacao" value="<?= esc($situacaoAtiva) ?>">
            <button class="bg-slate-900 text-white px-3 py-2 rounded-lg text-sm font-medium">Ir</button>
        </form>
    </div>
</div>

<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <div class="flex flex-wrap gap-1 bg-white rounded-2xl border border-slate-200 shadow-sm p-1">
        <a href="<?= base_url('admin/contas?mes=' . urlencode($mes)) ?>"
           class="px-3 py-1.5 rounded-lg text-sm font-medium <?= !$tipoAtivo ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">Todas</a>
        <a href="<?= base_url('admin/contas?tipo=receber&mes=' . urlencode($mes)) ?>"
           class="px-3 py-1.5 rounded-lg text-sm font-medium <?= $tipoAtivo === 'receber' ? 'bg-emerald-600 text-white' : 'text-emerald-700 hover:bg-emerald-50' ?>">A receber</a>
        <a href="<?= base_url('admin/contas?tipo=pagar&mes=' . urlencode($mes)) ?>"
           class="px-3 py-1.5 rounded-lg text-sm font-medium <?= $tipoAtivo === 'pagar' ? 'bg-rose-600 text-white' : 'text-rose-700 hover:bg-rose-50' ?>">A pagar</a>
        <span class="border-l border-slate-200 mx-1"></span>
        <?php
        $base = ['mes' => $mes];
        if ($tipoAtivo) $base['tipo'] = $tipoAtivo;
        ?>
        <a href="<?= base_url('admin/contas?' . http_build_query(array_merge($base, ['situacao' => 'pendente']))) ?>"
           class="px-3 py-1.5 rounded-lg text-sm font-medium <?= $situacaoAtiva === 'pendente' ? 'bg-amber-600 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">Pendentes</a>
        <a href="<?= base_url('admin/contas?' . http_build_query(array_merge($base, ['situacao' => 'pago']))) ?>"
           class="px-3 py-1.5 rounded-lg text-sm font-medium <?= $situacaoAtiva === 'pago' ? 'bg-emerald-600 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">Pagas</a>
        <a href="<?= base_url('admin/contas?' . http_build_query(array_merge($base, ['situacao' => 'vencidas']))) ?>"
           class="px-3 py-1.5 rounded-lg text-sm font-medium <?= $situacaoAtiva === 'vencidas' ? 'bg-red-600 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">Vencidas</a>
    </div>

    <a href="<?= base_url('admin/contas/criar') ?>" class="btn-brand inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold shadow-sm">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Nova conta avulsa
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-left text-xs font-semibold uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3.5">Vencimento</th>
                    <th class="px-5 py-3.5">Descrição</th>
                    <th class="px-5 py-3.5">Categoria</th>
                    <th class="px-5 py-3.5 text-right">Valor</th>
                    <th class="px-5 py-3.5">Situação</th>
                    <th class="px-5 py-3.5 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php if (empty($contas)): ?>
                    <tr><td colspan="6" class="py-12 text-center text-slate-500">Nenhuma conta encontrada nesse filtro.</td></tr>
                <?php else: foreach ($contas as $c):
                    $pago = !empty($c['pago_em']);
                    $vencida = ! $pago && !empty($c['vencimento']) && $c['vencimento'] < date('Y-m-d');
                ?>
                    <tr class="hover:bg-slate-50 transition <?= $pago ? 'opacity-70' : '' ?>">
                        <td class="px-5 py-3 whitespace-nowrap">
                            <?php if (!empty($c['vencimento'])): ?>
                                <span class="<?= $vencida ? 'text-red-600 font-semibold' : '' ?>">
                                    <?= esc(data_br($c['vencimento'])) ?>
                                </span>
                                <?php if ($vencida): ?>
                                    <div class="text-xs text-red-600">Vencida</div>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="text-slate-400">—</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3">
                            <div class="font-medium text-slate-900"><?= esc($c['descricao']) ?></div>
                            <?php if (!empty($c['pedido_id'])): ?>
                                <a href="<?= base_url('admin/pedidos/' . $c['pedido_id']) ?>" class="text-xs text-brand hover:underline">Ver pedido →</a>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3">
                            <?php if ($c['tipo'] === 'receber'): ?>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-700">↓ Receber</span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-xs font-medium bg-rose-50 text-rose-700">↑ Pagar</span>
                            <?php endif; ?>
                            <?php if (!empty($c['categoria'])): ?>
                                <div class="text-xs text-slate-500 mt-0.5"><?= esc(str_replace('_', ' ', $c['categoria'])) ?></div>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3 text-right font-semibold <?= $c['tipo'] === 'pagar' ? 'text-rose-700' : 'text-emerald-700' ?>">
                            <?= moeda($c['valor']) ?>
                        </td>
                        <td class="px-5 py-3">
                            <?php if ($pago): ?>
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Pago
                                </span>
                                <div class="text-xs text-slate-400 mt-0.5"><?= esc(date('d/m/Y', strtotime($c['pago_em']))) ?></div>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium <?= $vencida ? 'text-red-700 bg-red-50' : 'text-amber-700 bg-amber-50' ?> px-2.5 py-1 rounded-full">
                                    <span class="h-1.5 w-1.5 rounded-full <?= $vencida ? 'bg-red-500' : 'bg-amber-500' ?>"></span>
                                    <?= $vencida ? 'Vencida' : 'Pendente' ?>
                                </span>
                            <?php endif; ?>
                        </td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <form method="post" action="<?= base_url('admin/contas/pagar/' . $c['id']) ?>" class="inline">
                                <?= csrf_field() ?>
                                <input type="hidden" name="acao" value="<?= $pago ? 'desmarcar' : 'marcar' ?>">
                                <button class="text-xs font-semibold px-2.5 py-1.5 rounded-lg <?= $pago ? 'bg-white border border-slate-300 text-slate-700' : 'bg-emerald-600 text-white hover:bg-emerald-700' ?>">
                                    <?= $pago ? 'Desfazer' : 'Marcar paga' ?>
                                </button>
                            </form>
                            <a href="<?= base_url('admin/contas/editar/' . $c['id']) ?>" class="text-brand hover:underline font-medium text-sm ml-2">Editar</a>
                            <?php if (empty($c['pedido_id']) || ! in_array($c['categoria'], ['entrada_pedido', 'saldo_pedido'])): ?>
                                <form method="post" action="<?= base_url('admin/contas/excluir/' . $c['id']) ?>" class="inline" onsubmit="return confirm('Excluir esta conta?')">
                                    <?= csrf_field() ?>
                                    <button class="text-red-600 hover:underline ml-2 font-medium text-sm">Excluir</button>
                                </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
