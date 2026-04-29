<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<?php
$editando = !empty($produto) && !empty($produto['id']);
$gruposDisponiveis = $gruposDisponiveis ?? [];
$gruposVinculados = $gruposVinculados ?? [];
$overrides = $overrides ?? [];

$tiposCalculo = [
    'un'   => ['rotulo' => 'Unidade (peça)',           'descricao' => 'Vende por peça. 1 unidade = 1 preço.', 'campos' => 'Sem medidas'],
    'm2'   => ['rotulo' => 'Metro quadrado (reto)',    'descricao' => 'Cobra por área. Largura × Altura × preço base.', 'campos' => 'Largura + Altura'],
    'm2_l' => ['rotulo' => 'Metro quadrado em L',      'descricao' => 'Para box em L. (Lado A + Lado B) × Altura × preço base.', 'campos' => 'Lado A + Lado B + Altura'],
    'm2_u' => ['rotulo' => 'Metro quadrado em U',      'descricao' => 'Para box em U. (A + B + C) × Altura × preço base.', 'campos' => 'Lado A + B + C + Altura'],
    'ml'   => ['rotulo' => 'Metro linear',             'descricao' => 'Cobra por comprimento. Comprimento × preço base.', 'campos' => 'Comprimento'],
];
$unidadeAtual = $produto['unidade'] ?? 'un';
?>

<a href="<?= base_url('admin/produtos') ?>" class="text-sm text-slate-500 hover:text-brand inline-flex items-center gap-1 mb-4">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Voltar
</a>

<form method="post" enctype="multipart/form-data"
      action="<?= $editando ? base_url('admin/produtos/atualizar/' . $produto['id']) : base_url('admin/produtos/salvar') ?>"
      class="space-y-6">
    <?= csrf_field() ?>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold text-slate-900 mb-4">Informações básicas</h2>
        <div class="grid md:grid-cols-2 gap-4">
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Nome do produto <span class="text-red-500">*</span></label>
                <input type="text" name="nome" id="campo-nome-produto" required value="<?= esc(old('nome', $produto['nome'] ?? '')) ?>" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Categoria</label>
                <select name="categoria_id" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand">
                    <option value="">— Sem categoria —</option>
                    <?php foreach ($categorias as $c): ?>
                        <option value="<?= $c['id'] ?>" <?= ($produto['categoria_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= esc($c['nome']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5 flex items-center justify-between">
                    <span>Slug (URL)</span>
                    <button type="button" id="btn-toggle-slug" class="text-xs text-brand font-normal hover:underline">editar manualmente</button>
                </label>
                <input type="text" name="slug" id="campo-slug" readonly value="<?= esc(old('slug', $produto['slug'] ?? '')) ?>" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-100 rounded-xl ring-brand text-slate-600 font-mono text-sm">
                <p class="text-xs text-slate-500 mt-1">Gerado automaticamente a partir do nome. <span id="slug-status-auto">Sincronizando com nome.</span></p>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Descrição</label>
                <textarea name="descricao" rows="3" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand"><?= esc(old('descricao', $produto['descricao'] ?? '')) ?></textarea>
                <p class="text-xs text-slate-500 mt-1">Aparece na página do produto. Inclua o que está incluso, garantia, etc.</p>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Imagem</label>
                <input type="file" name="imagem" accept="image/*" class="w-full text-sm">
                <?php if (!empty($produto['imagem'])): ?>
                    <img src="<?= esc(upload_url($produto['imagem'])) ?>" class="mt-2 h-24 rounded-lg border border-slate-100">
                <?php endif; ?>
            </div>
            <div class="space-y-3">
                <label class="flex items-center gap-2.5 text-sm cursor-pointer p-3 bg-slate-50 rounded-xl hover:bg-slate-100">
                    <input type="checkbox" name="destaque" value="1" <?= !empty($produto['destaque']) ? 'checked' : '' ?> class="h-4 w-4 rounded border-slate-300 text-brand">
                    <div>
                        <div class="font-medium">Mostrar em destaque na home</div>
                        <div class="text-xs text-slate-500">Aparece na seção "Mais procurados"</div>
                    </div>
                </label>
                <label class="flex items-center gap-2.5 text-sm cursor-pointer p-3 bg-slate-50 rounded-xl hover:bg-slate-100">
                    <input type="checkbox" name="situacao" value="1" <?= ($produto['situacao'] ?? 1) ? 'checked' : '' ?> class="h-4 w-4 rounded border-slate-300 text-brand">
                    <div>
                        <div class="font-medium">Ativo</div>
                        <div class="text-xs text-slate-500">Aparece no catálogo público</div>
                    </div>
                </label>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold text-slate-900 mb-1">Forma de cálculo do preço</h2>
        <p class="text-sm text-slate-500 mb-4">Escolha como o preço é calculado. Os campos de medida no orçamento serão automáticos.</p>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-3">
            <?php foreach ($tiposCalculo as $valor => $info): ?>
                <label class="cursor-pointer">
                    <input type="radio" name="unidade" value="<?= $valor ?>" <?= $unidadeAtual === $valor ? 'checked' : '' ?> class="peer sr-only">
                    <div class="border-2 border-slate-200 rounded-xl p-4 peer-checked:border-brand peer-checked:bg-brand-soft transition h-full">
                        <div class="font-semibold text-slate-900 text-sm mb-1"><?= esc($info['rotulo']) ?></div>
                        <p class="text-xs text-slate-600 leading-relaxed"><?= esc($info['descricao']) ?></p>
                        <div class="text-xs text-slate-500 mt-2 pt-2 border-t border-slate-100">
                            <strong>Pede:</strong> <?= esc($info['campos']) ?>
                        </div>
                    </div>
                </label>
            <?php endforeach; ?>
        </div>

        <div class="mt-4">
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Preço base <span class="text-red-500">*</span></label>
            <div class="flex items-center gap-2 max-w-xs">
                <span class="text-slate-500 font-medium">R$</span>
                <input type="text" name="preco_base" required value="<?= esc(old('preco_base', number_format((float)($produto['preco_base'] ?? 0), 2, ',', ''))) ?>" class="flex-1 px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand">
            </div>
            <p class="text-xs text-slate-500 mt-1">Valor base por unidade do tipo de cálculo escolhido. Use vírgula. Ex: 350,00</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center justify-between gap-3 mb-3">
            <div>
                <h2 class="font-semibold text-slate-900">Grupos de opções vinculados</h2>
                <p class="text-sm text-slate-500">Marque os grupos que este produto usa. Você pode personalizar os valores só para este produto se precisar.</p>
            </div>
            <a href="<?= base_url('admin/grupos-opcoes') ?>" target="_blank" class="text-xs text-brand hover:underline inline-flex items-center gap-1">
                Gerenciar grupos centrais
                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
            </a>
        </div>

        <?php if (empty($gruposDisponiveis)): ?>
            <div class="bg-slate-50 border border-slate-200 rounded-xl p-6 text-center text-sm text-slate-500">
                Nenhum grupo cadastrado ainda. <a href="<?= base_url('admin/grupos-opcoes/criar') ?>" class="text-brand font-medium">Criar primeiro grupo →</a>
            </div>
        <?php else: ?>
            <div class="space-y-3">
                <?php foreach ($gruposDisponiveis as $g):
                    $marcado = in_array($g['id'], $gruposVinculados);
                    $temOverride = isset($overrides[$g['id']]);
                    $valoresAtivos = $temOverride ? $overrides[$g['id']] : array_map(fn($v) => ['valor' => $v['valor'], 'preco_adicional' => (float) $v['preco_adicional']], $g['valores']);
                ?>
                    <div class="border border-slate-200 rounded-xl overflow-hidden grupo-card" data-grupo-id="<?= $g['id'] ?>">
                        <label class="flex items-start gap-3 p-4 cursor-pointer has-[:checked]:bg-brand-soft has-[:checked]:border-brand transition">
                            <input type="checkbox" name="grupos[]" value="<?= $g['id'] ?>" <?= $marcado ? 'checked' : '' ?>
                                   class="mt-0.5 h-4 w-4 rounded border-slate-300 text-brand grupo-check">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <span class="font-medium text-slate-900"><?= esc($g['nome']) ?></span>
                                    <?php if ($temOverride): ?>
                                        <span class="text-[10px] font-semibold uppercase tracking-wider text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full">personalizado</span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($g['descricao'])): ?>
                                    <div class="text-xs text-slate-500 mt-0.5"><?= esc($g['descricao']) ?></div>
                                <?php endif; ?>
                                <div class="text-xs text-slate-500 mt-1.5 preview-valores">
                                    <?php foreach (array_slice($valoresAtivos, 0, 5) as $v): ?>
                                        <span class="inline-block bg-slate-100 text-slate-700 px-2 py-0.5 rounded mr-1 mb-1 text-xs"><?= esc($v['valor']) ?></span>
                                    <?php endforeach; ?>
                                    <?php if (count($valoresAtivos) > 5): ?>
                                        <span class="text-xs text-slate-400">+ <?= count($valoresAtivos) - 5 ?> mais</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="flex-shrink-0 flex items-center gap-1">
                                <a href="<?= base_url('admin/grupos-opcoes/editar/' . $g['id']) ?>" target="_blank"
                                   class="p-1.5 text-slate-400 hover:text-slate-700 hover:bg-slate-100 rounded" title="Editar grupo central (afeta todos)" onclick="event.stopPropagation()">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                                </a>
                                <button type="button" class="btn-toggle-personalizar text-xs text-brand hover:underline px-2 py-1 hidden-when-unchecked"
                                        onclick="event.preventDefault(); togglePersonalizar(<?= $g['id'] ?>)">
                                    <?= $temOverride ? 'Editar valores' : 'Personalizar valores' ?>
                                </button>
                            </div>
                        </label>

                        <div class="editor-override border-t border-slate-200 bg-amber-50/40 p-4 <?= $temOverride ? '' : 'hidden' ?>"
                             data-grupo-id="<?= $g['id'] ?>">
                            <input type="hidden" name="override_ativo[<?= $g['id'] ?>]" value="<?= $temOverride ? '1' : '0' ?>" class="override-flag">

                            <div class="flex items-start justify-between gap-3 mb-3">
                                <div>
                                    <div class="text-xs font-semibold text-amber-800 uppercase tracking-wider">Valores personalizados (somente este produto)</div>
                                    <p class="text-xs text-slate-600 mt-0.5">Edite, adicione ou remova valores. O grupo central não é afetado.</p>
                                </div>
                                <button type="button" class="text-xs text-slate-500 hover:text-slate-900"
                                        onclick="voltarAoCentral(<?= $g['id'] ?>)">
                                    ← Voltar a usar grupo central
                                </button>
                            </div>

                            <div class="valores-lista space-y-2">
                                <?php foreach ($valoresAtivos as $i => $v): ?>
                                    <div class="grid grid-cols-12 gap-2 items-center valor-linha">
                                        <input type="text" name="override_valores[<?= $g['id'] ?>][<?= $i ?>][valor]"
                                               value="<?= esc($v['valor']) ?>" placeholder="Valor"
                                               class="col-span-7 px-3 py-2 border border-slate-200 bg-white rounded-lg text-sm">
                                        <div class="col-span-4 flex items-center gap-1">
                                            <span class="text-slate-500 text-sm">+R$</span>
                                            <input type="text" name="override_valores[<?= $g['id'] ?>][<?= $i ?>][preco_adicional]"
                                                   value="<?= number_format((float) $v['preco_adicional'], 2, ',', '') ?>" placeholder="0,00"
                                                   class="flex-1 px-2 py-2 border border-slate-200 bg-white rounded-lg text-sm">
                                        </div>
                                        <button type="button" onclick="this.closest('.valor-linha').remove()"
                                                class="col-span-1 text-red-600 hover:text-red-700 text-xs">remover</button>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <button type="button" class="mt-2 text-xs text-brand hover:underline"
                                    onclick="adicionarValorOverride(<?= $g['id'] ?>)">
                                + Adicionar valor
                            </button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="flex gap-2 sticky bottom-4">
        <button class="btn-brand text-white px-6 py-3 rounded-xl font-semibold shadow-lg">Salvar produto</button>
        <a href="<?= base_url('admin/produtos') ?>" class="px-6 py-3 rounded-xl border border-slate-200 hover:bg-slate-50 font-medium bg-white">Cancelar</a>
    </div>
</form>

<script>
const VALORES_CENTRAIS = <?= json_encode(array_combine(
    array_column($gruposDisponiveis, 'id'),
    array_map(fn($g) => array_map(fn($v) => ['valor' => $v['valor'], 'preco_adicional' => (float) $v['preco_adicional']], $g['valores']), $gruposDisponiveis)
), JSON_UNESCAPED_UNICODE) ?>;

function togglePersonalizar(grupoId) {
    const card = document.querySelector(`.grupo-card[data-grupo-id="${grupoId}"]`);
    const editor = card.querySelector('.editor-override');
    const flag = card.querySelector('.override-flag');
    const btn = card.querySelector('.btn-toggle-personalizar');

    if (editor.classList.contains('hidden')) {
        editor.classList.remove('hidden');
        flag.value = '1';
        btn.textContent = 'Editar valores';
    } else {
        editor.classList.add('hidden');
        flag.value = '0';
        btn.textContent = 'Personalizar valores';
    }
}

function voltarAoCentral(grupoId) {
    if (!confirm('Voltar a usar os valores do grupo central? As alterações personalizadas serão perdidas.')) return;
    const card = document.querySelector(`.grupo-card[data-grupo-id="${grupoId}"]`);
    card.querySelector('.editor-override').classList.add('hidden');
    card.querySelector('.override-flag').value = '0';
    card.querySelector('.btn-toggle-personalizar').textContent = 'Personalizar valores';
    // Remove "personalizado" badge
    const badge = card.querySelector('span.text-amber-700');
    if (badge && badge.textContent.includes('personalizado')) badge.remove();

    // Reset valores list to central values for next personalize
    const lista = card.querySelector('.valores-lista');
    const centrais = VALORES_CENTRAIS[grupoId] || [];
    lista.innerHTML = '';
    centrais.forEach((v, i) => adicionarLinhaValor(grupoId, i, v.valor, v.preco_adicional));
}

function adicionarLinhaValor(grupoId, idx, valor = '', preco = 0) {
    const card = document.querySelector(`.grupo-card[data-grupo-id="${grupoId}"]`);
    const lista = card.querySelector('.valores-lista');
    const html = `
        <div class="grid grid-cols-12 gap-2 items-center valor-linha">
            <input type="text" name="override_valores[${grupoId}][${idx}][valor]" value="${valor.replace(/"/g, '&quot;')}" placeholder="Valor" class="col-span-7 px-3 py-2 border border-slate-200 bg-white rounded-lg text-sm">
            <div class="col-span-4 flex items-center gap-1">
                <span class="text-slate-500 text-sm">+R$</span>
                <input type="text" name="override_valores[${grupoId}][${idx}][preco_adicional]" value="${String(preco).replace('.', ',')}" placeholder="0,00" class="flex-1 px-2 py-2 border border-slate-200 bg-white rounded-lg text-sm">
            </div>
            <button type="button" onclick="this.closest('.valor-linha').remove()" class="col-span-1 text-red-600 hover:text-red-700 text-xs">remover</button>
        </div>`;
    lista.insertAdjacentHTML('beforeend', html);
}

function adicionarValorOverride(grupoId) {
    const card = document.querySelector(`.grupo-card[data-grupo-id="${grupoId}"]`);
    const linhasExistentes = card.querySelectorAll('.valor-linha').length;
    adicionarLinhaValor(grupoId, linhasExistentes);
}

(function () {
    const nome = document.getElementById('campo-nome-produto');
    const slug = document.getElementById('campo-slug');
    const btn  = document.getElementById('btn-toggle-slug');
    const statusEl = document.getElementById('slug-status-auto');
    if (!nome || !slug || !btn) return;

    function slugify(s) {
        return s.toString().toLowerCase().trim()
            .normalize('NFD').replace(/[̀-ͯ]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    let auto = (slug.value === '' || slug.value === slugify(nome.value));

    function atualizarStatus() {
        if (auto) {
            slug.readOnly = true;
            slug.classList.add('bg-slate-100', 'text-slate-600');
            slug.classList.remove('bg-slate-50', 'text-slate-900');
            btn.textContent = 'editar manualmente';
            statusEl.textContent = 'Sincronizando com o nome.';
        } else {
            slug.readOnly = false;
            slug.classList.remove('bg-slate-100', 'text-slate-600');
            slug.classList.add('bg-slate-50', 'text-slate-900');
            btn.textContent = 'voltar a gerar automaticamente';
            statusEl.textContent = 'Edição manual ativa.';
        }
    }

    nome.addEventListener('input', () => {
        if (auto) slug.value = slugify(nome.value);
    });

    btn.addEventListener('click', () => {
        auto = !auto;
        if (auto) slug.value = slugify(nome.value);
        atualizarStatus();
        if (!auto) slug.focus();
    });

    slug.addEventListener('input', () => {
        // se o usuário começar a digitar, marca como manual
        if (!slug.readOnly) {
            const limpo = slugify(slug.value);
            if (limpo !== slug.value) slug.value = limpo;
        }
    });

    atualizarStatus();
})();
</script>

<?= $this->endSection() ?>
