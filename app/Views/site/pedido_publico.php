<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<?php
$cfg = config_site();
$totalPago = array_sum(array_map(fn($p) => !empty($p['pago_em']) ? (float) $p['valor'] : 0, $pedido['parcelas'] ?? []));
$totalPedido = (float) $pedido['valor_total'];
$pendente = $totalPedido - $totalPago;
$rotuloForma = ['pix' => 'PIX', 'cartao' => 'Cartão de crédito', 'dinheiro' => 'Dinheiro'][$pedido['forma_pagamento']] ?? '—';
?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <?php if (logado_cliente()): ?>
        <a href="<?= base_url('cliente/orcamentos') ?>" class="text-sm text-slate-500 hover:text-brand inline-flex items-center gap-1 mb-4">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Meus orçamentos
        </a>
    <?php endif; ?>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Pedido</div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900"><?= esc($pedido['codigo']) ?></h1>
            <div class="text-sm text-slate-500">Confirmado em <?= esc(date('d/m/Y', strtotime($pedido['created_at']))) ?></div>
        </div>
        <?= status_pedido_badge($pedido['status']) ?>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 mb-6 flex items-center gap-3">
        <svg class="h-5 w-5 text-brand flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
        <div class="flex-1 min-w-0">
            <div class="text-xs text-slate-500">Acompanhe este pedido a qualquer momento</div>
            <input type="text" value="<?= esc($urlPublico) ?>" readonly class="w-full mt-1 px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-sm font-mono text-slate-700">
        </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-4 mb-6">
        <?php if (!empty($pedido['instalacao_prevista'])):
            $confirmada = !empty($pedido['instalacao_confirmada_em']);
        ?>
            <div class="<?= $confirmada ? 'bg-emerald-50 border-emerald-200' : 'bg-amber-50 border-amber-200' ?> border rounded-2xl p-5">
                <div class="flex items-start gap-3">
                    <svg class="h-8 w-8 <?= $confirmada ? 'text-emerald-600' : 'text-amber-600' ?> flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-medium <?= $confirmada ? 'text-emerald-700' : 'text-amber-700' ?> uppercase tracking-wider">Instalação prevista</div>
                        <div class="text-xl font-bold <?= $confirmada ? 'text-emerald-900' : 'text-amber-900' ?>"><?= esc(data_br($pedido['instalacao_prevista'])) ?></div>
                        <?php if ($confirmada): ?>
                            <div class="text-xs text-emerald-700 mt-1 flex items-center gap-1">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                Confirmada por você em <?= esc(date('d/m/Y', strtotime($pedido['instalacao_confirmada_em']))) ?>
                            </div>
                        <?php else: ?>
                            <form method="post" action="<?= base_url('pedido/' . $pedido['codigo'] . '/confirmar-instalacao') ?>" class="mt-2">
                                <?= csrf_field() ?>
                                <button class="bg-amber-600 hover:bg-amber-700 text-white text-sm font-semibold px-4 py-2 rounded-lg inline-flex items-center gap-1.5">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    Confirmar esta data
                                </button>
                            </form>
                            <?php
                            $cfg = config_site();
                            if (!empty($cfg['contato_whatsapp'])):
                            ?>
                                <a href="https://wa.me/<?= esc(preg_replace('/\D/', '', $cfg['contato_whatsapp'])) ?>?text=<?= urlencode('Olá! Sobre o pedido ' . $pedido['codigo'] . ', preciso ajustar a data de instalação.') ?>"
                                   target="_blank" class="block text-xs text-amber-800 mt-2 hover:underline">
                                    Precisa de outra data? Fale com a gente
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5">
                <div class="flex items-center gap-3">
                    <svg class="h-8 w-8 text-amber-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div>
                        <div class="text-xs font-medium text-amber-700 uppercase tracking-wider">Instalação prevista</div>
                        <div class="text-sm text-amber-900">A confirmar — entraremos em contato</div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">Local de instalação</div>
            <?php if (!empty($pedido['instalacao_endereco'])): ?>
                <div class="text-sm mt-2"><?= esc($pedido['instalacao_endereco']) ?><?php if (!empty($pedido['instalacao_numero'])): ?>, <?= esc($pedido['instalacao_numero']) ?><?php endif; ?></div>
                <?php if (!empty($pedido['instalacao_complemento'])): ?>
                    <div class="text-xs text-slate-600"><?= esc($pedido['instalacao_complemento']) ?></div>
                <?php endif; ?>
                <?php if (!empty($pedido['instalacao_cidade'])): ?>
                    <div class="text-xs text-slate-600"><?= esc($pedido['instalacao_cidade']) ?><?php if (!empty($pedido['instalacao_estado'])): ?> - <?= esc($pedido['instalacao_estado']) ?><?php endif; ?></div>
                <?php endif; ?>
            <?php else: ?>
                <div class="text-sm text-slate-400 mt-2">Não informado</div>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-6">
        <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="font-semibold text-slate-900">Pagamento</h2>
            <span class="text-xs text-slate-500"><?= esc($rotuloForma) ?></span>
        </div>

        <div class="p-5">
            <div class="grid grid-cols-3 gap-3 mb-4">
                <div class="text-center">
                    <div class="text-xs text-slate-500">Total</div>
                    <div class="text-lg font-bold text-slate-900"><?= moeda($totalPedido) ?></div>
                </div>
                <div class="text-center">
                    <div class="text-xs text-emerald-600">Pago</div>
                    <div class="text-lg font-bold text-emerald-700"><?= moeda($totalPago) ?></div>
                </div>
                <div class="text-center">
                    <div class="text-xs <?= $pendente > 0 ? 'text-amber-600' : 'text-slate-500' ?>">Restante</div>
                    <div class="text-lg font-bold <?= $pendente > 0 ? 'text-amber-700' : 'text-slate-700' ?>"><?= moeda($pendente) ?></div>
                </div>
            </div>

            <?php if (!empty($pedido['parcelas'])): ?>
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Parcelas</div>
                <div class="space-y-2">
                    <?php foreach ($pedido['parcelas'] as $idx => $p):
                        $pago = !empty($p['pago_em']);
                        $vencida = !$pago && !empty($p['vencimento']) && $p['vencimento'] < date('Y-m-d');
                    ?>
                        <div class="flex items-center justify-between p-3 rounded-lg <?= $pago ? 'bg-emerald-50 border border-emerald-200' : ($vencida ? 'bg-red-50 border border-red-200' : 'bg-slate-50 border border-slate-200') ?>">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="h-9 w-9 rounded-full flex-shrink-0 flex items-center justify-center font-bold text-sm <?= $pago ? 'bg-emerald-500 text-white' : ($vencida ? 'bg-red-500 text-white' : 'bg-slate-300 text-slate-700') ?>">
                                    <?php if ($pago): ?>
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    <?php else: ?>
                                        <?= $idx + 1 ?>
                                    <?php endif; ?>
                                </div>
                                <div class="min-w-0">
                                    <div class="text-sm font-medium text-slate-900 truncate"><?= esc(preg_replace('/ — pedido .*/', '', $p['descricao'])) ?></div>
                                    <?php if (!empty($p['vencimento'])): ?>
                                        <div class="text-xs <?= $vencida ? 'text-red-700 font-semibold' : 'text-slate-500' ?>">
                                            <?php if ($pago): ?>
                                                Pago em <?= esc(date('d/m/Y', strtotime($p['pago_em']))) ?>
                                            <?php else: ?>
                                                Vence em <?= esc(data_br($p['vencimento'])) ?>
                                                <?php if ($vencida): ?> · <strong>Em atraso</strong><?php endif; ?>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="text-right flex-shrink-0 ml-3">
                                <div class="font-bold <?= $pago ? 'text-emerald-700' : 'text-slate-900' ?>"><?= moeda($p['valor']) ?></div>
                                <?php if ($pago): ?>
                                    <div class="text-[10px] uppercase font-semibold text-emerald-600 tracking-wider">Pago</div>
                                <?php elseif ($vencida): ?>
                                    <div class="text-[10px] uppercase font-semibold text-red-600 tracking-wider">Vencida</div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if ($pedido['forma_pagamento'] === 'pix' && !empty($cfg['pagamento_pix_chave'])): ?>
                <div class="mt-4 pt-4 border-t border-slate-100">
                    <div class="text-xs text-slate-500 font-semibold">Chave PIX</div>
                    <div class="font-mono text-sm mt-1 break-all"><?= esc($cfg['pagamento_pix_chave']) ?></div>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 font-semibold text-slate-900">Itens do pedido</div>
        <div class="divide-y divide-slate-100">
            <?php foreach ($pedido['itens'] as $item): ?>
                <div class="p-4">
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
                            <span class="text-slate-400 not-italic">Obs:</span> <?= esc($item['observacoes']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <?php if (!empty($pedido['observacoes'])): ?>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mt-4">
            <div class="text-sm font-medium text-slate-700 mb-1">Observações</div>
            <p class="text-sm text-slate-600 whitespace-pre-line"><?= esc($pedido['observacoes']) ?></p>
        </div>
    <?php endif; ?>

    <?php if ($pedido['orcamento_id']): ?>
        <a href="<?php
            $orcModel = new \App\Models\OrcamentoModel();
            $orc = $orcModel->find($pedido['orcamento_id']);
            echo $orc ? base_url('orcamento/' . $orc['codigo']) : '#';
        ?>" class="block mt-4 text-center text-sm text-slate-500 hover:text-brand">Ver orçamento original →</a>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
