<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<a href="<?= base_url('admin/pedidos') ?>" class="text-sm text-slate-500 hover:text-brand inline-flex items-center gap-1 mb-4">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Todos os pedidos
</a>

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
    <div>
        <div class="text-xs text-slate-500 font-semibold uppercase tracking-wider">Pedido</div>
        <h1 class="text-2xl font-bold text-slate-900"><?= esc($pedido['codigo']) ?></h1>
        <div class="text-sm text-slate-500">Gerado em <?= esc(date('d/m/Y \à\s H:i', strtotime($pedido['created_at']))) ?></div>
    </div>
    <div class="flex items-center gap-2 flex-wrap">
        <a href="<?= base_url('admin/pedidos/imprimir/' . $pedido['id']) ?>" target="_blank" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 px-4 py-2 rounded-lg text-sm font-medium inline-flex items-center gap-1.5">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Imprimir pedido
        </a>
        <a href="<?= base_url('admin/pedidos/croqui/' . $pedido['id']) ?>" target="_blank" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 px-4 py-2 rounded-lg text-sm font-medium inline-flex items-center gap-1.5">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
            Folha de croqui
        </a>
        <?= status_pedido_badge($pedido['status']) ?>
    </div>
</div>

<div class="grid lg:grid-cols-[1fr_360px] gap-6">
    <div class="space-y-6">

        <form method="post" action="<?= base_url('admin/pedidos/atualizar/' . $pedido['id']) ?>" class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
            <?= csrf_field() ?>

            <div>
                <h2 class="font-semibold text-slate-900">Endereço de instalação</h2>
                <p class="text-xs text-slate-500 mt-0.5">Onde o vidro/box vai ser instalado.</p>
            </div>

            <div class="grid md:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">CEP</label>
                    <input type="text" name="instalacao_cep" id="instalacao-cep" value="<?= esc($pedido['instalacao_cep']) ?>" class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg" placeholder="00000-000" maxlength="9">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-600 mb-1">Cidade / UF</label>
                    <div class="grid grid-cols-3 gap-2">
                        <input type="text" name="instalacao_cidade" id="instalacao-cidade" value="<?= esc($pedido['instalacao_cidade']) ?>" class="col-span-2 px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg">
                        <input type="text" name="instalacao_estado" id="instalacao-estado" value="<?= esc($pedido['instalacao_estado']) ?>" maxlength="2" class="px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg uppercase">
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Endereço (rua/avenida)</label>
                    <input type="text" name="instalacao_endereco" id="instalacao-endereco" value="<?= esc($pedido['instalacao_endereco']) ?>" class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg">
                </div>
                <div class="grid grid-cols-3 gap-2 md:col-span-2">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Número</label>
                        <input type="text" name="instalacao_numero" value="<?= esc($pedido['instalacao_numero']) ?>" class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-slate-600 mb-1">Complemento</label>
                        <input type="text" name="instalacao_complemento" value="<?= esc($pedido['instalacao_complemento']) ?>" class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg">
                    </div>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-slate-600 mb-1">Bairro</label>
                    <input type="text" name="instalacao_bairro" id="instalacao-bairro" value="<?= esc($pedido['instalacao_bairro']) ?>" class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg">
                </div>
            </div>

            <div class="border-t border-slate-100 pt-5">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Instalação prevista</label>
                <div class="flex items-center gap-3 flex-wrap">
                    <input type="date" name="instalacao_prevista" value="<?= esc($pedido['instalacao_prevista']) ?>" class="px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg">
                    <?php if (!empty($pedido['instalacao_confirmada_em'])): ?>
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Cliente confirmou em <?= esc(date('d/m/Y', strtotime($pedido['instalacao_confirmada_em']))) ?>
                        </span>
                    <?php elseif (!empty($pedido['instalacao_prevista'])): ?>
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-amber-700 bg-amber-50 px-2.5 py-1 rounded-full">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            Aguardando confirmação do cliente
                        </span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-5">
                <h2 class="font-semibold text-slate-900 mb-3">Pagamento</h2>
                <div class="grid md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Valor total (R$)</label>
                        <input type="text" name="valor_total" id="valor-total" value="<?= number_format((float) $pedido['valor_total'], 2, ',', '') ?>"
                               class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">% de entrada</label>
                        <div class="relative">
                            <input type="number" min="0" max="100" step="1" name="percentual_entrada" id="percentual-entrada" value="<?= esc($pedido['percentual_entrada']) ?>"
                                   class="w-full px-3 py-2 pr-8 border border-slate-200 bg-slate-50 rounded-lg">
                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400">%</span>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3 mt-3">
                    <div class="bg-slate-50 rounded-lg p-3 text-center">
                        <div class="text-xs text-slate-500">Entrada</div>
                        <div class="text-lg font-bold text-slate-900" id="preview-entrada"><?= moeda($pedido['valor_entrada']) ?></div>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-3 text-center">
                        <div class="text-xs text-slate-500">Saldo na instalação</div>
                        <div class="text-lg font-bold text-slate-900" id="preview-saldo"><?= moeda($pedido['valor_saldo']) ?></div>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-100 pt-5">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Observações</label>
                <textarea name="observacoes" rows="3" class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg"><?= esc($pedido['observacoes']) ?></textarea>
            </div>

            <?php if (is_admin()): ?>
            <div class="border-t border-slate-100 pt-5">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Responsável pela instalação</label>
                <select name="usuario_id" class="w-full px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg">
                    <option value="">— Não atribuído —</option>
                    <?php foreach ($responsaveis ?? [] as $r): ?>
                        <option value="<?= $r['id'] ?>" <?= (int) ($pedido['usuario_id'] ?? 0) === (int) $r['id'] ? 'selected' : '' ?>>
                            <?= esc($r['nome']) ?><?= ($r['tipo'] ?? '') === 'admin' ? ' (admin)' : '' ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php endif; ?>

            <div class="flex gap-2 pt-2">
                <?php if (is_admin()): ?>
                <button class="btn-brand text-white px-6 py-2.5 rounded-xl font-semibold">Salvar pedido</button>
                <?php endif; ?>
            </div>
        </form>

        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100">
                <h2 class="font-semibold text-slate-900">Itens do pedido</h2>
            </div>
            <div class="divide-y divide-slate-100">
                <?php foreach ($pedido['itens'] as $item): ?>
                    <div class="p-4">
                        <div class="flex justify-between gap-3">
                            <div class="flex-1 min-w-0">
                                <div class="font-medium text-slate-900"><?= esc($item['produto_nome']) ?></div>
                                <div class="text-sm text-slate-600 mt-1">Qtd: <?= esc($item['quantidade']) ?></div>
                                <?php if (!empty($item['opcoes'])): ?>
                                    <div class="text-xs text-slate-500 mt-1">
                                        <?php foreach ($item['opcoes'] as $k => $v): ?>
                                            <span class="inline-block mr-2"><?= esc($k) ?>: <strong><?= esc($v) ?></strong></span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <?php if (!empty($item['observacoes'])): ?>
                                    <div class="text-xs text-amber-800 mt-2 bg-amber-50 border-l-2 border-amber-300 pl-2 py-1 italic">
                                        <?= esc($item['observacoes']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="text-right font-semibold text-brand"><?= moeda($item['preco_total']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <aside class="space-y-4">
        <?php
        $endInst = [
            'cep' => $pedido['instalacao_cep'] ?? null, 'endereco' => $pedido['instalacao_endereco'] ?? null,
            'numero' => $pedido['instalacao_numero'] ?? null, 'complemento' => $pedido['instalacao_complemento'] ?? null,
            'bairro' => $pedido['instalacao_bairro'] ?? null, 'cidade' => $pedido['instalacao_cidade'] ?? null,
            'estado' => $pedido['instalacao_estado'] ?? null,
        ];
        $msgWhats = "Olá " . ($pedido['nome'] ?? '') . "! Sobre o pedido " . $pedido['codigo'] . ".";
        ?>
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="font-semibold text-slate-900 mb-3">Cliente</h2>
            <dl class="text-sm space-y-2">
                <div><dt class="text-xs text-slate-500">Nome</dt><dd class="font-medium"><?= esc($pedido['nome']) ?></dd></div>
                <?php if (!empty($pedido['documento'])): ?>
                    <div><dt class="text-xs text-slate-500"><?= ($pedido['tipo_pessoa'] ?? '') === 'juridica' ? 'CNPJ' : 'CPF' ?></dt><dd><?= documento_revelavel($pedido['documento']) ?></dd></div>
                <?php endif; ?>
                <?php if (!empty($pedido['email'])): ?>
                    <div><dt class="text-xs text-slate-500">E-mail</dt><dd><a href="mailto:<?= esc($pedido['email']) ?>" class="text-slate-700 hover:text-brand"><?= esc($pedido['email']) ?></a></dd></div>
                <?php endif; ?>
                <div>
                    <dt class="text-xs text-slate-500 mb-1">Contato</dt>
                    <dd class="space-y-1.5">
                        <div><?= link_telefone($pedido['telefone']) ?></div>
                        <div><?= link_whatsapp($pedido['telefone'], $msgWhats) ?></div>
                        <div>
                            <button type="button" onclick="abrirModalWhats()" class="inline-flex items-center gap-1.5 text-xs text-slate-700 hover:text-emerald-700">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                                Enviar pelo sistema
                            </button>
                        </div>
                    </dd>
                </div>
            </dl>
            <?php if (!empty($pedido['instalacao_endereco'])): ?>
                <div class="border-t border-slate-100 mt-3 pt-3">
                    <div class="text-xs text-slate-500 mb-1">Endereço de instalação</div>
                    <div class="text-sm whitespace-pre-line text-slate-700 leading-relaxed"><?= esc(endereco_formatado($endInst)) ?></div>
                    <div class="mt-2"><?= link_mapa($endInst) ?></div>
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-3">
                <h2 class="font-semibold text-slate-900">Parcelas</h2>
                <?php
                $totalPago = array_sum(array_map(fn($p) => !empty($p['pago_em']) ? (float) $p['valor'] : 0, $pedido['parcelas'] ?? []));
                $totalPedido = (float) $pedido['valor_total'];
                ?>
                <a href="<?= base_url('admin/contas?tipo=receber') ?>" class="text-xs text-brand hover:underline">Ver no financeiro →</a>
            </div>

            <?php if (empty($pedido['parcelas'])): ?>
                <p class="text-sm text-slate-500">Nenhuma parcela criada.</p>
            <?php else: ?>
                <div class="space-y-2">
                    <?php foreach ($pedido['parcelas'] as $p):
                        $pago = !empty($p['pago_em']);
                        $vencida = !$pago && !empty($p['vencimento']) && $p['vencimento'] < date('Y-m-d');
                    ?>
                        <div class="border <?= $pago ? 'border-emerald-200 bg-emerald-50' : ($vencida ? 'border-red-200 bg-red-50' : 'border-slate-200 bg-slate-50') ?> rounded-lg p-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0 flex-1">
                                    <div class="text-xs text-slate-500 truncate"><?= esc($p['descricao']) ?></div>
                                    <div class="font-bold mt-0.5"><?= moeda($p['valor']) ?></div>
                                    <?php if (!empty($p['vencimento'])): ?>
                                        <div class="text-xs <?= $vencida ? 'text-red-700 font-semibold' : 'text-slate-600' ?> mt-0.5">
                                            Vence em <?= esc(data_br($p['vencimento'])) ?>
                                            <?php if ($vencida): ?> · <strong>Vencida</strong><?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                    <?php if ($pago): ?>
                                        <div class="text-xs text-emerald-700 mt-0.5">Pago em <?= esc(date('d/m/Y', strtotime($p['pago_em']))) ?></div>
                                    <?php endif; ?>
                                </div>
                                <?php if (is_admin()): ?>
                                <form method="post" action="<?= base_url('admin/contas/pagar/' . $p['id']) ?>" class="flex-shrink-0">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="acao" value="<?= $pago ? 'desmarcar' : 'marcar' ?>">
                                    <button class="text-xs px-3 py-1.5 rounded-lg <?= $pago ? 'bg-white border border-slate-300 text-slate-700' : 'bg-emerald-600 text-white' ?> font-medium whitespace-nowrap">
                                        <?= $pago ? 'Desfazer' : 'Marcar paga' ?>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="mt-3 pt-3 border-t border-slate-100 flex items-center justify-between text-sm">
                    <span class="text-slate-600">Recebido</span>
                    <span class="font-semibold text-emerald-700"><?= moeda($totalPago) ?> de <?= moeda($totalPedido) ?></span>
                </div>
            <?php endif; ?>
        </div>

        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5">
            <h2 class="font-semibold text-slate-900 mb-3">Status do pedido</h2>
            <form method="post" action="<?= base_url('admin/pedidos/status/' . $pedido['id']) ?>" class="space-y-2">
                <?= csrf_field() ?>
                <?php foreach (['em_producao' => 'Em produção', 'aguardando_instalacao' => 'Aguardando instalação', 'finalizado' => 'Finalizado', 'cancelado' => 'Cancelado'] as $s => $rotulo): ?>
                    <label class="flex items-center gap-2.5 p-2.5 border-2 border-slate-200 rounded-lg cursor-pointer has-[:checked]:border-brand has-[:checked]:bg-brand-soft transition text-sm">
                        <input type="radio" name="status" value="<?= $s ?>" <?= $pedido['status'] === $s ? 'checked' : '' ?> class="h-4 w-4 text-brand">
                        <span class="font-medium"><?= esc($rotulo) ?></span>
                    </label>
                <?php endforeach; ?>
                <button class="w-full bg-slate-900 text-white px-4 py-2 rounded-lg text-sm font-semibold">Atualizar status</button>
            </form>
        </div>

        <?php if ($pedido['orcamento_id']): ?>
            <a href="<?= base_url('admin/orcamentos/' . $pedido['orcamento_id']) ?>" class="block text-center text-sm text-slate-500 hover:text-brand">Ver orçamento original →</a>
        <?php endif; ?>
    </aside>
</div>

<script>
function recalc() {
    const total = parseFloat((document.getElementById('valor-total')?.value || '0').replace(',', '.')) || 0;
    const pct = parseFloat(document.getElementById('percentual-entrada')?.value) || 50;
    const entrada = total * pct / 100;
    const saldo = total - entrada;
    const fmt = v => v.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    document.getElementById('preview-entrada').textContent = fmt(entrada);
    document.getElementById('preview-saldo').textContent = fmt(saldo);
}
['valor-total', 'percentual-entrada'].forEach(id => document.getElementById(id)?.addEventListener('input', recalc));

// CEP lookup para endereço de instalação
document.getElementById('instalacao-cep')?.addEventListener('input', async (e) => {
    let v = e.target.value.replace(/\D/g, '').slice(0, 8);
    if (v.length > 5) v = v.slice(0, 5) + '-' + v.slice(5);
    e.target.value = v;
    if (v.replace('-', '').length !== 8) return;
    try {
        const r = await fetch(`https://viacep.com.br/ws/${v.replace('-', '')}/json/`);
        const d = await r.json();
        if (d.erro) return;
        const set = (id, val) => { const el = document.getElementById(id); if (el) el.value = val || ''; };
        set('instalacao-endereco', d.logradouro);
        set('instalacao-bairro', d.bairro);
        set('instalacao-cidade', d.localidade);
        set('instalacao-estado', d.uf);
    } catch (e) {}
});
</script>

<?= view('admin/whatsapp/_modal_envio', [
    'tel'             => $pedido['telefone'],
    'nome'            => $pedido['nome'],
    'mensagemPadrao'  => $msgWhats,
    'tipo'            => 'pedido',
    'id'              => $pedido['id'],
    'voltar'          => '/admin/pedidos/' . $pedido['id'],
]) ?>

<?= $this->endSection() ?>
