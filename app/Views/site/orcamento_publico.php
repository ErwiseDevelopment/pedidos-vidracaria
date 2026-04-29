<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<div class="max-w-4xl mx-auto px-4 py-8">
    <?php if (logado_cliente()): ?>
        <a href="<?= base_url('cliente/orcamentos') ?>" class="text-sm text-slate-500 hover:text-brand inline-flex items-center gap-1 mb-4">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Meus orçamentos
        </a>
    <?php endif; ?>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <div class="text-xs uppercase tracking-wider text-slate-500 font-semibold">Orçamento</div>
            <h1 class="text-2xl md:text-3xl font-bold text-slate-900"><?= esc($orcamento['codigo']) ?></h1>
            <div class="text-sm text-slate-500">Recebido em <?= esc(date('d/m/Y \à\s H:i', strtotime($orcamento['created_at']))) ?></div>
        </div>
        <?= status_badge($orcamento['status']) ?>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-4 mb-6 flex items-center gap-3">
        <svg class="h-5 w-5 text-brand flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"/></svg>
        <div class="flex-1 min-w-0">
            <div class="text-xs text-slate-500">Salve este link para acessar a qualquer momento</div>
            <input type="text" id="link-publico" value="<?= esc($urlPublico) ?>" readonly
                   class="w-full mt-1 px-3 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-sm font-mono text-slate-700">
        </div>
        <button type="button" onclick="copiarLink()" class="bg-slate-900 hover:bg-slate-800 text-white text-sm font-medium px-3 py-2 rounded-lg flex-shrink-0 inline-flex items-center gap-1.5" id="btn-copiar">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
            Copiar
        </button>
    </div>

    <?php if (in_array($orcamento['status'], ['aprovado', 'concluido'], true) && !empty($orcamento['forma_pagamento_escolhida'])):
        $calc = valor_a_pagar($orcamento);
        $rotuloForma = ['pix' => 'PIX à vista', 'cartao' => 'Cartão de crédito', 'dinheiro' => 'Dinheiro'][$calc['forma']] ?? $calc['forma'];
    ?>
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 mb-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="h-10 w-10 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div>
                    <div class="text-xs text-emerald-700 font-semibold uppercase tracking-wider">Aprovado</div>
                    <div class="font-bold text-emerald-900">Pagamento em <?= esc($rotuloForma) ?></div>
                </div>
            </div>
            <div class="space-y-1 text-sm">
                <div class="flex justify-between"><span class="text-slate-700">Itens aprovados</span><span class="font-medium"><?= moeda($calc['base']) ?></span></div>
                <?php if ($calc['desconto_pix'] > 0): ?>
                    <div class="flex justify-between text-emerald-700">
                        <span>Desconto PIX (<?= number_format($calc['pct_pix'], $calc['pct_pix'] == intval($calc['pct_pix']) ? 0 : 1, ',', '') ?>%)</span>
                        <span>− <?= moeda($calc['desconto_pix']) ?></span>
                    </div>
                <?php endif; ?>
                <div class="flex justify-between pt-2 mt-1 border-t border-emerald-200">
                    <span class="font-semibold text-slate-900">Total a pagar</span>
                    <span class="text-2xl font-bold text-emerald-700"><?= moeda($calc['final']) ?></span>
                </div>
            </div>
            <?php if ($calc['forma'] === 'pix' && !empty($cfg['pagamento_pix_chave'])): ?>
                <div class="mt-3 pt-3 border-t border-emerald-200">
                    <div class="text-xs text-emerald-700 font-semibold">Chave PIX</div>
                    <div class="font-mono text-sm mt-0.5 break-all"><?= esc($cfg['pagamento_pix_chave']) ?></div>
                </div>
            <?php endif; ?>

            <?php
            $pedidoVinculado = (new \App\Models\PedidoModel())->where('orcamento_id', $orcamento['id'])->first();
            if ($pedidoVinculado):
            ?>
                <div class="mt-4 pt-4 border-t border-emerald-200">
                    <a href="<?= base_url('pedido/' . $pedidoVinculado['codigo']) ?>" class="flex items-center justify-between gap-2 bg-white hover:bg-slate-50 border border-emerald-300 rounded-xl px-4 py-3 transition">
                        <div>
                            <div class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Pedido confirmado</div>
                            <div class="font-bold text-slate-900"><?= esc($pedidoVinculado['codigo']) ?></div>
                            <div class="text-xs text-slate-600 mt-0.5">Acompanhe parcelas, instalação e status</div>
                        </div>
                        <svg class="h-5 w-5 text-brand" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if (in_array($orcamento['status'], ['respondido', 'aprovado', 'concluido'], true) && $orcamento['valor_final'] !== null): ?>
        <?php
        $cfg = config_site();
        $valorOriginal = (float) $orcamento['valor_final'];
        $temDesconto = !empty($orcamento['desconto_valor']) || !empty($orcamento['desconto_percentual']);
        $valorFinal = valor_com_desconto($valorOriginal, (float) ($orcamento['desconto_valor'] ?? 0), (float) ($orcamento['desconto_percentual'] ?? 0));
        $formasOferecidas = array_filter(explode(',', (string) ($orcamento['formas_pagamento'] ?? '')));
        $temPix      = in_array('pix', $formasOferecidas);
        $temCartao   = in_array('cartao', $formasOferecidas);
        $temDinheiro = in_array('dinheiro', $formasOferecidas);
        $maxParcelas = (int) ($orcamento['parcelas_max'] ?? 6);
        $parcelas    = parcelar($valorFinal, $maxParcelas);
        ?>

        <div class="bg-white rounded-2xl border border-sky-100 shadow-sm p-6 mb-6">
            <div class="flex items-center gap-2 mb-1">
                <svg class="h-5 w-5 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <h2 class="font-semibold text-slate-900">Resposta da vidraçaria</h2>
            </div>
            <?php if (!empty($orcamento['resposta_admin'])): ?>
                <p class="text-sm text-slate-700 whitespace-pre-line mt-3"><?= esc($orcamento['resposta_admin']) ?></p>
            <?php endif; ?>

            <div class="mt-4 pt-4 border-t border-slate-100">
                <?php if ($temDesconto): ?>
                    <div class="flex items-center justify-between text-sm text-slate-500 mb-1">
                        <span>Valor original</span>
                        <span class="line-through"><?= moeda($valorOriginal) ?></span>
                    </div>
                    <div class="flex items-center justify-between text-sm text-emerald-700 mb-2">
                        <span>Desconto<?= $orcamento['desconto_percentual'] ? ' ('. number_format((float) $orcamento['desconto_percentual'], 0) .'%)' : '' ?></span>
                        <span>− <?= moeda($valorOriginal - $valorFinal) ?></span>
                    </div>
                <?php endif; ?>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-slate-700">Valor final</span>
                    <span class="text-3xl font-bold text-brand"><?= moeda($valorFinal) ?></span>
                </div>
            </div>

            <?php if ($temPix || $temCartao || $temDinheiro): ?>
                <div class="mt-5 pt-5 border-t border-slate-100">
                    <h3 class="text-sm font-semibold text-slate-900 mb-3">Formas de pagamento</h3>
                    <div class="space-y-3">
                        <?php if ($temPix): ?>
                            <div class="border border-slate-200 rounded-xl p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xs">PIX</div>
                                        <div>
                                            <div class="font-medium">À vista no PIX</div>
                                            <div class="text-xs text-slate-500">Sem taxas adicionais</div>
                                        </div>
                                    </div>
                                    <div class="font-semibold text-emerald-700"><?= moeda($valorFinal) ?></div>
                                </div>
                                <?php if (!empty($cfg['pagamento_pix_chave'])): ?>
                                    <div class="mt-3 pt-3 border-t border-slate-100 text-sm">
                                        <div class="text-xs text-slate-500">Chave PIX</div>
                                        <div class="font-mono mt-0.5 break-all"><?= esc($cfg['pagamento_pix_chave']) ?></div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($temCartao): ?>
                            <div class="border border-slate-200 rounded-xl p-4">
                                <div class="flex items-center gap-3 mb-3">
                                    <div class="h-10 w-10 rounded-lg bg-violet-50 text-violet-600 flex items-center justify-center">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h.01M11 15h2M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    </div>
                                    <div>
                                        <div class="font-medium">Cartão de crédito</div>
                                        <div class="text-xs text-slate-500">Em até <?= $maxParcelas ?>x</div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                    <?php foreach ($parcelas as $n => $valorParcela): ?>
                                        <div class="bg-slate-50 rounded-lg px-3 py-2 text-sm">
                                            <span class="font-semibold"><?= $n ?>x</span>
                                            <span class="text-slate-600">de <?= moeda($valorParcela) ?></span>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if ($temDinheiro): ?>
                            <div class="border border-slate-200 rounded-xl p-4 flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="h-10 w-10 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    </div>
                                    <div>
                                        <div class="font-medium">Dinheiro</div>
                                        <div class="text-xs text-slate-500">Pago no ato</div>
                                    </div>
                                </div>
                                <div class="font-semibold"><?= moeda($valorFinal) ?></div>
                            </div>
                        <?php endif; ?>

                        <?php if (!empty($cfg['pagamento_observacoes'])): ?>
                            <p class="text-xs text-slate-500 italic"><?= esc($cfg['pagamento_observacoes']) ?></p>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($orcamento['entrega_prevista'])): ?>
                <div class="mt-5 pt-5 border-t border-slate-100">
                    <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 rounded-xl p-4">
                        <svg class="h-6 w-6 text-emerald-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <div>
                            <div class="text-xs font-medium text-emerald-700 uppercase tracking-wider">Entrega prevista</div>
                            <div class="text-lg font-bold text-emerald-900"><?= esc(data_br($orcamento['entrega_prevista'])) ?></div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($orcamento['status'] === 'respondido'): ?>
                <div class="mt-5 pt-5 border-t border-slate-100 flex flex-col sm:flex-row gap-2">
                    <button type="button" onclick="abrirModalAprovar()"
                            class="w-full bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-3 rounded-xl text-sm font-semibold flex-1">
                        Aprovar orçamento
                    </button>
                    <form method="post" action="<?= base_url('orcamento/' . $orcamento['codigo'] . '/recusar') ?>" onsubmit="return confirm('Tem certeza que deseja recusar?')">
                        <?= csrf_field() ?>
                        <button class="w-full bg-white border border-red-300 hover:bg-red-50 text-red-700 px-5 py-3 rounded-xl text-sm font-semibold">Recusar</button>
                    </form>
                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-5 mb-6 flex items-start gap-3">
            <svg class="h-5 w-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <div>
                <h2 class="font-semibold text-amber-900">Aguardando análise</h2>
                <p class="text-sm text-amber-800 mt-1">Sua solicitação foi recebida. Em até 24h enviaremos a resposta com o valor final, formas de pagamento e prazo.</p>
            </div>
        </div>
    <?php endif; ?>

    <?php $mostrarValores = in_array($orcamento['status'], ['respondido', 'aprovado', 'concluido'], true); ?>
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-100 font-semibold text-slate-900">Itens solicitados</div>
        <div class="divide-y divide-slate-100">
            <?php foreach ($orcamento['itens'] as $item): ?>
                <div class="p-4">
                    <div class="flex justify-between gap-3">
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
                                    <span class="text-slate-400 not-italic">Obs:</span> <?= esc($item['observacoes']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if ($mostrarValores): ?>
                            <div class="text-right flex-shrink-0">
                                <?php if (!empty($item['desconto_valor'])): ?>
                                    <div class="text-xs text-slate-400 line-through"><?= moeda((float) $item['preco_total'] + (float) $item['desconto_valor']) ?></div>
                                    <div class="text-xs text-emerald-600">− <?= moeda($item['desconto_valor']) ?></div>
                                <?php endif; ?>
                                <div class="font-bold text-brand text-lg"><?= moeda($item['preco_total']) ?></div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if ($mostrarValores): ?>
            <?php $totalItens = array_sum(array_map(fn($i) => (float) $i['preco_total'], $orcamento['itens'])); ?>
            <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/50 flex items-center justify-between text-sm">
                <span class="text-slate-600">Soma dos itens</span>
                <span class="font-semibold text-slate-900"><?= moeda($totalItens) ?></span>
            </div>
        <?php endif; ?>
    </div>

    <?php if (!empty($orcamento['observacoes'])): ?>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mt-4">
            <div class="text-sm font-medium text-slate-700 mb-1">Suas observações</div>
            <p class="text-sm text-slate-600 whitespace-pre-line"><?= esc($orcamento['observacoes']) ?></p>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mt-4">
        <div class="text-sm font-medium text-slate-700 mb-3">Dados informados</div>
        <dl class="grid sm:grid-cols-2 gap-x-6 gap-y-2 text-sm">
            <div><dt class="text-xs text-slate-500">Nome</dt><dd><?= esc($orcamento['nome']) ?></dd></div>
            <div><dt class="text-xs text-slate-500">E-mail</dt><dd><?= esc($orcamento['email']) ?></dd></div>
            <div><dt class="text-xs text-slate-500">Telefone</dt><dd><?= esc($orcamento['telefone']) ?></dd></div>
            <?php if (!empty($orcamento['cidade'])): ?>
                <div><dt class="text-xs text-slate-500">Cidade</dt><dd><?= esc($orcamento['cidade']) ?><?php if (!empty($orcamento['estado'])): ?> / <?= esc($orcamento['estado']) ?><?php endif; ?></dd></div>
            <?php endif; ?>
        </dl>
    </div>
</div>

<?php if ($orcamento['status'] === 'respondido'):
    $cfgModal = config_site();
    $formasOferecidas = array_filter(explode(',', (string) ($orcamento['formas_pagamento'] ?? '')));
    $temPixModal      = in_array('pix', $formasOferecidas);
    $temCartaoModal   = in_array('cartao', $formasOferecidas);
    $temDinheiroModal = in_array('dinheiro', $formasOferecidas);
    $pctPixModal      = (float) ($cfgModal['pagamento_pix_desconto_percentual'] ?? 5);
?>
<div id="modal-aprovar" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-end sm:items-center justify-center p-0 sm:p-4">
    <form method="post" action="<?= base_url('orcamento/' . $orcamento['codigo'] . '/aprovar') ?>"
          class="bg-white rounded-t-3xl sm:rounded-2xl w-full sm:max-w-lg max-h-[90vh] overflow-y-auto">
        <?= csrf_field() ?>
        <input type="hidden" name="modo" id="modal-modo" value="tudo">

        <div class="p-6">
            <div class="flex items-start justify-between mb-5">
                <div class="flex items-center gap-3">
                    <div class="h-11 w-11 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center flex-shrink-0">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h2 class="text-xl font-bold text-slate-900">Confirmar aprovação</h2>
                </div>
                <button type="button" onclick="fecharModalAprovar()" class="p-1 text-slate-400 hover:text-slate-700">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div class="mb-5">
                <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">1. Itens a aprovar</div>
                <div class="space-y-2">
                    <label class="flex items-center gap-3 p-3 border-2 border-slate-200 rounded-xl cursor-pointer has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50 transition">
                        <input type="radio" name="modo_radio" value="tudo" checked class="h-4 w-4 text-emerald-600" onchange="modoItens('tudo')">
                        <div class="flex-1">
                            <div class="font-semibold text-slate-900 text-sm">Aprovar todos os <?= count($orcamento['itens']) ?> itens</div>
                            <div class="text-xs text-slate-500">Pedido vai com tudo do orçamento</div>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-3 border-2 border-slate-200 rounded-xl cursor-pointer has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50 transition">
                        <input type="radio" name="modo_radio" value="parcial" class="h-4 w-4 text-emerald-600" onchange="modoItens('parcial')">
                        <div class="flex-1">
                            <div class="font-semibold text-slate-900 text-sm">Aprovar apenas alguns</div>
                            <div class="text-xs text-slate-500">Você escolhe quais</div>
                        </div>
                    </label>
                </div>

                <div id="lista-itens" class="hidden mt-3 space-y-1 pl-2 border-l-2 border-emerald-200">
                    <?php foreach ($orcamento['itens'] as $item): ?>
                        <label class="flex items-start gap-2.5 p-2 rounded-lg cursor-pointer has-[:checked]:bg-emerald-50/50 transition">
                            <input type="checkbox" name="itens_aprovados[]" value="<?= $item['id'] ?>" checked
                                   data-valor="<?= $item['preco_total'] ?>"
                                   class="item-aprov mt-0.5 h-4 w-4 rounded border-slate-300 text-emerald-600">
                            <div class="flex-1 min-w-0 text-sm">
                                <div class="font-medium text-slate-900"><?= esc($item['produto_nome']) ?></div>
                                <?php if (!empty($item['opcoes'])): ?>
                                    <div class="text-xs text-slate-500">
                                        <?php foreach ($item['opcoes'] as $k => $v): ?>
                                            <span class="inline-block mr-1.5"><?= esc($k) ?>: <strong><?= esc($v) ?></strong></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <span class="text-sm font-semibold text-slate-700 flex-shrink-0"><?= moeda($item['preco_total']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if ($temPixModal || $temCartaoModal || $temDinheiroModal): ?>
                <div class="mb-5">
                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">2. Forma de pagamento</div>
                    <div class="space-y-2">
                        <?php if ($temPixModal): ?>
                            <label class="flex items-center gap-3 p-3 border-2 border-slate-200 rounded-xl cursor-pointer has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50 transition">
                                <input type="radio" name="forma_pagamento_escolhida" value="pix" required class="forma-pag h-4 w-4 text-emerald-600">
                                <div class="h-9 w-9 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-xs">PIX</div>
                                <div class="flex-1">
                                    <div class="font-semibold text-slate-900 text-sm">PIX à vista</div>
                                    <?php if ($pctPixModal > 0): ?>
                                        <div class="text-xs text-emerald-700 font-semibold">−<?= number_format($pctPixModal, $pctPixModal == intval($pctPixModal) ? 0 : 1, ',', '') ?>% de desconto</div>
                                    <?php endif; ?>
                                </div>
                            </label>
                        <?php endif; ?>
                        <?php if ($temCartaoModal): ?>
                            <label class="flex items-center gap-3 p-3 border-2 border-slate-200 rounded-xl cursor-pointer has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50 transition">
                                <input type="radio" name="forma_pagamento_escolhida" value="cartao" required class="forma-pag h-4 w-4 text-emerald-600">
                                <div class="h-9 w-9 rounded-lg bg-violet-100 text-violet-700 flex items-center justify-center">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h.01M11 15h2M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                </div>
                                <div class="flex-1">
                                    <div class="font-semibold text-slate-900 text-sm">Cartão de crédito</div>
                                    <div class="text-xs text-slate-500">Em até <?= (int) ($orcamento['parcelas_max'] ?? 6) ?>x</div>
                                </div>
                            </label>
                        <?php endif; ?>
                        <?php if ($temDinheiroModal): ?>
                            <label class="flex items-center gap-3 p-3 border-2 border-slate-200 rounded-xl cursor-pointer has-[:checked]:border-emerald-500 has-[:checked]:bg-emerald-50 transition">
                                <input type="radio" name="forma_pagamento_escolhida" value="dinheiro" required class="forma-pag h-4 w-4 text-emerald-600">
                                <div class="h-9 w-9 rounded-lg bg-amber-100 text-amber-700 flex items-center justify-center">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                </div>
                                <div class="flex-1">
                                    <div class="font-semibold text-slate-900 text-sm">Dinheiro</div>
                                    <div class="text-xs text-slate-500">Pago no ato</div>
                                </div>
                            </label>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 mb-5">
                <div class="flex justify-between text-sm text-slate-600 mb-1">
                    <span>Itens aprovados</span>
                    <span id="modal-subtotal">—</span>
                </div>
                <div id="modal-linha-pix" class="hidden justify-between text-sm text-emerald-700 mb-1">
                    <span>Desconto PIX</span>
                    <span id="modal-desconto-pix">—</span>
                </div>
                <div class="flex justify-between font-bold text-lg pt-2 border-t border-slate-200 mt-2">
                    <span class="text-slate-900">Total a pagar</span>
                    <span class="text-emerald-700" id="modal-total">—</span>
                </div>
            </div>

            <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-3.5 rounded-xl font-semibold">Confirmar aprovação</button>
            <button type="button" onclick="fecharModalAprovar()" class="w-full mt-2 px-5 py-2 text-slate-500 hover:text-slate-700 text-sm">Cancelar</button>
        </div>
    </form>
</div>
<?php endif; ?>

<script>
const PCT_PIX_MODAL = <?= $pctPixModal ?? 5 ?>;
function abrirModalAprovar() {
    document.getElementById('modal-aprovar')?.classList.remove('hidden');
    document.body.style.overflow = 'hidden';
    recalcularModal();
}
function fecharModalAprovar() {
    document.getElementById('modal-aprovar')?.classList.add('hidden');
    document.body.style.overflow = '';
}
function modoItens(modo) {
    document.getElementById('modal-modo').value = modo;
    document.getElementById('lista-itens').classList.toggle('hidden', modo === 'tudo');
    recalcularModal();
}
function recalcularModal() {
    const modal = document.getElementById('modal-aprovar');
    if (!modal) return;
    const modo = document.getElementById('modal-modo').value;
    let subtotal = 0;
    if (modo === 'tudo') {
        modal.querySelectorAll('.item-aprov').forEach(c => subtotal += parseFloat(c.dataset.valor) || 0);
    } else {
        modal.querySelectorAll('.item-aprov:checked').forEach(c => subtotal += parseFloat(c.dataset.valor) || 0);
    }
    const formaSel = modal.querySelector('.forma-pag:checked');
    const isPix = formaSel?.value === 'pix';
    const desconto = isPix ? (subtotal * PCT_PIX_MODAL / 100) : 0;
    const total = Math.max(0, subtotal - desconto);
    const fmt = v => v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    modal.querySelector('#modal-subtotal').textContent = fmt(subtotal);
    modal.querySelector('#modal-total').textContent = fmt(total);
    const linha = modal.querySelector('#modal-linha-pix');
    if (isPix && desconto > 0) {
        linha.classList.remove('hidden');
        linha.classList.add('flex');
        modal.querySelector('#modal-desconto-pix').textContent = '− ' + fmt(desconto);
    } else {
        linha.classList.add('hidden');
        linha.classList.remove('flex');
    }
}
document.querySelectorAll('.item-aprov, .forma-pag').forEach(el => el.addEventListener('change', recalcularModal));

function copiarLink() {
    const input = document.getElementById('link-publico');
    input.select();
    input.setSelectionRange(0, 99999);
    navigator.clipboard.writeText(input.value).then(() => {
        const btn = document.getElementById('btn-copiar');
        const txt = btn.innerHTML;
        btn.innerHTML = '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg> Copiado!';
        btn.classList.add('bg-emerald-600');
        btn.classList.remove('bg-slate-900', 'hover:bg-slate-800');
        setTimeout(() => {
            btn.innerHTML = txt;
            btn.classList.remove('bg-emerald-600');
            btn.classList.add('bg-slate-900', 'hover:bg-slate-800');
        }, 2000);
    });
}
</script>

<?= $this->endSection() ?>
