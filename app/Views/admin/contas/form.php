<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<?php $editando = !empty($conta); ?>

<a href="<?= base_url('admin/contas') ?>" class="text-sm text-slate-500 hover:text-brand inline-flex items-center gap-1 mb-4">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Voltar
</a>

<form method="post" action="<?= $editando ? base_url('admin/contas/atualizar/' . $conta['id']) : base_url('admin/contas/salvar') ?>"
      class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 max-w-2xl space-y-5">
    <?= csrf_field() ?>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-2">Tipo *</label>
        <div class="grid grid-cols-2 gap-3">
            <label class="cursor-pointer">
                <input type="radio" name="tipo" value="receber" <?= ($conta['tipo'] ?? 'receber') === 'receber' ? 'checked' : '' ?> class="peer sr-only">
                <div class="border-2 border-slate-200 rounded-xl p-3 peer-checked:border-emerald-500 peer-checked:bg-emerald-50 transition flex items-center gap-3">
                    <div class="h-9 w-9 rounded-lg bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold">↓</div>
                    <div>
                        <div class="font-semibold text-slate-900 text-sm">A receber</div>
                        <div class="text-xs text-slate-500">Entrada de dinheiro</div>
                    </div>
                </div>
            </label>
            <label class="cursor-pointer">
                <input type="radio" name="tipo" value="pagar" <?= ($conta['tipo'] ?? '') === 'pagar' ? 'checked' : '' ?> class="peer sr-only">
                <div class="border-2 border-slate-200 rounded-xl p-3 peer-checked:border-rose-500 peer-checked:bg-rose-50 transition flex items-center gap-3">
                    <div class="h-9 w-9 rounded-lg bg-rose-100 text-rose-700 flex items-center justify-center font-bold">↑</div>
                    <div>
                        <div class="font-semibold text-slate-900 text-sm">A pagar</div>
                        <div class="text-xs text-slate-500">Saída de dinheiro</div>
                    </div>
                </div>
            </label>
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Descrição *</label>
        <input type="text" name="descricao" required value="<?= esc($conta['descricao'] ?? old('descricao')) ?>"
               placeholder="Ex: Aluguel, Compra de vidros, Pagamento freelancer..."
               class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand">
    </div>

    <div class="grid md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Valor *</label>
            <div class="flex items-center gap-2">
                <span class="text-slate-500 font-medium">R$</span>
                <input type="text" name="valor" required value="<?= !empty($conta) ? number_format((float) $conta['valor'], 2, ',', '') : esc(old('valor')) ?>"
                       placeholder="0,00"
                       class="flex-1 px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Vencimento</label>
            <input type="date" name="vencimento" value="<?= esc($conta['vencimento'] ?? '') ?>"
                   class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand">
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Categoria</label>
            <input type="text" name="categoria" list="cats" value="<?= esc($conta['categoria'] ?? 'avulsa') ?>"
                   class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand">
            <datalist id="cats">
                <option value="avulsa">
                <option value="fornecedor">
                <option value="aluguel">
                <option value="salario">
                <option value="imposto">
                <option value="comissao">
                <option value="material">
                <option value="frete">
                <option value="manutencao">
                <option value="outros">
            </datalist>
            <p class="text-xs text-slate-500 mt-1">Use as sugestões ou digite a sua.</p>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Forma de pagamento</label>
            <input type="text" name="forma_pagamento" value="<?= esc($conta['forma_pagamento'] ?? '') ?>"
                   placeholder="PIX, Cartão, Boleto..."
                   class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand">
        </div>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1.5">Observações</label>
        <textarea name="observacoes" rows="2" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand"><?= esc($conta['observacoes'] ?? '') ?></textarea>
    </div>

    <?php if (! $editando): ?>
        <label class="flex items-center gap-2.5 p-3 bg-emerald-50 border border-emerald-200 rounded-xl cursor-pointer">
            <input type="checkbox" name="pago_agora" value="1" class="h-4 w-4 rounded border-slate-300 text-emerald-600">
            <span class="text-sm font-medium text-emerald-900">Já está paga</span>
        </label>
    <?php endif; ?>

    <div class="flex gap-2 pt-2">
        <button class="btn-brand text-white px-6 py-2.5 rounded-xl font-semibold">Salvar conta</button>
        <a href="<?= base_url('admin/contas') ?>" class="px-6 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 font-medium">Cancelar</a>
    </div>
</form>

<?= $this->endSection() ?>
