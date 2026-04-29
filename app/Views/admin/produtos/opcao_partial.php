<div class="opcao-bloco border border-slate-200 rounded-lg p-4 bg-slate-50">
    <input type="hidden" name="opcoes[<?= $i ?>][id]" value="<?= esc($op['id'] ?? '') ?>">
    <div class="grid md:grid-cols-12 gap-3 items-end">
        <div class="md:col-span-5">
            <label class="block text-xs font-medium text-slate-600 mb-1">Nome da opção</label>
            <input type="text" name="opcoes[<?= $i ?>][nome]" value="<?= esc($op['nome'] ?? '') ?>" placeholder="Ex: Cor, Espessura" class="w-full px-3 py-1.5 border border-slate-300 rounded text-sm">
        </div>
        <div class="md:col-span-3">
            <label class="block text-xs font-medium text-slate-600 mb-1">Tipo</label>
            <select name="opcoes[<?= $i ?>][tipo]" onchange="alternarValores(this)" class="w-full px-3 py-1.5 border border-slate-300 rounded text-sm">
                <option value="select" <?= ($op['tipo'] ?? '') === 'select' ? 'selected' : '' ?>>Seleção (lista)</option>
                <option value="numero" <?= ($op['tipo'] ?? '') === 'numero' ? 'selected' : '' ?>>Número livre</option>
                <option value="texto"  <?= ($op['tipo'] ?? '') === 'texto'  ? 'selected' : '' ?>>Texto livre</option>
                <?php if (($op['tipo'] ?? '') === 'dimensao'): ?>
                    <option value="dimensao" selected>Dimensão (legacy)</option>
                <?php endif; ?>
            </select>
        </div>
        <div class="md:col-span-2">
            <label class="flex items-center gap-2 text-sm pt-5">
                <input type="checkbox" name="opcoes[<?= $i ?>][obrigatorio]" value="1" <?= !isset($op['obrigatorio']) || $op['obrigatorio'] ? 'checked' : '' ?>>
                Obrigatório
            </label>
        </div>
        <div class="md:col-span-2 text-right">
            <button type="button" onclick="this.closest('.opcao-bloco').remove()" class="text-red-600 text-xs">remover opção</button>
        </div>
    </div>

    <div class="valores-wrap mt-4">
        <div class="text-xs font-medium text-slate-600 mb-2">Valores possíveis (apenas para tipo "Seleção")</div>
        <div class="valores space-y-2">
            <?php foreach (($op['valores'] ?? []) as $j => $v): ?>
                <div class="grid grid-cols-12 gap-2 items-center valor-linha">
                    <input type="text" name="opcoes[<?= $i ?>][valores][<?= $j ?>][valor]" value="<?= esc($v['valor']) ?>" placeholder="Valor (ex: Incolor)" class="col-span-7 px-3 py-1.5 border border-slate-300 rounded text-sm">
                    <input type="text" name="opcoes[<?= $i ?>][valores][<?= $j ?>][preco_adicional]" value="<?= number_format((float) $v['preco_adicional'], 2, ',', '') ?>" placeholder="+ R$" class="col-span-3 px-3 py-1.5 border border-slate-300 rounded text-sm">
                    <button type="button" onclick="this.closest('.valor-linha').remove()" class="col-span-2 text-red-600 text-xs">remover</button>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" onclick="adicionarValor(this, '<?= $i ?>')" class="mt-2 text-xs text-sky-600">+ valor</button>
    </div>
</div>
