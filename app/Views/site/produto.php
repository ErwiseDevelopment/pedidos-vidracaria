<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<?php
$dimensoes = \App\Libraries\Carrinho::dimensoesEsperadas($produto['unidade']);
$opcoesUtilizaveis = array_values(array_filter($produto['opcoes'], fn($o) => $o['tipo'] !== 'dimensao'));
$temOpcoes  = !empty($opcoesUtilizaveis);
$temMedidas = !empty($dimensoes);
$passos = [];
if ($temOpcoes)  $passos[] = 'opcoes';
if ($temMedidas) $passos[] = 'medidas';
$passos[] = 'revisao';

$medidasAnterior = session()->getFlashdata('medidas_anterior') ?? [];
$itensCarrinho = (new \App\Libraries\Carrinho())->itens();

// Sugestões de medidas comuns por nome do campo
$sugestoesPorCampo = [
    'largura' => ['0,80', '1,00', '1,20', '1,50', '1,80'],
    'altura'  => ['1,80', '1,90', '2,00', '2,10', '2,20'],
    'lado_b'  => ['0,80', '1,00', '1,20', '1,50', '1,80'],
    'lado_c'  => ['0,80', '1,00', '1,20', '1,50', '1,80'],
];
?>

<div class="max-w-5xl mx-auto px-4 py-10">
    <a href="<?= base_url('catalogo') ?>" class="text-sm text-slate-500 hover:text-slate-900 inline-flex items-center gap-1.5 group">
        <svg class="h-4 w-4 group-hover:-translate-x-0.5 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        Voltar ao catálogo
    </a>

    <div class="grid md:grid-cols-2 gap-10 lg:gap-14 mt-6">
        <div class="md:sticky md:top-24 self-start">
            <div class="aspect-square bg-slate-100 overflow-hidden border border-slate-200">
                <?php if (!empty($produto['imagem'])): ?>
                    <img src="<?= esc(upload_url($produto['imagem'])) ?>" alt="<?= esc($produto['nome']) ?>" decoding="async" fetchpriority="high" class="w-full h-full object-cover">
                <?php endif; ?>
            </div>
            <?php if (!empty($produto['categoria_nome'] ?? null)): ?>
                <div class="text-xs font-semibold text-brand uppercase tracking-[0.2em] mt-6"><?= esc($produto['categoria_nome']) ?></div>
            <?php endif; ?>
            <h1 class="text-2xl md:text-3xl font-semibold mt-2 text-slate-900 leading-tight"><?= esc($produto['nome']) ?></h1>
            <p class="text-slate-600 mt-4 whitespace-pre-line text-sm leading-relaxed"><?= esc($produto['descricao']) ?></p>
        </div>

        <div>
            <?php if (!empty($itensCarrinho)): ?>
                <div class="border border-slate-200 rounded-md p-3 mb-4 flex items-center gap-3 bg-slate-50">
                    <div class="text-sm text-slate-700 flex-1">
                        <span class="font-medium"><?= count($itensCarrinho) ?></span> <?= count($itensCarrinho) === 1 ? 'item' : 'itens' ?> no seu orçamento
                    </div>
                    <a href="<?= base_url('carrinho') ?>" class="text-xs text-slate-700 hover:text-slate-900 underline underline-offset-2 whitespace-nowrap">Ver carrinho</a>
                </div>
            <?php endif; ?>

            <div class="border border-slate-200 rounded-md overflow-hidden">
                <div class="px-5 pt-5 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-1.5">
                        <?php foreach ($passos as $i => $p): ?>
                            <div class="h-1 flex-1 rounded-full bg-slate-200 overflow-hidden">
                                <div class="h-full bg-slate-900 transition-all duration-300 progress-fill" data-step="<?= $i ?>" style="width: <?= $i === 0 ? '100' : '0' ?>%"></div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="flex items-center justify-between mt-2 text-xs text-slate-500">
                        <span id="passo-rotulo">Passo 1 de <?= count($passos) ?></span>
                        <span id="passo-titulo" class="font-medium text-slate-700"></span>
                    </div>
                </div>

                <form method="post" action="<?= base_url('carrinho/adicionar/' . $produto['id']) ?>" id="form-produto">
                    <?= csrf_field() ?>
                    <input type="hidden" name="continuar" id="continuar-flag" value="0">

                    <?php $idxPasso = 0; ?>

                    <?php if ($temOpcoes): ?>
                        <div class="passo p-5 space-y-5" data-passo="<?= $idxPasso++ ?>" data-titulo="Configurações">
                            <div>
                                <h2 class="font-semibold text-slate-900">Escolha as configurações</h2>
                                <p class="text-xs text-slate-500 mt-0.5">Toque para selecionar.</p>
                            </div>

                            <?php foreach ($opcoesUtilizaveis as $op): ?>
                                <?php if ($op['tipo'] === 'select'): ?>
                                    <?php $isCorVidro = stripos($op['nome'], 'cor') !== false || stripos($op['nome'], 'vidro') !== false; ?>
                                    <div class="opcao-grupo" data-rotulo="<?= esc($op['nome']) ?>" data-obrigatorio="<?= $op['obrigatorio'] ? '1' : '0' ?>">
                                        <div class="flex items-center justify-between mb-2">
                                            <label class="text-sm font-medium text-slate-700">
                                                <?= esc($op['nome']) ?> <?php if ($op['obrigatorio']): ?><span class="text-red-500">*</span><?php endif; ?>
                                            </label>
                                        </div>
                                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                                            <?php foreach ($op['valores'] as $v): ?>
                                                <label class="card-opcao border border-slate-200 rounded-md p-2.5 cursor-pointer hover:border-slate-400 has-[:checked]:border-slate-900 has-[:checked]:bg-slate-50 transition flex items-center gap-2.5">
                                                    <input type="radio" name="opcao_<?= $op['id'] ?>" value="<?= $v['id'] ?>"
                                                           data-rotulo="<?= esc($v['valor']) ?>"
                                                           class="opcao-radio h-4 w-4 border-slate-300 text-brand"
                                                           <?= $op['obrigatorio'] ? 'data-obrigatorio="1"' : '' ?>>
                                                    <?php if ($isCorVidro): ?>
                                                        <span class="swatch-cor flex-shrink-0 h-6 w-6 rounded-full border border-slate-200 shadow-inner"
                                                              data-valor="<?= esc(strtolower($v['valor'])) ?>"></span>
                                                    <?php endif; ?>
                                                    <span class="block text-sm font-medium text-slate-900 leading-tight flex-1"><?= esc($v['valor']) ?></span>
                                                </label>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php elseif ($op['tipo'] === 'numero'): ?>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1.5">
                                            <?= esc($op['nome']) ?> <?php if ($op['obrigatorio']): ?><span class="text-red-500">*</span><?php endif; ?>
                                        </label>
                                        <input type="number" step="0.01" name="opcao_<?= $op['id'] ?>" data-rotulo="<?= esc($op['nome']) ?>"
                                               class="opcao w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:border-slate-900"
                                               <?= $op['obrigatorio'] ? 'required' : '' ?>>
                                    </div>
                                <?php else: ?>
                                    <div>
                                        <label class="block text-sm font-medium text-slate-700 mb-1.5">
                                            <?= esc($op['nome']) ?> <?php if ($op['obrigatorio']): ?><span class="text-red-500">*</span><?php endif; ?>
                                        </label>
                                        <input type="text" name="opcao_<?= $op['id'] ?>" data-rotulo="<?= esc($op['nome']) ?>"
                                               class="opcao w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:border-slate-900"
                                               <?= $op['obrigatorio'] ? 'required' : '' ?>>
                                    </div>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($temMedidas): ?>
                        <div class="passo p-5 space-y-4" data-passo="<?= $idxPasso++ ?>" data-titulo="Medidas">
                            <h2 class="font-semibold text-slate-900">Informe as medidas</h2>

                            <div class="text-sm text-slate-600 border-l-2 border-slate-300 pl-3 py-1">
                                Medidas em <strong>metros</strong>, não centímetros. Exemplo: 1,20m e não 120.
                            </div>

                            <?php if ($produto['unidade'] === 'm2_l'): ?>
                                <div class="text-sm text-slate-600 border-l-2 border-slate-300 pl-3 py-1">
                                    <strong>Box em L:</strong> Lado A + Lado B são as duas paredes de vidro. Altura é a mesma para ambos.
                                </div>
                            <?php elseif ($produto['unidade'] === 'm2_u'): ?>
                                <div class="text-sm text-slate-600 border-l-2 border-slate-300 pl-3 py-1">
                                    <strong>Box em U:</strong> Lados A, B e C são as três paredes de vidro. Altura é a mesma para todas.
                                </div>
                            <?php endif; ?>

                            <?php if (!empty($medidasAnterior)): ?>
                                <div class="text-sm text-slate-600 border-l-2 border-emerald-400 pl-3 py-1">
                                    Medidas pré-preenchidas da variação anterior. Ajuste se for diferente ou avance direto.
                                </div>
                            <?php endif; ?>

                            <div class="grid grid-cols-2 gap-3">
                                <?php foreach ($dimensoes as $d):
                                    $valorPreenchido = $medidasAnterior[$d['nome']] ?? '';
                                    $sugestoes = $sugestoesPorCampo[$d['nome']] ?? [];
                                ?>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-600 mb-1.5"><?= esc($d['rotulo']) ?> *</label>
                                        <div class="relative">
                                            <input type="number" step="0.01" min="0.01" max="50"
                                                   name="<?= esc($d['nome']) ?>"
                                                   id="campo-<?= esc($d['nome']) ?>"
                                                   data-rotulo="<?= esc($d['rotulo']) ?>"
                                                   value="<?= esc($valorPreenchido) ?>"
                                                   placeholder="1,20"
                                                   class="medida w-full pl-3 pr-10 py-2 border border-slate-300 rounded-md focus:outline-none focus:border-slate-900"
                                                   required>
                                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-sm text-slate-500 font-medium pointer-events-none">m</span>
                                        </div>
                                        <?php if (!empty($sugestoes)): ?>
                                            <div class="flex flex-wrap gap-1 mt-1.5">
                                                <?php foreach ($sugestoes as $s): ?>
                                                    <button type="button" data-sugestao="<?= esc($s) ?>" data-target="campo-<?= esc($d['nome']) ?>"
                                                            class="btn-sugestao text-xs px-2 py-1 border border-slate-200 bg-white rounded hover:bg-slate-100 hover:border-slate-400 transition">
                                                        <?= esc($s) ?>m
                                                    </button>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div id="aviso-medida-grande" class="hidden text-sm text-red-700 border-l-2 border-red-400 pl-3 py-1">
                                <strong>Atenção:</strong> você informou um valor maior que 10m. Confira se está em metros e não centímetros.
                            </div>
                        </div>
                    <?php endif; ?>

                    <div class="passo p-5 space-y-4" data-passo="<?= $idxPasso ?>" data-titulo="Revisão">
                        <h2 class="font-semibold text-slate-900">Revise antes de adicionar</h2>

                        <div class="border border-slate-200 rounded-md p-4">
                            <div class="font-medium text-slate-900 mb-2"><?= esc($produto['nome']) ?></div>
                            <dl id="resumo-revisao" class="text-sm space-y-1.5"></dl>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">Quantidade</label>
                            <div class="flex items-center gap-2">
                                <button type="button" onclick="ajustarQtd(-1)" class="h-9 w-9 rounded-md border border-slate-300 hover:bg-slate-50 font-semibold">−</button>
                                <input type="number" id="quantidade" name="quantidade" value="1" min="1"
                                       class="w-20 text-center px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:border-slate-900">
                                <button type="button" onclick="ajustarQtd(1)" class="h-9 w-9 rounded-md border border-slate-300 hover:bg-slate-50 font-semibold">+</button>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">
                                Observações sobre este item
                                <span class="text-xs text-slate-400 font-normal">(opcional)</span>
                            </label>
                            <textarea name="observacoes_item" rows="3" placeholder="Detalhes que ajudam no orçamento (ex: tem cano atrás, parede com curva, prazo desejado…)"
                                      class="w-full px-3 py-2 border border-slate-300 rounded-md focus:outline-none focus:border-slate-900 text-sm"></textarea>
                        </div>

                        <p class="text-sm text-slate-500">
                            Após adicionar, nossa equipe envia o valor final em até 24h.
                        </p>

                        <div class="hidden border-t border-slate-200 pt-4 text-sm text-slate-600" id="painel-comparar">
                            <strong class="text-slate-900">Quer comparar configurações?</strong>
                            Adicione este item agora e configure outra variação deste mesmo produto. Todos vão pro mesmo orçamento.
                        </div>
                    </div>

                    <div class="px-5 py-4 border-t border-slate-100 flex flex-wrap items-center gap-2">
                        <button type="button" id="btn-voltar" onclick="passoAnterior()"
                                class="px-4 py-2 rounded border border-slate-200 hover:bg-slate-50 text-sm font-medium hidden">
                            ← Voltar
                        </button>
                        <span class="flex-1 hidden sm:block"></span>
                        <button type="button" id="btn-proximo" onclick="proximoPasso()"
                                class="bg-slate-900 hover:bg-slate-800 text-white font-medium px-5 py-2 rounded inline-flex items-center gap-2 text-sm">
                            Próximo
                        </button>
                        <div id="botoes-finais" class="hidden flex flex-col w-full sm:w-auto sm:ml-auto gap-2">
                            <button type="submit"
                                    class="bg-slate-900 hover:bg-slate-800 text-white font-medium px-5 py-2.5 rounded inline-flex items-center justify-center gap-2 text-sm">
                                Adicionar ao orçamento
                            </button>
                            <button type="submit" onclick="document.getElementById('continuar-flag').value='1'"
                                    class="bg-white border border-slate-300 text-slate-700 font-medium px-5 py-2 rounded hover:bg-slate-50 inline-flex items-center justify-center gap-2 text-sm">
                                Adicionar e configurar outra variação
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function() {
    const passos = Array.from(document.querySelectorAll('.passo'));
    const total = passos.length;
    let atual = 0;

    // === Swatches de cor ===
    const CORES = {
        'incolor': 'background: linear-gradient(135deg, #f3f4f6, #e5e7eb); opacity: 0.7',
        'fume':    'background: #4a4a4a',
        'fumê':    'background: #4a4a4a',
        'verde':   'background: #2d5a3d',
        'bronze':  'background: #8b5a2b',
        'reflexivo': 'background: linear-gradient(135deg, #c0c0c0, #909090, #c0c0c0)',
        'jateado': 'background: #e8e8e8; opacity: 0.6',
        'preto':   'background: #1a1a1a',
        'branco':  'background: #ffffff; border: 1px solid #d1d5db',
    };
    document.querySelectorAll('.swatch-cor').forEach(s => {
        const valor = (s.dataset.valor || '').toLowerCase();
        const chave = Object.keys(CORES).find(k => valor.includes(k));
        if (chave) s.setAttribute('style', CORES[chave]);
        else s.style.background = '#cbd5e1';
    });

    function mostrar(idx) {
        passos.forEach((p, i) => p.classList.toggle('hidden', i !== idx));
        document.querySelectorAll('.progress-fill').forEach((f, i) => {
            f.style.width = i <= idx ? '100%' : '0%';
        });
        document.getElementById('passo-rotulo').textContent = `Passo ${idx + 1} de ${total}`;
        document.getElementById('passo-titulo').textContent = passos[idx].dataset.titulo;
        document.getElementById('btn-voltar').classList.toggle('hidden', idx === 0);
        document.getElementById('btn-proximo').classList.toggle('hidden', idx === total - 1);
        document.getElementById('botoes-finais').classList.toggle('hidden', idx !== total - 1);
        document.getElementById('painel-comparar')?.classList.toggle('hidden', idx !== total - 1);
        if (idx === total - 1) preencherResumo();
        passos[idx].scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function validarPasso(idx) {
        const passo = passos[idx];
        let ok = true;

        passo.querySelectorAll('.opcao-grupo[data-obrigatorio="1"]').forEach(grupo => {
            const marcado = grupo.querySelector('input.opcao-radio:checked');
            grupo.classList.toggle('grupo-erro', !marcado);
            if (!marcado) ok = false;
        });

        const inputsRequired = passo.querySelectorAll('input[required], select[required], textarea[required]');
        for (const inp of inputsRequired) {
            inp.classList.remove('border-red-400', 'ring-2', 'ring-red-200');
            if (!inp.value || inp.value === '') {
                inp.classList.add('border-red-400', 'ring-2', 'ring-red-200');
                if (ok) inp.focus();
                ok = false;
            }
        }

        if (!ok) {
            const primeiro = passo.querySelector('.grupo-erro, .border-red-400');
            primeiro?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
        return ok;
    }

    window.proximoPasso = function() {
        if (!validarPasso(atual)) return;
        if (atual < total - 1) { atual++; mostrar(atual); }
    };
    window.passoAnterior = function() {
        if (atual > 0) { atual--; mostrar(atual); }
    };
    window.ajustarQtd = function(d) {
        const q = document.getElementById('quantidade');
        const novo = Math.max(1, (parseInt(q.value) || 1) + d);
        q.value = novo;
    };

    function preencherResumo() {
        const lista = document.getElementById('resumo-revisao');
        const linhas = [];

        document.querySelectorAll('.opcao-grupo').forEach(grupo => {
            const rotulo = grupo.dataset.rotulo;
            const escolhido = grupo.querySelector('input.opcao-radio:checked');
            if (escolhido) linhas.push([rotulo, escolhido.dataset.rotulo]);
        });

        document.querySelectorAll('.opcao').forEach(el => {
            const rotulo = el.dataset.rotulo;
            const valor = el.value;
            if (valor) linhas.push([rotulo, valor]);
        });

        const medidas = Array.from(document.querySelectorAll('.medida'));
        if (medidas.length) {
            const partes = medidas.filter(m => m.value).map(m => `${m.dataset.rotulo}: ${m.value}m`);
            if (partes.length) linhas.push(['Medidas', partes.join(' · ')]);
        }

        lista.innerHTML = linhas.length === 0
            ? '<dd class="text-slate-400 italic">Sem configurações.</dd>'
            : linhas.map(([k, v]) => `
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">${k}</dt>
                    <dd class="font-medium text-slate-900 text-right">${v}</dd>
                </div>`).join('');
    }

    // Limpa estado de erro quando o cliente faz uma escolha
    document.querySelectorAll('.opcao-grupo').forEach(grupo => {
        grupo.querySelectorAll('input.opcao-radio').forEach(i => {
            i.addEventListener('change', () => grupo.classList.remove('grupo-erro'));
        });
    });

    // === Botões de sugestão de medidas ===
    document.querySelectorAll('.btn-sugestao').forEach(btn => {
        btn.addEventListener('click', () => {
            const alvo = document.getElementById(btn.dataset.target);
            if (!alvo) return;
            alvo.value = btn.dataset.sugestao.replace(',', '.');
            alvo.dispatchEvent(new Event('input', { bubbles: true }));
            alvo.focus();
        });
    });

    // === Aviso de medida grande (provavelmente em cm) ===
    const aviso = document.getElementById('aviso-medida-grande');
    document.querySelectorAll('.medida').forEach(m => {
        m.addEventListener('input', () => {
            const valor = parseFloat(m.value.replace(',', '.'));
            const algumGrande = Array.from(document.querySelectorAll('.medida')).some(x => {
                const v = parseFloat(x.value.replace(',', '.'));
                return !isNaN(v) && v > 10;
            });
            aviso?.classList.toggle('hidden', !algumGrande);
        });
    });

    mostrar(0);
})();
</script>

<style>
    .grupo-erro .card-opcao { border-color: #ef4444; }
    .grupo-erro::after { content: 'Selecione uma opção'; display: block; color: #dc2626; font-size: 0.75rem; margin-top: 0.4rem; }
</style>

<?= $this->endSection() ?>
