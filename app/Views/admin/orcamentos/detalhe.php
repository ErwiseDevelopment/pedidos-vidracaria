<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<a href="<?= base_url('admin/orcamentos') ?>" class="text-sm text-slate-500 hover:text-sky-600">← Todos os orçamentos</a>

<?php if (is_vidraceiro()): ?>
    <div class="mt-3 bg-sky-50 border border-sky-200 text-sky-800 px-4 py-2.5 rounded-xl text-sm flex items-center gap-2">
        <svg class="h-4 w-4 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        Modo somente leitura — orçamentos só podem ser editados por administradores.
    </div>
<?php endif; ?>

<div class="flex items-start justify-between gap-3 mt-3 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Orçamento <?= esc($orcamento['codigo']) ?></h1>
        <div class="text-sm text-slate-500"><?= esc($orcamento['created_at']) ?></div>
    </div>
    <?= status_badge($orcamento['status']) ?>
</div>

<div class="grid lg:grid-cols-[1fr_360px] gap-6">
    <div class="space-y-4">
        <?php
        $itensAprovados = array_filter($orcamento['itens'], fn($i) => ($i['aprovado'] ?? null) === '1' || ($i['aprovado'] ?? null) === 1);
        $itensRecusados = array_filter($orcamento['itens'], fn($i) => ($i['aprovado'] ?? null) === '0' || ($i['aprovado'] ?? null) === 0);
        $totalAprovado = array_sum(array_map(fn($i) => (float) $i['preco_total'], $itensAprovados));
        $aprovacaoParcial = $orcamento['status'] === 'aprovado' && count($itensRecusados) > 0;
        ?>

        <?php if ($orcamento['status'] === 'aprovado' && !empty($orcamento['forma_pagamento_escolhida'])):
            $calcAdmin = valor_a_pagar($orcamento);
            $rotuloFormaAdmin = ['pix' => 'PIX à vista', 'cartao' => 'Cartão', 'dinheiro' => 'Dinheiro'][$calcAdmin['forma']] ?? $calcAdmin['forma'];
            $pedidoExistente = (new \App\Models\PedidoModel())->where('orcamento_id', $orcamento['id'])->first();
        ?>
            <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5">
                <div class="flex items-start justify-between gap-3 flex-wrap">
                    <div class="flex items-center gap-3">
                        <div class="h-11 w-11 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <div class="text-xs text-emerald-700 font-semibold uppercase tracking-wider">Aprovado pelo cliente</div>
                            <div class="font-bold text-emerald-900">Forma escolhida: <?= esc($rotuloFormaAdmin) ?></div>
                            <?php if ($aprovacaoParcial): ?>
                                <div class="text-xs text-amber-700 font-medium mt-0.5">⚠ Aprovação parcial — <?= count($itensAprovados) ?> de <?= count($orcamento['itens']) ?> itens</div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="text-xs text-emerald-700">Total a receber</div>
                        <div class="text-2xl font-bold text-emerald-700"><?= moeda($calcAdmin['final']) ?></div>
                        <?php if ($calcAdmin['desconto_pix'] > 0): ?>
                            <div class="text-xs text-emerald-600">após desconto PIX de <?= moeda($calcAdmin['desconto_pix']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-t border-emerald-200">
                    <?php if ($pedidoExistente): ?>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="text-sm text-emerald-900">Pedido <strong><?= esc($pedidoExistente['codigo']) ?></strong> já gerado.</div>
                            <a href="<?= base_url('admin/pedidos/' . $pedidoExistente['id']) ?>" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-semibold inline-flex items-center gap-1.5">
                                Abrir pedido
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                            </a>
                        </div>
                    <?php else:
                        $valorPedido = $calcAdmin['final'];
                        $maxParcelasCartao = (int) ($orcamento['parcelas_max'] ?? 6);
                    ?>
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <div class="text-sm text-emerald-900">Pronto para gerar o pedido. Defina o parcelamento.</div>
                            <?php if (is_admin()): ?>
                            <button type="button" onclick="abrirModalGerar()" class="bg-slate-900 hover:bg-slate-800 text-white px-5 py-2.5 rounded-xl text-sm font-semibold inline-flex items-center gap-1.5">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"/></svg>
                                Gerar pedido
                            </button>
                            <?php endif; ?>
                        </div>

                        <div id="modal-gerar" class="hidden fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-end sm:items-center justify-center p-0 sm:p-4">
                            <form method="post" action="<?= base_url('admin/pedidos/gerar/' . $orcamento['id']) ?>"
                                  class="bg-white rounded-t-3xl sm:rounded-2xl w-full sm:max-w-xl max-h-[90vh] overflow-y-auto">
                                <?= csrf_field() ?>

                                <div class="p-6">
                                    <div class="flex items-start justify-between mb-5">
                                        <div>
                                            <h2 class="text-xl font-bold text-slate-900">Gerar pedido</h2>
                                            <p class="text-sm text-slate-500 mt-0.5">Cliente escolheu: <strong><?= esc($rotuloFormaAdmin) ?></strong> · Total <strong><?= moeda($valorPedido) ?></strong></p>
                                        </div>
                                        <button type="button" onclick="fecharModalGerar()" class="p-1 text-slate-400 hover:text-slate-700">
                                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </div>

                                    <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Forma de cobrança</div>

                                    <div class="space-y-2 mb-4">
                                        <label class="flex items-start gap-3 p-3 border-2 border-slate-200 rounded-xl cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-brand-soft transition">
                                            <input type="radio" name="modo_parcelamento" value="vista" class="modo-rad mt-0.5 h-4 w-4 text-brand">
                                            <div class="flex-1">
                                                <div class="font-semibold text-slate-900 text-sm">À vista — 1 parcela</div>
                                                <div class="text-xs text-slate-500">Pagamento total no ato (PIX, dinheiro)</div>
                                            </div>
                                        </label>

                                        <label class="flex items-start gap-3 p-3 border-2 border-slate-200 rounded-xl cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-brand-soft transition">
                                            <input type="radio" name="modo_parcelamento" value="entrada_saldo" checked class="modo-rad mt-0.5 h-4 w-4 text-brand">
                                            <div class="flex-1">
                                                <div class="font-semibold text-slate-900 text-sm">Entrada + Saldo na instalação</div>
                                                <div class="text-xs text-slate-500">Padrão: 50% agora + 50% na entrega/instalação</div>
                                                <div class="modo-entrada-fields hidden mt-2">
                                                    <label class="text-xs">% de entrada
                                                        <input type="number" name="percentual_entrada" value="50" min="1" max="99" class="w-24 mt-0.5 px-2 py-1 border border-slate-300 rounded text-sm">
                                                    </label>
                                                </div>
                                            </div>
                                        </label>

                                        <label class="flex items-start gap-3 p-3 border-2 border-slate-200 rounded-xl cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-brand-soft transition">
                                            <input type="radio" name="modo_parcelamento" value="parcelas" class="modo-rad mt-0.5 h-4 w-4 text-brand">
                                            <div class="flex-1">
                                                <div class="font-semibold text-slate-900 text-sm">Parcelado — N parcelas iguais</div>
                                                <div class="text-xs text-slate-500">Indicado para cartão de crédito (cliente escolheu até <?= $maxParcelasCartao ?>x)</div>
                                                <div class="modo-parcelas-fields hidden mt-2 grid grid-cols-2 gap-2">
                                                    <label class="text-xs">Nº parcelas
                                                        <input type="number" name="qtd_parcelas" value="<?= min(2, $maxParcelasCartao) ?>" min="1" max="24" class="w-full mt-0.5 px-2 py-1 border border-slate-300 rounded text-sm">
                                                    </label>
                                                    <label class="text-xs">Intervalo (dias)
                                                        <input type="number" name="intervalo_dias" value="30" min="1" max="60" class="w-full mt-0.5 px-2 py-1 border border-slate-300 rounded text-sm">
                                                    </label>
                                                </div>
                                            </div>
                                        </label>
                                    </div>

                                    <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 mb-4">
                                        <div class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-2">Preview das parcelas</div>
                                        <div id="preview-parcelas" class="space-y-1 text-sm"></div>
                                    </div>

                                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-3 rounded-xl font-semibold">Confirmar e gerar pedido</button>
                                    <button type="button" onclick="fecharModalGerar()" class="w-full mt-2 px-5 py-2 text-slate-500 hover:text-slate-700 text-sm">Cancelar</button>
                                </div>
                            </form>
                        </div>

                        <script>
                        const VALOR_PEDIDO = <?= $valorPedido ?>;
                        const fmtR = v => v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
                        function abrirModalGerar() { document.getElementById('modal-gerar').classList.remove('hidden'); document.body.style.overflow='hidden'; previewParcelas(); }
                        function fecharModalGerar() { document.getElementById('modal-gerar').classList.add('hidden'); document.body.style.overflow=''; }
                        function previewParcelas() {
                            const modo = document.querySelector('.modo-rad:checked')?.value;
                            const cont = document.getElementById('preview-parcelas');
                            document.querySelector('.modo-entrada-fields').classList.toggle('hidden', modo !== 'entrada_saldo');
                            document.querySelector('.modo-parcelas-fields').classList.toggle('hidden', modo !== 'parcelas');
                            const hoje = new Date();
                            const fmtData = d => d.toLocaleDateString('pt-BR');
                            let linhas = [];
                            if (modo === 'vista') {
                                linhas.push(`<div class="flex justify-between"><span>1 parcela única</span><span class="font-semibold">${fmtR(VALOR_PEDIDO)} · ${fmtData(hoje)}</span></div>`);
                            } else if (modo === 'entrada_saldo') {
                                const pct = parseFloat(document.querySelector('input[name="percentual_entrada"]').value) || 50;
                                const entrada = Math.round(VALOR_PEDIDO * pct / 100 * 100) / 100;
                                const saldo = Math.round((VALOR_PEDIDO - entrada) * 100) / 100;
                                linhas.push(`<div class="flex justify-between"><span>Entrada (${pct}%)</span><span class="font-semibold">${fmtR(entrada)} · ${fmtData(hoje)}</span></div>`);
                                linhas.push(`<div class="flex justify-between"><span>Saldo na instalação</span><span class="font-semibold">${fmtR(saldo)} · na entrega</span></div>`);
                            } else if (modo === 'parcelas') {
                                const n = Math.max(1, parseInt(document.querySelector('input[name="qtd_parcelas"]').value) || 2);
                                const dias = parseInt(document.querySelector('input[name="intervalo_dias"]').value) || 30;
                                const valor = Math.round(VALOR_PEDIDO / n * 100) / 100;
                                for (let i = 1; i <= n; i++) {
                                    const d = new Date(hoje.getTime() + (i - 1) * dias * 86400000);
                                    linhas.push(`<div class="flex justify-between"><span>Parcela ${i}/${n}</span><span class="font-semibold">${fmtR(valor)} · ${fmtData(d)}</span></div>`);
                                }
                            }
                            cont.innerHTML = linhas.join('');
                        }
                        document.querySelectorAll('.modo-rad, input[name="percentual_entrada"], input[name="qtd_parcelas"], input[name="intervalo_dias"]')
                            .forEach(el => el.addEventListener('input', previewParcelas));
                        </script>
                    <?php endif; ?>
                </div>
            </div>
        <?php elseif ($aprovacaoParcial): ?>
            <div class="bg-amber-50 border border-amber-300 rounded-2xl p-5">
                <div class="flex items-start gap-3">
                    <svg class="h-6 w-6 text-amber-600 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <div class="flex-1">
                        <h3 class="font-semibold text-amber-900">Aprovação parcial</h3>
                        <p class="text-sm text-amber-800 mt-1">Cliente aprovou <strong><?= count($itensAprovados) ?> de <?= count($orcamento['itens']) ?> itens</strong>. Total aprovado: <strong><?= moeda($totalAprovado) ?></strong>.</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <form method="post" action="<?= base_url('admin/orcamentos/atualizar-itens/' . $orcamento['id']) ?>" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <?= csrf_field() ?>
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="font-semibold text-slate-900">Itens</h2>
                <p class="text-xs text-slate-500 mt-0.5">Defina o valor cobrado e desconto de cada item.</p>
            </div>
            <div class="divide-y divide-slate-100">
                <?php foreach ($orcamento['itens'] as $item):
                    $valorBruto = (float) $item['preco_total'] + (float) ($item['desconto_valor'] ?? 0);
                    $aprovado = $item['aprovado'] ?? null;
                ?>
                    <div class="p-4 <?= $aprovado === '0' || $aprovado === 0 ? 'opacity-60 bg-slate-50/40' : '' ?>">
                        <div class="flex flex-col md:flex-row md:items-start gap-4">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <div class="font-medium text-slate-900"><?= esc($item['produto_nome']) ?></div>
                                    <?php if ($aprovado === '1' || $aprovado === 1): ?>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-xs font-medium">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                            Aprovado pelo cliente
                                        </span>
                                    <?php elseif ($aprovado === '0' || $aprovado === 0): ?>
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-red-100 text-red-800 text-xs font-medium">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            Não aprovado
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <div class="text-sm text-slate-600 mt-1">Qtd: <?= esc($item['quantidade']) ?></div>
                                <?php if (!empty($item['opcoes'])): ?>
                                    <div class="text-xs text-slate-500 mt-1">
                                        <?php foreach ($item['opcoes'] as $k => $v): ?>
                                            <span class="inline-block mr-2"><?= esc($k) ?>: <strong><?= esc($v) ?></strong></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <div class="mt-3">
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Observações deste item</label>
                                    <textarea name="itens[<?= $item['id'] ?>][observacoes]" rows="2"
                                              class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg text-sm"
                                              placeholder="Detalhes específicos, observações técnicas..."><?= esc($item['observacoes']) ?></textarea>
                                </div>
                            </div>
                            <div class="md:w-72 grid grid-cols-2 gap-2 flex-shrink-0">
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Valor (R$)</label>
                                    <input type="text" name="itens[<?= $item['id'] ?>][valor]"
                                           value="<?= number_format($valorBruto, 2, ',', '') ?>"
                                           data-item-id="<?= $item['id'] ?>" data-campo="valor"
                                           class="item-input w-full px-3 py-2 border border-slate-200 bg-white rounded-lg text-sm font-semibold">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-600 mb-1">Desconto (R$)</label>
                                    <input type="text" name="itens[<?= $item['id'] ?>][desconto_valor]"
                                           value="<?= !empty($item['desconto_valor']) ? number_format((float) $item['desconto_valor'], 2, ',', '') : '' ?>"
                                           placeholder="0,00"
                                           data-item-id="<?= $item['id'] ?>" data-campo="desconto"
                                           class="item-input w-full px-3 py-2 border border-slate-200 bg-white rounded-lg text-sm">
                                </div>
                                <div class="col-span-2 flex items-center justify-between bg-slate-50 rounded-lg px-3 py-2">
                                    <span class="text-xs text-slate-600">Final</span>
                                    <span class="font-bold text-emerald-700" data-item-final="<?= $item['id'] ?>"><?= moeda($item['preco_total']) ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <span class="text-sm text-slate-600">Total dos itens</span>
                    <span class="text-2xl font-bold text-brand ml-3" id="total-itens"><?= moeda($orcamento['valor_estimado']) ?></span>
                </div>
                <?php if (is_admin()): ?>
                <button class="btn-brand text-white px-5 py-2.5 rounded-xl font-semibold inline-flex items-center justify-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Salvar itens
                </button>
                <?php endif; ?>
            </div>
        </form>

        <script>
        (function() {
            function moedaBR(v) {
                return (Number(v) || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
            }
            function recalcular() {
                const ids = new Set();
                document.querySelectorAll('.item-input').forEach(i => ids.add(i.dataset.itemId));
                let total = 0;
                ids.forEach(id => {
                    const valorEl = document.querySelector(`.item-input[data-item-id="${id}"][data-campo="valor"]`);
                    const descEl  = document.querySelector(`.item-input[data-item-id="${id}"][data-campo="desconto"]`);
                    const finalEl = document.querySelector(`[data-item-final="${id}"]`);
                    const valor = parseFloat((valorEl?.value || '0').replace(',', '.')) || 0;
                    const desc  = parseFloat((descEl?.value || '0').replace(',', '.')) || 0;
                    const f = Math.max(0, valor - Math.min(desc, valor));
                    if (finalEl) finalEl.textContent = moedaBR(f);
                    total += f;
                });
                document.getElementById('total-itens').textContent = moedaBR(total);
            }
            document.querySelectorAll('.item-input').forEach(i => i.addEventListener('input', recalcular));
        })();
        </script>

        <?php if (!empty($orcamento['observacoes'])): ?>
            <div class="bg-white rounded-xl shadow-sm p-5">
                <div class="text-sm font-medium text-slate-700 mb-1">Observações do cliente</div>
                <p class="text-sm text-slate-600 whitespace-pre-line"><?= esc($orcamento['observacoes']) ?></p>
            </div>
        <?php endif; ?>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="font-semibold text-slate-900 mb-3">Responder ao cliente</h2>
            <form method="post" action="<?= base_url('admin/orcamentos/responder/' . $orcamento['id']) ?>" class="space-y-4">
                <?= csrf_field() ?>

                <div class="grid md:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-sm font-medium mb-1">Valor final (R$)</label>
                        <?php $valorPreenchido = $orcamento['valor_final'] ?? $orcamento['valor_estimado']; ?>
                        <input type="text" name="valor_final" id="valor-final" value="<?= number_format((float) $valorPreenchido, 2, ',', '') ?>" placeholder="850,00" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
                        <?php if ($orcamento['valor_final'] === null): ?>
                            <p class="text-xs text-slate-500 mt-1">Pré-preenchido com a soma dos itens. Ajuste se precisar.</p>
                        <?php endif; ?>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Desconto (R$)</label>
                        <input type="text" name="desconto_valor" id="desconto-valor" value="<?= $orcamento['desconto_valor'] !== null ? number_format((float) $orcamento['desconto_valor'], 2, ',', '') : '' ?>" placeholder="0,00" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Desconto (%)</label>
                        <input type="text" name="desconto_percentual" id="desconto-percentual" value="<?= $orcamento['desconto_percentual'] !== null ? number_format((float) $orcamento['desconto_percentual'], 2, ',', '') : '' ?>" placeholder="0" class="w-full px-4 py-2 border border-slate-300 rounded-lg">
                    </div>
                </div>
                <div class="bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 flex items-center justify-between">
                    <span class="text-sm text-slate-600">Valor total ao cliente</span>
                    <span class="text-lg font-bold text-emerald-700" id="total-final-preview"><?= moeda(valor_com_desconto((float) $valorPreenchido, (float) ($orcamento['desconto_valor'] ?? 0), (float) ($orcamento['desconto_percentual'] ?? 0))) ?></span>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-2">Formas de pagamento aceitas</label>
                    <?php $formasAtuais = explode(',', (string) ($orcamento['formas_pagamento'] ?? '')); ?>
                    <div class="grid grid-cols-3 gap-2">
                        <?php
                        $cfg = config_site();
                        $aceitas = [];
                        if (($cfg['pagamento_aceita_pix'] ?? '1') === '1')      $aceitas['pix']      = 'PIX';
                        if (($cfg['pagamento_aceita_cartao'] ?? '1') === '1')   $aceitas['cartao']   = 'Cartão';
                        if (($cfg['pagamento_aceita_dinheiro'] ?? '1') === '1') $aceitas['dinheiro'] = 'Dinheiro';
                        // Se nenhum vinculado ao orçamento, usa os configurados como padrão
                        $marcadas = array_filter($formasAtuais) ?: array_keys($aceitas);
                        foreach ($aceitas as $key => $rotulo): $checked = in_array($key, $marcadas); ?>
                            <label class="flex items-center gap-2 p-2.5 border border-slate-200 rounded-lg cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-brand-soft transition text-sm">
                                <input type="checkbox" name="formas_pagamento[]" value="<?= $key ?>" <?= $checked ? 'checked' : '' ?> class="h-4 w-4 rounded border-slate-300 text-brand">
                                <?= esc($rotulo) ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Cartão — máximo de parcelas</label>
                    <input type="number" name="parcelas_max" min="1" max="24" value="<?= esc($orcamento['parcelas_max'] ?? $cfg['pagamento_max_parcelas'] ?? '6') ?>" class="w-32 px-4 py-2 border border-slate-300 rounded-lg">
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Mensagem para o cliente</label>
                    <textarea name="resposta_admin" rows="4" class="w-full px-4 py-2 border border-slate-300 rounded-lg" placeholder="Detalhes técnicos, condições, prazo, etc."><?= esc($orcamento['resposta_admin']) ?></textarea>
                </div>
                <?php if (is_admin()): ?>
                <button class="btn-brand text-white px-5 py-2.5 rounded-xl font-semibold">Enviar resposta ao cliente</button>
                <?php endif; ?>
            </form>
        </div>

        <?php if (in_array($orcamento['status'], ['aprovado', 'concluido'], true)): ?>
            <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5">
                <h2 class="font-semibold text-emerald-900 mb-3 flex items-center gap-2">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Entrega prevista
                </h2>
                <p class="text-sm text-emerald-800 mb-3">Cliente aprovou. Defina a data de entrega/instalação.</p>
                <form method="post" action="<?= base_url('admin/orcamentos/entrega/' . $orcamento['id']) ?>" class="flex gap-2">
                    <?= csrf_field() ?>
                    <input type="date" name="entrega_prevista" value="<?= esc($orcamento['entrega_prevista']) ?>" class="flex-1 px-4 py-2 border border-emerald-300 bg-white rounded-lg">
                    <?php if (is_admin()): ?>
                    <button class="bg-emerald-600 hover:bg-emerald-700 text-white px-5 py-2 rounded-lg font-semibold">Salvar</button>
                    <?php endif; ?>
                </form>
            </div>
        <?php endif; ?>

        <script>
        function recalcularTotal() {
            const v = parseFloat((document.getElementById('valor-final')?.value || '0').replace(',', '.')) || 0;
            const dv = parseFloat((document.getElementById('desconto-valor')?.value || '0').replace(',', '.')) || 0;
            const dp = parseFloat((document.getElementById('desconto-percentual')?.value || '0').replace(',', '.')) || 0;
            const total = Math.max(0, v - dv - (v * dp / 100));
            document.getElementById('total-final-preview').textContent =
                total.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
        }
        ['valor-final', 'desconto-valor', 'desconto-percentual'].forEach(id => {
            document.getElementById(id)?.addEventListener('input', recalcularTotal);
        });
        </script>
    </div>

    <aside class="space-y-4">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="font-semibold mb-3 text-slate-900">Cliente</h2>
            <dl class="text-sm space-y-2.5">
                <div><dt class="text-xs text-slate-500">Tipo</dt><dd class="font-medium"><?= ($orcamento['tipo_pessoa'] ?? 'fisica') === 'juridica' ? 'Pessoa Jurídica' : 'Pessoa Física' ?></dd></div>
                <?php if (($orcamento['tipo_pessoa'] ?? '') === 'juridica' && !empty($orcamento['razao_social'])): ?>
                    <div><dt class="text-xs text-slate-500">Razão Social</dt><dd><?= esc($orcamento['razao_social']) ?></dd></div>
                <?php endif; ?>
                <?php if (!empty($orcamento['nome_fantasia'])): ?>
                    <div><dt class="text-xs text-slate-500">Nome Fantasia</dt><dd><?= esc($orcamento['nome_fantasia']) ?></dd></div>
                <?php endif; ?>
                <div><dt class="text-xs text-slate-500"><?= ($orcamento['tipo_pessoa'] ?? '') === 'juridica' ? 'Contato' : 'Nome' ?></dt><dd class="font-medium"><?= esc($orcamento['nome']) ?></dd></div>
                <?php if (!empty($orcamento['documento'])): ?>
                    <div><dt class="text-xs text-slate-500"><?= ($orcamento['tipo_pessoa'] ?? '') === 'juridica' ? 'CNPJ' : 'CPF' ?></dt><dd><?= documento_revelavel($orcamento['documento']) ?></dd></div>
                <?php endif; ?>
                <div><dt class="text-xs text-slate-500">E-mail</dt><dd><a href="mailto:<?= esc($orcamento['email']) ?>" class="text-brand hover:underline"><?= esc($orcamento['email']) ?></a></dd></div>
                <div><dt class="text-xs text-slate-500">Telefone</dt>
                    <dd><a href="https://wa.me/<?= esc(preg_replace('/\D/', '', $orcamento['telefone'])) ?>" target="_blank" class="inline-flex items-center gap-1.5 text-green-600 hover:underline">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M.057 24l1.687-6.163a11.867 11.867 0 01-1.587-5.946C.16 5.335 5.495 0 12.05 0a11.82 11.82 0 018.413 3.488 11.824 11.824 0 013.48 8.414c-.003 6.557-5.338 11.892-11.893 11.892a11.9 11.9 0 01-5.688-1.448L.057 24zm6.597-3.807c1.676.995 3.276 1.591 5.392 1.592 5.448 0 9.886-4.434 9.889-9.881.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.881-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.742-.982zm11.387-5.464c-.074-.124-.272-.198-.57-.347-.297-.149-1.758-.868-2.031-.967-.272-.099-.47-.149-.669.149-.198.297-.768.967-.941 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.462-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.521.151-.172.2-.296.3-.495.099-.198.05-.372-.025-.521-.075-.148-.669-1.611-.916-2.206-.242-.579-.487-.501-.669-.51l-.57-.01c-.198 0-.52.074-.792.372s-1.04 1.016-1.04 2.479 1.065 2.876 1.213 3.074c.149.198 2.095 3.2 5.076 4.487.709.306 1.263.489 1.694.626.712.226 1.36.194 1.872.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413z"/></svg>
                        <?= esc($orcamento['telefone']) ?>
                    </a></dd>
                </div>
            </dl>
            <?php if (!empty($orcamento['cep']) || !empty($orcamento['endereco']) || !empty($orcamento['cidade'])): ?>
                <div class="border-t border-slate-100 mt-3 pt-3">
                    <div class="text-xs text-slate-500 mb-1">Endereço</div>
                    <div class="text-sm space-y-0.5">
                        <?php if (!empty($orcamento['endereco'])): ?>
                            <div><?= esc($orcamento['endereco']) ?><?php if (!empty($orcamento['numero'])): ?>, <?= esc($orcamento['numero']) ?><?php endif; ?></div>
                        <?php endif; ?>
                        <?php if (!empty($orcamento['complemento'])): ?>
                            <div class="text-slate-600"><?= esc($orcamento['complemento']) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($orcamento['bairro'])): ?>
                            <div class="text-slate-600"><?= esc($orcamento['bairro']) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($orcamento['cidade']) || !empty($orcamento['estado'])): ?>
                            <div class="text-slate-600"><?= esc(trim($orcamento['cidade'] . ' - ' . $orcamento['estado'], ' -')) ?><?php if (!empty($orcamento['cep'])): ?> · <?= esc($orcamento['cep']) ?><?php endif; ?></div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5">
            <h2 class="font-semibold mb-3">Mudar status</h2>
            <form method="post" action="<?= base_url('admin/orcamentos/status/' . $orcamento['id']) ?>" class="flex gap-2">
                <?= csrf_field() ?>
                <select name="status" class="flex-1 px-3 py-2 border border-slate-300 rounded-lg text-sm">
                    <?php foreach (['pendente', 'respondido', 'aprovado', 'recusado', 'concluido', 'cancelado'] as $s): ?>
                        <option value="<?= $s ?>" <?= $orcamento['status'] === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (is_admin()): ?>
                <button class="bg-slate-900 text-white px-4 py-2 rounded-lg text-sm">Aplicar</button>
                <?php endif; ?>
            </form>
        </div>
    </aside>
</div>

<?= $this->endSection() ?>
