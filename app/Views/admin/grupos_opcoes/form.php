<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<?php $editando = !empty($grupo); ?>

<a href="<?= base_url('admin/grupos-opcoes') ?>" class="text-sm text-slate-500 hover:text-brand inline-flex items-center gap-1 mb-4">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Voltar
</a>

<form method="post" action="<?= $editando ? base_url('admin/grupos-opcoes/atualizar/' . $grupo['id']) : base_url('admin/grupos-opcoes/salvar') ?>" class="space-y-6">
    <?= csrf_field() ?>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold text-slate-900 mb-4">Identificação</h2>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nome <span class="text-red-500">*</span></label>
                <input type="text" name="nome" required value="<?= esc(old('nome', $grupo['nome'] ?? '')) ?>" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand">
                <p class="text-xs text-slate-500 mt-1">Nome exibido para o cliente. Ex: "Cor do Vidro"</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Chave (interna)</label>
                <input type="text" name="chave" value="<?= esc(old('chave', $grupo['chave'] ?? '')) ?>" placeholder="Deixe vazio para gerar a partir do nome" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand font-mono text-sm">
                <p class="text-xs text-slate-500 mt-1">Identificador único usado pelo sistema. Apenas letras, números e <code>_</code>.</p>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Descrição</label>
                <input type="text" name="descricao" value="<?= esc(old('descricao', $grupo['descricao'] ?? '')) ?>" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand">
                <p class="text-xs text-slate-500 mt-1">Uso interno. Para você lembrar do que se trata.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Ordem</label>
                <input type="number" name="ordem" value="<?= esc(old('ordem', $grupo['ordem'] ?? 0)) ?>" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand">
            </div>
            <div>
                <label class="flex items-center gap-2.5 text-sm cursor-pointer p-3 bg-slate-50 rounded-xl mt-7">
                    <input type="checkbox" name="situacao" value="1" <?= ($grupo['situacao'] ?? 1) ? 'checked' : '' ?> class="h-4 w-4 rounded border-slate-300 text-brand">
                    <span class="font-medium">Ativo</span>
                </label>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center justify-between gap-3 mb-4">
            <div>
                <h2 class="font-semibold text-slate-900">Valores possíveis</h2>
                <p class="text-sm text-slate-500">Cada valor pode ter um acréscimo no preço (em reais).</p>
            </div>
            <button type="button" onclick="adicionarValor()" class="inline-flex items-center gap-2 text-sm bg-slate-900 text-white px-4 py-2 rounded-xl">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Adicionar valor
            </button>
        </div>

        <div id="valores" class="space-y-2">
            <?php foreach (($grupo['valores'] ?? []) as $i => $v): ?>
                <div class="grid grid-cols-12 gap-2 items-center valor-linha">
                    <input type="hidden" name="valores[<?= $i ?>][id]" value="<?= esc($v['id']) ?>">
                    <input type="text" name="valores[<?= $i ?>][valor]" value="<?= esc($v['valor']) ?>" placeholder="Valor (ex: Incolor)" class="col-span-7 px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg text-sm">
                    <div class="col-span-3 flex items-center gap-1">
                        <span class="text-slate-500 text-sm">+R$</span>
                        <input type="text" name="valores[<?= $i ?>][preco_adicional]" value="<?= number_format((float) $v['preco_adicional'], 2, ',', '') ?>" placeholder="0,00" class="flex-1 px-2 py-2 border border-slate-200 bg-slate-50 rounded-lg text-sm">
                    </div>
                    <button type="button" onclick="this.closest('.valor-linha').remove()" class="col-span-2 text-red-600 hover:text-red-700 text-xs text-left">remover</button>
                </div>
            <?php endforeach; ?>
        </div>

        <template id="tpl-valor">
            <div class="grid grid-cols-12 gap-2 items-center valor-linha">
                <input type="text" name="valores[__INDEX__][valor]" placeholder="Valor (ex: Incolor)" class="col-span-7 px-3 py-2 border border-slate-200 bg-slate-50 rounded-lg text-sm">
                <div class="col-span-3 flex items-center gap-1">
                    <span class="text-slate-500 text-sm">+R$</span>
                    <input type="text" name="valores[__INDEX__][preco_adicional]" placeholder="0,00" class="flex-1 px-2 py-2 border border-slate-200 bg-slate-50 rounded-lg text-sm">
                </div>
                <button type="button" onclick="this.closest('.valor-linha').remove()" class="col-span-2 text-red-600 hover:text-red-700 text-xs text-left">remover</button>
            </div>
        </template>
    </div>

    <div class="flex gap-2">
        <button class="btn-brand text-white px-6 py-3 rounded-xl font-semibold shadow-sm">Salvar grupo</button>
        <a href="<?= base_url('admin/grupos-opcoes') ?>" class="px-6 py-3 rounded-xl border border-slate-200 hover:bg-slate-50 font-medium bg-white">Cancelar</a>
    </div>
</form>

<script>
let proxIdx = <?= count($grupo['valores'] ?? []) ?>;
function adicionarValor() {
    const tpl = document.getElementById('tpl-valor').innerHTML.replaceAll('__INDEX__', proxIdx++);
    document.getElementById('valores').insertAdjacentHTML('beforeend', tpl);
}
</script>

<?= $this->endSection() ?>
