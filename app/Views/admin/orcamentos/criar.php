<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<a href="<?= base_url('admin/orcamentos') ?>" class="text-sm text-slate-500 hover:text-brand inline-flex items-center gap-1 mb-4">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Voltar
</a>

<form method="post" action="<?= base_url('admin/orcamentos/salvar') ?>" class="space-y-6">
    <?= csrf_field() ?>
    <input type="hidden" name="cliente_id" id="cliente-id" value="">

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h2 class="font-semibold text-slate-900 mb-1">Cliente</h2>
        <p class="text-sm text-slate-500 mb-4">Pesquise por nome, razão social, fantasia, CPF/CNPJ, e-mail ou telefone. Ou preencha os dados manualmente.</p>

        <div class="relative mb-5" id="busca-wrap">
            <div class="relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </span>
                <input type="text" id="busca-cliente" autocomplete="off"
                       class="w-full pl-11 pr-4 py-3 border border-slate-200 bg-slate-50 rounded-xl ring-brand"
                       placeholder="Buscar cliente cadastrado…">
                <button type="button" id="limpar-busca" class="hidden absolute right-2 top-1/2 -translate-y-1/2 p-1.5 text-slate-400 hover:text-slate-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <div id="resultados-busca" class="hidden absolute left-0 right-0 mt-1 bg-white border border-slate-200 rounded-xl shadow-lg z-10 max-h-72 overflow-y-auto"></div>

            <div id="cliente-selecionado" class="hidden mt-3 bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex items-center gap-3">
                <div class="h-10 w-10 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="font-medium text-emerald-900" id="sel-nome"></div>
                    <div class="text-xs text-emerald-700" id="sel-info"></div>
                </div>
                <button type="button" id="trocar-cliente" class="text-xs text-emerald-700 hover:text-emerald-900 font-medium">Trocar</button>
            </div>
        </div>

        <?= view('partials/campos_cliente', ['prefixo' => 'campo', 'tema' => 'branco']) ?>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div>
                <h2 class="font-semibold text-slate-900">Itens</h2>
                <p class="text-sm text-slate-500">Adicione os produtos com suas configurações.</p>
            </div>
            <button type="button" onclick="adicionarItem()" class="bg-slate-900 text-white inline-flex items-center gap-2 px-4 py-2 rounded-xl text-sm font-semibold">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Adicionar item
            </button>
        </div>

        <div id="itens" class="space-y-4">
            <div class="text-sm text-slate-400 italic py-8 text-center" id="itens-vazio">Nenhum item ainda. Clique em "Adicionar item" acima.</div>
        </div>

        <div class="border-t border-slate-100 mt-6 pt-4 flex items-center justify-between">
            <span class="text-sm text-slate-500">Total estimado</span>
            <span class="text-2xl font-bold text-brand" id="total-geral"><?= moeda(0) ?></span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
        <h2 class="font-semibold text-slate-900">Detalhes do orçamento</h2>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Status inicial</label>
                <select name="status" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand">
                    <option value="pendente">Pendente</option>
                    <option value="respondido">Respondido (cliente vai aprovar/recusar)</option>
                    <option value="aprovado">Aprovado</option>
                    <option value="concluido">Concluído</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Valor final (opcional)</label>
                <input type="text" name="valor_final" placeholder="Deixe vazio para usar o estimado" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand">
                <p class="text-xs text-slate-500 mt-1">Se preencher, sobrescreve o total estimado.</p>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Observações do orçamento</label>
            <textarea name="observacoes" rows="2" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand" placeholder="Observações específicas deste orçamento"></textarea>
        </div>

        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1.5">Mensagem para o cliente (resposta)</label>
            <textarea name="resposta_admin" rows="3" class="w-full px-4 py-2.5 border border-slate-200 bg-slate-50 rounded-xl ring-brand" placeholder="Será exibida ao cliente no detalhe do orçamento"></textarea>
        </div>
    </div>

    <div class="flex gap-2">
        <button class="btn-brand text-white px-6 py-3 rounded-xl font-semibold shadow-sm">Salvar orçamento</button>
        <a href="<?= base_url('admin/orcamentos') ?>" class="px-6 py-3 rounded-xl border border-slate-200 hover:bg-slate-50 font-medium">Cancelar</a>
    </div>
</form>

<script>
const PRODUTOS = <?= json_encode($produtos, JSON_UNESCAPED_UNICODE) ?>;
const CLIENTES = <?= json_encode(array_map(fn($c) => [
    'id'           => $c['id'],
    'nome'         => $c['nome'],
    'tipo_pessoa'  => $c['tipo_pessoa'] ?? 'fisica',
    'documento'    => $c['documento'] ?? '',
    'razao_social' => $c['razao_social'] ?? '',
    'nome_fantasia'=> $c['nome_fantasia'] ?? '',
    'email'        => $c['email'],
    'telefone'     => $c['telefone'] ?? '',
    'cep'          => $c['cep'] ?? '',
    'endereco'     => $c['endereco'] ?? '',
    'numero'       => $c['numero'] ?? '',
    'complemento'  => $c['complemento'] ?? '',
    'bairro'       => $c['bairro'] ?? '',
    'cidade'       => $c['cidade'] ?? '',
    'estado'       => $c['estado'] ?? '',
    'observacoes'  => $c['observacoes'] ?? '',
], $clientes), JSON_UNESCAPED_UNICODE) ?>;
let proxIdx = 0;

function moedaBR(v) { return (Number(v) || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' }); }

// === Busca filtrável de cliente ===
const busca = document.getElementById('busca-cliente');
const resultados = document.getElementById('resultados-busca');
const limparBusca = document.getElementById('limpar-busca');
const selBox = document.getElementById('cliente-selecionado');
const trocar = document.getElementById('trocar-cliente');

function filtrar(termo) {
    termo = termo.toLowerCase().trim();
    if (!termo) return CLIENTES.slice(0, 10);
    return CLIENTES.filter(c =>
        (c.nome || '').toLowerCase().includes(termo)
        || (c.razao_social || '').toLowerCase().includes(termo)
        || (c.nome_fantasia || '').toLowerCase().includes(termo)
        || (c.documento || '').toLowerCase().includes(termo)
        || (c.email || '').toLowerCase().includes(termo)
        || (c.telefone || '').toLowerCase().includes(termo)
    ).slice(0, 20);
}

function renderResultados(lista) {
    if (lista.length === 0) {
        resultados.innerHTML = '<div class="p-4 text-sm text-slate-500 text-center">Nenhum cliente encontrado.</div>';
    } else {
        resultados.innerHTML = lista.map(c => {
            const subtitulo = c.tipo_pessoa === 'juridica'
                ? [c.nome_fantasia, c.razao_social, c.documento].filter(Boolean).join(' · ')
                : [c.documento, c.telefone].filter(Boolean).join(' · ');
            return `
            <button type="button" data-id="${c.id}" class="opt-cliente w-full text-left px-4 py-3 hover:bg-slate-50 border-b border-slate-100 last:border-0">
                <div class="font-medium text-slate-900">${c.nome}</div>
                <div class="text-xs text-slate-500">${subtitulo || c.email}</div>
            </button>`;
        }).join('');
        resultados.querySelectorAll('.opt-cliente').forEach(btn => {
            btn.addEventListener('click', () => selecionarCliente(btn.dataset.id));
        });
    }
    resultados.classList.remove('hidden');
}

function selecionarCliente(id) {
    const c = CLIENTES.find(x => String(x.id) === String(id));
    if (!c) return;
    document.getElementById('cliente-id').value = c.id;

    const set = (campo, val) => { const el = document.getElementById('campo-' + campo); if (el) el.value = val || ''; };
    set('nome', c.nome);
    set('email', c.email);
    set('telefone', c.telefone);
    set('documento', c.documento);
    set('razao_social', c.razao_social);
    set('nome_fantasia', c.nome_fantasia);
    set('cep', c.cep);
    set('endereco', c.endereco);
    set('numero', c.numero);
    set('complemento', c.complemento);
    set('bairro', c.bairro);
    set('cidade', c.cidade);
    set('estado', c.estado);

    const radio = document.querySelector(`input[name="tipo_pessoa"][value="${c.tipo_pessoa || 'fisica'}"]`);
    if (radio) { radio.checked = true; radio.dispatchEvent(new Event('change')); }

    document.getElementById('sel-nome').textContent = c.nome;
    const info = c.tipo_pessoa === 'juridica' && c.razao_social ? c.razao_social : c.email;
    document.getElementById('sel-info').textContent = info + (c.documento ? ' · ' + c.documento : '');

    busca.value = '';
    busca.classList.add('hidden');
    limparBusca.classList.add('hidden');
    resultados.classList.add('hidden');
    selBox.classList.remove('hidden');
}

function deselecionarCliente() {
    document.getElementById('cliente-id').value = '';
    busca.classList.remove('hidden');
    selBox.classList.add('hidden');
    busca.value = '';
    busca.focus();
}

busca.addEventListener('input', e => {
    limparBusca.classList.toggle('hidden', !e.target.value);
    renderResultados(filtrar(e.target.value));
});
busca.addEventListener('focus', () => renderResultados(filtrar(busca.value)));
limparBusca.addEventListener('click', () => { busca.value = ''; busca.focus(); limparBusca.classList.add('hidden'); resultados.classList.add('hidden'); });
trocar.addEventListener('click', deselecionarCliente);
document.addEventListener('click', e => {
    if (!document.getElementById('busca-wrap').contains(e.target)) resultados.classList.add('hidden');
});

// === Itens do orçamento (mesmo de antes) ===
function adicionarItem() {
    const i = proxIdx++;
    const html = `
    <div class="item-bloco border border-slate-200 rounded-xl p-4 bg-slate-50" data-idx="${i}">
        <div class="flex items-start justify-between gap-3 mb-3">
            <div class="flex-1">
                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Produto</label>
                <select name="itens[${i}][produto_id]" class="produto-sel w-full px-3 py-2 border border-slate-200 bg-white rounded-lg" onchange="trocarProduto(this, ${i})">
                    <option value="">— Selecione um produto —</option>
                    ${PRODUTOS.map(p => `<option value="${p.id}">${p.nome} · R$ ${Number(p.preco_base).toFixed(2)}/${p.unidade}</option>`).join('')}
                </select>
            </div>
            <button type="button" onclick="removerItem(${i})" class="mt-5 text-red-600 hover:text-red-700 p-2" title="Remover item">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/></svg>
            </button>
        </div>
        <div class="campos-produto"></div>
    </div>`;
    document.getElementById('itens-vazio')?.remove();
    document.getElementById('itens').insertAdjacentHTML('beforeend', html);
}

function removerItem(i) {
    document.querySelector(`.item-bloco[data-idx="${i}"]`)?.remove();
    if (document.querySelectorAll('.item-bloco').length === 0) {
        document.getElementById('itens').innerHTML = '<div class="text-sm text-slate-400 italic py-8 text-center" id="itens-vazio">Nenhum item ainda. Clique em "Adicionar item" acima.</div>';
    }
    recalcularTotal();
}

const DIMENSOES_POR_UNIDADE = {
    'un':   [],
    'm2':   [{nome:'largura', rotulo:'Largura (m)'}, {nome:'altura', rotulo:'Altura (m)'}],
    'm2_l': [{nome:'largura', rotulo:'Lado A (m)'}, {nome:'lado_b', rotulo:'Lado B (m)'}, {nome:'altura', rotulo:'Altura (m)'}],
    'm2_u': [{nome:'largura', rotulo:'Lado A (m)'}, {nome:'lado_b', rotulo:'Lado B (m)'}, {nome:'lado_c', rotulo:'Lado C (m)'}, {nome:'altura', rotulo:'Altura (m)'}],
    'ml':   [{nome:'largura', rotulo:'Comprimento (m)'}],
};

function trocarProduto(sel, i) {
    const id = sel.value;
    const bloco = sel.closest('.item-bloco');
    const cont = bloco.querySelector('.campos-produto');
    cont.innerHTML = '';
    if (!id) { recalcularTotal(); return; }
    const produto = PRODUTOS.find(p => String(p.id) === String(id));
    if (!produto) return;

    let html = `<input type="hidden" name="itens[${i}][produto_nome]" value="${produto.nome.replace(/"/g, '&quot;')}">`;

    (produto.opcoes || []).forEach(op => {
        if (op.tipo === 'select') {
            const cards = (op.valores || []).map(v => `
                <label class="border-2 border-slate-200 rounded-lg p-2 cursor-pointer hover:border-slate-300 has-[:checked]:border-brand has-[:checked]:bg-brand-soft transition flex items-center gap-2 text-sm">
                    <input type="radio" name="itens[${i}][opcao_${op.id}]" value="${v.id}" data-preco="${v.preco_adicional}" class="opcao-${i} h-4 w-4 border-slate-300 text-brand" ${op.obrigatorio == 1 ? 'required' : ''}>
                    <span class="font-medium">${v.valor}${Number(v.preco_adicional) > 0 ? ' <span class="text-xs text-slate-500">(+R$ ' + Number(v.preco_adicional).toFixed(2) + ')</span>' : ''}</span>
                </label>`).join('');
            html += `<div class="mb-3">
                <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">${op.nome}${op.obrigatorio == 1 ? ' *' : ''}</label>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">${cards}</div>
            </div>`;
        } else if (op.tipo === 'numero') {
            html += `<div class="mb-3"><label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">${op.nome}</label><input type="number" step="0.01" name="itens[${i}][opcao_${op.id}]" class="w-full px-3 py-2 border border-slate-200 bg-white rounded-lg"></div>`;
        } else if (op.tipo === 'texto') {
            html += `<div class="mb-3"><label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">${op.nome}</label><input type="text" name="itens[${i}][opcao_${op.id}]" class="w-full px-3 py-2 border border-slate-200 bg-white rounded-lg"></div>`;
        }
    });

    const dims = DIMENSOES_POR_UNIDADE[produto.unidade] || [];
    if (dims.length > 0) {
        html += `<div class="mb-3"><label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Medidas (em metros) *</label>
            <div class="grid grid-cols-${Math.min(dims.length, 4)} gap-2">
                ${dims.map(d => `
                    <div class="relative">
                        <input type="number" step="0.01" min="0.01" max="50"
                               name="itens[${i}][${d.nome}]"
                               placeholder="1,20"
                               title="${d.rotulo}"
                               class="dim-${i} w-full pl-3 pr-9 py-2 border border-slate-200 bg-white rounded-lg" required>
                        <span class="absolute right-2 top-1/2 -translate-y-1/2 text-xs text-slate-500 font-medium pointer-events-none">m</span>
                        <div class="text-[10px] text-slate-500 mt-0.5">${d.rotulo}</div>
                    </div>
                `).join('')}
            </div>
            <div class="aviso-cm-${i} hidden mt-2 text-xs bg-red-50 border border-red-200 text-red-800 px-3 py-1.5 rounded-lg">⚠ Valor maior que 10m. Confira se está em metros, não centímetros.</div>
        </div>`;
    }

    html += `<div class="grid grid-cols-3 gap-2 mb-3">
        <div><label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Qtd</label>
            <input type="number" step="1" min="1" name="itens[${i}][quantidade]" value="1" class="qtd-${i} w-full px-3 py-2 border border-slate-200 bg-white rounded-lg"></div>
        <div><label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Valor item (manual)</label>
            <input type="text" name="itens[${i}][preco_total_manual]" placeholder="Auto" class="manual-${i} w-full px-3 py-2 border border-slate-200 bg-white rounded-lg"></div>
        <div><label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Desconto item</label>
            <div class="relative">
                <span class="absolute left-2 top-1/2 -translate-y-1/2 text-xs text-slate-400">R$</span>
                <input type="text" name="itens[${i}][desconto_valor]" placeholder="0,00" class="desc-${i} w-full pl-8 pr-2 py-2 border border-slate-200 bg-white rounded-lg">
            </div>
        </div>
    </div>
    <div class="mb-3">
        <label class="block text-xs font-semibold text-slate-600 uppercase tracking-wider mb-1">Observações deste item</label>
        <textarea name="itens[${i}][observacoes]" rows="2" placeholder="Detalhes específicos, prazo, etc." class="w-full px-3 py-2 border border-slate-200 bg-white rounded-lg text-sm"></textarea>
    </div>
    <div class="bg-white border border-slate-100 rounded-lg p-3 flex items-center justify-between gap-3">
        <div class="flex flex-col">
            <span class="text-xs text-slate-500">Calculado: <span data-calc-${i}>R$ 0,00</span></span>
            <span class="text-xs text-emerald-600" data-desc-${i} style="display:none">Após desconto</span>
        </div>
        <span class="font-semibold text-brand text-lg" data-final-${i}>R$ 0,00</span>
    </div>`;
    cont.innerHTML = html;

    bloco.querySelectorAll('input, select').forEach(el => {
        el.addEventListener('input', () => recalcularItem(i));
        el.addEventListener('change', () => recalcularItem(i));
    });
    recalcularItem(i);
}

function recalcularItem(i) {
    const bloco = document.querySelector(`.item-bloco[data-idx="${i}"]`);
    if (!bloco) return;
    const sel = bloco.querySelector('.produto-sel');
    const produto = PRODUTOS.find(p => String(p.id) === String(sel.value));
    if (!produto) return;
    let preco = Number(produto.preco_base);
    bloco.querySelectorAll(`input.opcao-${i}:checked`).forEach(c => {
        if (c.dataset.preco) preco += parseFloat(c.dataset.preco) || 0;
    });
    const qtd = parseFloat(bloco.querySelector(`.qtd-${i}`)?.value) || 1;
    const v = (n) => parseFloat((bloco.querySelector(`input[name="itens[${i}][${n}]"]`)?.value || '').replace(',', '.')) || 0;
    const largura = v('largura'), altura = v('altura'), ladoB = v('lado_b'), ladoC = v('lado_c');

    // Aviso de medida grande (provavelmente cm)
    const aviso = bloco.querySelector(`.aviso-cm-${i}`);
    if (aviso) {
        const algumGrande = [largura, altura, ladoB, ladoC].some(x => x > 10);
        aviso.classList.toggle('hidden', !algumGrande);
    }

    let mult = qtd;
    if (produto.unidade === 'm2'   && largura && altura)                            mult = qtd * largura * altura;
    else if (produto.unidade === 'm2_l' && largura && ladoB && altura)              mult = qtd * (largura + ladoB) * altura;
    else if (produto.unidade === 'm2_u' && largura && ladoB && ladoC && altura)     mult = qtd * (largura + ladoB + ladoC) * altura;
    else if (produto.unidade === 'ml'   && largura)                                 mult = qtd * largura;
    const calc = Math.round(preco * mult * 100) / 100;
    const manual = parseFloat((bloco.querySelector(`.manual-${i}`)?.value || '').replace(',', '.'));
    const baseFinal = !isNaN(manual) && manual > 0 ? manual : calc;
    const desconto = parseFloat((bloco.querySelector(`.desc-${i}`)?.value || '').replace(',', '.')) || 0;
    const final = Math.max(0, baseFinal - desconto);

    bloco.querySelector(`[data-calc-${i}]`).textContent = moedaBR(calc);
    bloco.querySelector(`[data-final-${i}]`).textContent = moedaBR(final);
    const descLabel = bloco.querySelector(`[data-desc-${i}]`);
    if (descLabel) descLabel.style.display = desconto > 0 ? '' : 'none';

    bloco.dataset.total = final;
    recalcularTotal();
}

function recalcularTotal() {
    let t = 0;
    document.querySelectorAll('.item-bloco').forEach(b => { t += parseFloat(b.dataset.total) || 0; });
    document.getElementById('total-geral').textContent = moedaBR(t);
}
</script>

<?= $this->endSection() ?>
