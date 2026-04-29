<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<p class="text-sm text-slate-500 mb-6">Pedidos confirmados (gerados a partir de orçamentos aprovados).</p>

<?php
$baseQuery = ($apenasMinhas ?? false) ? '&meus=1' : '';
$urlSemStatus = base_url('admin/pedidos') . (($apenasMinhas ?? false) ? '?meus=1' : '');
?>
<div class="flex flex-wrap items-center gap-3 mb-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-2 inline-flex flex-wrap gap-1">
        <a href="<?= $urlSemStatus ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium <?= !$statusAtivo ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">Todos</a>
        <?php foreach ([
            'em_producao' => 'Em produção', 'aguardando_instalacao' => 'Aguardando instalação',
            'finalizado'  => 'Finalizados', 'cancelado' => 'Cancelados',
        ] as $s => $rotulo): ?>
            <a href="<?= base_url('admin/pedidos?status=' . $s . $baseQuery) ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium <?= $statusAtivo === $s ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">
                <?= esc($rotulo) ?>
            </a>
        <?php endforeach; ?>
    </div>

    <?php if (is_admin()): ?>
        <?php $statusQuery = $statusAtivo ? '?status=' . $statusAtivo : ''; ?>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-2 inline-flex gap-1">
            <a href="<?= base_url('admin/pedidos' . $statusQuery) ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium <?= !($apenasMinhas ?? false) ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">Todos</a>
            <a href="<?= base_url('admin/pedidos' . ($statusQuery ? $statusQuery . '&meus=1' : '?meus=1')) ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium <?= ($apenasMinhas ?? false) ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">Meus</a>
        </div>
    <?php endif; ?>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-left text-xs font-semibold uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3.5">Código</th>
                    <th class="px-5 py-3.5">Cliente</th>
                    <th class="px-5 py-3.5">Valor</th>
                    <th class="px-5 py-3.5">Pagamento</th>
                    <th class="px-5 py-3.5">Instalação</th>
                    <th class="px-5 py-3.5">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            <?php if (empty($pedidos)): ?>
                <tr><td colspan="6" class="py-16 text-center">
                    <div class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 mb-3">
                        <svg class="h-8 w-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"/></svg>
                    </div>
                    <p class="text-slate-500 font-medium">Nenhum pedido</p>
                    <p class="text-xs text-slate-400 mt-1">Pedidos são gerados a partir de orçamentos aprovados.</p>
                </td></tr>
            <?php else: foreach ($pedidos as $p):
                $entradaPaga = !empty($p['entrada_paga_em']);
                $saldoPago = !empty($p['saldo_pago_em']);
            ?>
                <tr class="hover:bg-slate-50 cursor-pointer transition" onclick="location.href='<?= base_url('admin/pedidos/' . $p['id']) ?>'">
                    <td class="px-5 py-3 font-medium text-slate-900"><?= esc($p['codigo']) ?></td>
                    <td class="px-5 py-3">
                        <div class="font-medium"><?= esc($p['nome']) ?></div>
                        <div class="text-xs text-slate-400"><?= esc($p['telefone']) ?></div>
                    </td>
                    <td class="px-5 py-3 font-semibold"><?= moeda($p['valor_total']) ?></td>
                    <td class="px-5 py-3">
                        <?php $forma = ['pix' => 'PIX', 'cartao' => 'Cartão', 'dinheiro' => 'Dinheiro'][$p['forma_pagamento']] ?? '—'; ?>
                        <div class="text-xs"><?= esc($forma) ?></div>
                        <div class="flex gap-1 mt-1">
                            <span class="text-[10px] font-medium px-1.5 py-0.5 rounded <?= $entradaPaga ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                Entrada <?= $entradaPaga ? '✓' : '○' ?>
                            </span>
                            <span class="text-[10px] font-medium px-1.5 py-0.5 rounded <?= $saldoPago ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
                                Saldo <?= $saldoPago ? '✓' : '○' ?>
                            </span>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-sm">
                        <?= !empty($p['instalacao_prevista']) ? esc(data_br($p['instalacao_prevista'])) : '<span class="text-slate-400">—</span>' ?>
                    </td>
                    <td class="px-5 py-3"><?= status_pedido_badge($p['status']) ?></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
