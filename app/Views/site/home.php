<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<?php
$cfg = config_site();
$banner = upload_url($cfg['banner'] ?? null);
$cidades = trim($cfg['area_cidades_atendidas'] ?? '');
$cidadesLista = $cidades ? array_slice(array_filter(array_map('trim', preg_split('/[,;\n]+/', $cidades))), 0, 6) : [];

// Toggles de seções (default = mostrar). Configurável em /admin/configuracoes/home
$secaoOn = fn(string $chave) => ($cfg['home_' . $chave] ?? '1') !== '0';

$temStats = (!empty($cfg['home_stats_anos']) || !empty($cfg['home_stats_obras']) || !empty($cfg['home_stats_clientes'])) && $secaoOn('secao_stats');
$depoimentos = [];
for ($i = 1; $i <= 3; $i++) {
    if (!empty($cfg['home_dep' . $i . '_texto'])) {
        $depoimentos[] = [
            'texto'  => $cfg['home_dep' . $i . '_texto'],
            'autor'  => $cfg['home_dep' . $i . '_autor'] ?? '',
            'cidade' => $cfg['home_dep' . $i . '_cidade'] ?? '',
        ];
    }
}

$iconesCategoria = [
    'portas'        => '<rect x="6" y="3" width="14" height="18" rx="0.5"/><line x1="6" y1="3" x2="6" y2="21"/><circle cx="16.5" cy="12" r="0.5" fill="currentColor"/>',
    'janelas'       => '<rect x="3" y="3" width="18" height="18" rx="0.5"/><line x1="12" y1="3" x2="12" y2="21"/><line x1="3" y1="12" x2="21" y2="12"/>',
    'box-banheiro'  => '<rect x="3" y="3" width="18" height="18" rx="0.5"/><line x1="12" y1="3" x2="12" y2="21"/><line x1="9" y1="12" x2="15" y2="12"/>',
    'box-para-banheiro'  => '<rect x="3" y="3" width="18" height="18" rx="0.5"/><line x1="12" y1="3" x2="12" y2="21"/><line x1="9" y1="12" x2="15" y2="12"/>',
    'espelhos'      => '<rect x="6" y="3" width="12" height="18" rx="0.5"/><path d="M9 7l6 6M9 11l3 3"/>',
    'coberturas'    => '<path d="M3 12 L12 4 L21 12"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="6" y1="12" x2="6" y2="20"/><line x1="18" y1="12" x2="18" y2="20"/>',
    'vidros-temperados' => '<rect x="4" y="3" width="16" height="18" rx="0.5"/><line x1="8" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="16" y2="21"/>',
];

// Conhecimento técnico — tipos de vidro
$tiposVidro = [
    [
        'nome' => 'Temperado',
        'tag' => 'Recomendado',
        'descricao' => 'Passa por aquecimento e resfriamento controlado. Fica 5x mais resistente que o vidro comum e, em caso de quebra, se desfaz em pedaços pequenos sem corte.',
        'aplicacao' => 'Portas, box, divisórias, fachadas',
        'atencao' => 'Não pode ser cortado depois da têmpera — medida tem que estar exata.',
    ],
    [
        'nome' => 'Laminado',
        'tag' => 'Segurança',
        'descricao' => 'Duas placas de vidro com película PVB no meio. Se quebra, os cacos ficam presos na película — não caem.',
        'aplicacao' => 'Coberturas, sacadas, guarda-corpo',
        'atencao' => 'Indicado em qualquer lugar com risco de queda do vidro sobre alguém.',
    ],
    [
        'nome' => 'Comum (cristal)',
        'tag' => 'Econômico',
        'descricao' => 'Vidro recozido sem tratamento extra. Mais barato, porém quebra em lâminas cortantes.',
        'aplicacao' => 'Janelas internas, vitrines, quadros',
        'atencao' => 'Evite onde há trânsito de pessoas ou impacto possível.',
    ],
    [
        'nome' => 'Acidato / Jateado',
        'tag' => 'Privacidade',
        'descricao' => 'Superfície fosca que difunde a luz e oculta a visão. Pode ser temperado ou comum.',
        'aplicacao' => 'Banheiros, divisórias internas, portas',
        'atencao' => 'Marca digital com facilidade — atenção na limpeza com produto neutro.',
    ],
];

// Espessuras
$espessuras = [
    ['mm' => '4mm', 'uso' => 'Quadros, espelhos pequenos, vitrines protegidas'],
    ['mm' => '6mm', 'uso' => 'Janelas residenciais, espelhos médios, divisórias leves'],
    ['mm' => '8mm', 'uso' => 'Padrão de mercado para portas e box de banheiro'],
    ['mm' => '10mm', 'uso' => 'Portas externas, box sem perfil, vãos amplos'],
    ['mm' => '12mm+', 'uso' => 'Fachadas, balaustradas, projetos comerciais'],
];

// FAQ técnico
$faq = [
    [
        'pergunta' => 'Por que pedem medida em metros e não centímetros?',
        'resposta' => 'O cálculo de área (m²) sai direto e o risco de erro cai. "1,20m" é sempre 1,20 metros. "120" pode virar dúvida — é cm ou mm? Em obra, cada confusão dessa custa um vidro a mais.',
    ],
    [
        'pergunta' => 'Vidro temperado pode ser cortado ou furado depois?',
        'resposta' => 'Não. Depois da têmpera, qualquer corte ou furo estilhaça a peça inteira. Por isso medimos duas vezes (cliente + nossa visita) antes de mandar pra fábrica.',
    ],
    [
        'pergunta' => 'Quanto tempo dura um box de banheiro?',
        'resposta' => 'O vidro temperado dura décadas se não receber impacto. As ferragens (roldanas, dobradiças) duram entre 5 e 10 anos com manutenção. Quando der defeito, a gente troca só a peça sem refazer o box.',
    ],
    [
        'pergunta' => 'Box sem perfil é mais frágil?',
        'resposta' => 'Não. Usa vidro de 10mm com ferragens reforçadas em vez do perfil. Visual mais limpo, mesmo nível de segurança.',
    ],
    [
        'pergunta' => 'Preciso mesmo de visita técnica?',
        'resposta' => 'Para janela em vão regular: medida do cliente serve. Para box, porta pivotante e qualquer parede com prumo ou esquadro fora: vamos no local. Cobrar duas vezes pelo mesmo vidro sai mais caro que a visita.',
    ],
    [
        'pergunta' => 'Vidro fumê esquenta menos o ambiente?',
        'resposta' => 'Reduz o calor que entra em fachadas com sol direto, sim. Em ambientes internos sem incidência de sol, é só estética — não tem benefício térmico.',
    ],
];
?>

<section class="relative bg-slate-950 overflow-hidden">
    <?php if ($banner): ?>
        <div class="absolute inset-0">
            <img src="<?= esc($banner) ?>" class="w-full h-full object-cover" alt="" fetchpriority="high">
            <div class="absolute inset-0 bg-gradient-to-r from-slate-950 via-slate-950/85 to-slate-950/40"></div>
        </div>
    <?php endif; ?>

    <div class="relative max-w-6xl mx-auto px-4 py-24 md:py-36 text-white">
        <div class="text-xs font-semibold text-brand uppercase tracking-[0.2em] mb-5">
            <?= esc($cfg['site_slogan'] ?? 'Vidraçaria · Vidros temperados') ?>
        </div>
        <h1 class="text-4xl md:text-6xl lg:text-7xl font-bold leading-[1.05] max-w-4xl tracking-tight">
            <?= esc($cfg['banner_titulo'] ?? 'Vidros, espelhos e box sob medida.') ?>
        </h1>
        <p class="text-lg md:text-xl text-white/80 mt-6 max-w-2xl leading-relaxed">
            <?= esc($cfg['banner_subtitulo'] ?? 'Orçamento online em poucos minutos. Visita técnica gratuita para projetos sob medida.') ?>
        </p>
        <div class="flex flex-wrap gap-3 mt-10">
            <a href="<?= base_url('catalogo') ?>" class="bg-white text-slate-900 px-7 py-3.5 rounded-md font-semibold hover:bg-slate-100 transition inline-flex items-center gap-2 group">
                Ver catálogo
                <svg class="h-4 w-4 group-hover:translate-x-0.5 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
            <a href="<?= base_url('orcamento-presencial') ?>" class="border border-white/30 text-white px-7 py-3.5 rounded-md font-semibold hover:bg-white/10 transition">
                Solicitar visita técnica
            </a>
        </div>

        <?php if (!empty($cidadesLista)): ?>
            <div class="mt-16 pt-8 border-t border-white/15 grid sm:grid-cols-[auto_1fr] gap-x-8 gap-y-2 items-baseline">
                <div class="text-xs uppercase tracking-widest text-white/50">Atendemos em</div>
                <div class="flex flex-wrap gap-x-6 gap-y-2 text-base text-white/90">
                    <?php foreach ($cidadesLista as $c): ?>
                        <span><?= esc($c) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php if ($secaoOn('secao_categorias') && !empty($categorias)): ?>
<section class="max-w-6xl mx-auto px-4 py-24">
    <div class="grid md:grid-cols-[1fr_auto] gap-6 items-end mb-12">
        <div>
            <div class="text-xs font-semibold text-brand uppercase tracking-[0.2em] mb-3">Catálogo</div>
            <h2 class="text-3xl md:text-4xl font-semibold text-slate-900 leading-tight">O que você precisa fazer?</h2>
        </div>
        <a href="<?= base_url('catalogo') ?>" class="text-sm text-slate-700 hover:text-brand inline-flex items-center gap-1.5 group">
            Ver tudo
            <svg class="h-4 w-4 group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach ($categorias as $c):
            $slug = $c['slug'];
            $icone = $iconesCategoria[$slug] ?? null;
            if (!$icone) {
                foreach ($iconesCategoria as $k => $v) {
                    if (str_contains($slug, $k) || str_contains($k, $slug)) { $icone = $v; break; }
                }
            }
            $icone = $icone ?? '<rect x="3" y="3" width="18" height="18" rx="0.5"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="3" y1="15" x2="21" y2="15"/>';
        ?>
            <a href="<?= base_url('catalogo?categoria=' . urlencode($c['slug'])) ?>"
               class="group relative bg-white border border-slate-200 rounded-lg p-7 hover:border-slate-400 hover:shadow-sm transition flex flex-col">
                <svg class="h-12 w-12 text-slate-400 group-hover:text-brand transition mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round">
                    <?= $icone ?>
                </svg>
                <h3 class="text-xl font-semibold text-slate-900 group-hover:text-brand transition"><?= esc($c['nome']) ?></h3>
                <span class="mt-4 text-sm text-slate-500 group-hover:text-brand inline-flex items-center gap-1">
                    Ver produtos
                    <svg class="h-3.5 w-3.5 group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </span>
            </a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php if ($secaoOn('secao_tipos')): ?>
<section class="bg-slate-50 border-y border-slate-200">
    <div class="max-w-6xl mx-auto px-4 py-24">
        <div class="grid md:grid-cols-[1fr_2fr] gap-12 items-end mb-14">
            <div>
                <div class="text-xs font-semibold text-brand uppercase tracking-[0.2em] mb-3">Tipos de vidro</div>
                <h2 class="text-3xl md:text-4xl font-semibold text-slate-900 leading-tight">Cada tipo serve pra uma coisa.</h2>
            </div>
            <p class="text-slate-600 leading-relaxed md:max-w-md md:justify-self-end md:text-right">
                Antes de fechar pedido, vale entender o que diferencia cada vidro. Quem mistura uso pode ter prejuízo na obra.
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-5">
            <?php foreach ($tiposVidro as $t): ?>
                <article class="bg-white border border-slate-200 rounded-lg p-7">
                    <div class="flex items-start justify-between gap-4 mb-4">
                        <h3 class="text-2xl font-semibold text-slate-900"><?= esc($t['nome']) ?></h3>
                        <span class="text-[10px] font-semibold text-brand uppercase tracking-wider border border-current px-2 py-1 rounded whitespace-nowrap"><?= esc($t['tag']) ?></span>
                    </div>
                    <p class="text-slate-700 leading-relaxed"><?= esc($t['descricao']) ?></p>
                    <dl class="mt-6 pt-5 border-t border-slate-100 space-y-3 text-sm">
                        <div class="grid grid-cols-[120px_1fr] gap-3">
                            <dt class="text-slate-500 uppercase text-xs tracking-wider pt-0.5">Aplicação</dt>
                            <dd class="text-slate-800"><?= esc($t['aplicacao']) ?></dd>
                        </div>
                        <div class="grid grid-cols-[120px_1fr] gap-3">
                            <dt class="text-slate-500 uppercase text-xs tracking-wider pt-0.5">Atenção</dt>
                            <dd class="text-slate-800"><?= esc($t['atencao']) ?></dd>
                        </div>
                    </dl>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($secaoOn('secao_espessuras')): ?>
<section class="max-w-6xl mx-auto px-4 py-24">
    <div class="grid md:grid-cols-[1fr_2fr] gap-12 items-start">
        <div class="md:sticky md:top-24">
            <div class="text-xs font-semibold text-brand uppercase tracking-[0.2em] mb-3">Espessuras</div>
            <h2 class="text-3xl md:text-4xl font-semibold text-slate-900 leading-tight">A espessura certa pra cada uso.</h2>
            <p class="text-slate-600 mt-5 leading-relaxed">
                Especificar errado é o erro mais comum em obra. Vidro fino demais quebra com vento; grosso demais é dinheiro jogado fora. Use como referência:
            </p>
        </div>

        <div>
            <div class="border-t border-slate-200">
                <?php foreach ($espessuras as $e): ?>
                    <div class="grid grid-cols-[100px_1fr] gap-6 items-baseline py-5 border-b border-slate-200">
                        <div class="text-2xl font-semibold text-slate-900 font-mono"><?= esc($e['mm']) ?></div>
                        <div class="text-slate-700 leading-relaxed"><?= esc($e['uso']) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($temStats): ?>
<section class="bg-white border-y border-slate-200">
    <div class="max-w-6xl mx-auto px-4 py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 md:gap-4 md:divide-x divide-slate-200">
            <?php if (!empty($cfg['home_stats_anos'])): ?>
                <div class="md:px-6 text-center md:text-left">
                    <div class="text-4xl md:text-5xl font-semibold text-slate-900"><?= esc($cfg['home_stats_anos']) ?> anos</div>
                    <div class="text-sm text-slate-600 mt-1">de experiência no mercado</div>
                </div>
            <?php endif; ?>
            <?php if (!empty($cfg['home_stats_obras'])): ?>
                <div class="md:px-6 text-center md:text-left">
                    <div class="text-4xl md:text-5xl font-semibold text-slate-900"><?= esc($cfg['home_stats_obras']) ?> obras</div>
                    <div class="text-sm text-slate-600 mt-1">entregues e em garantia</div>
                </div>
            <?php endif; ?>
            <?php if (!empty($cfg['home_stats_clientes'])): ?>
                <div class="md:px-6 text-center md:text-left">
                    <div class="text-4xl md:text-5xl font-semibold text-slate-900"><?= esc($cfg['home_stats_clientes']) ?> clientes</div>
                    <div class="text-sm text-slate-600 mt-1">atendidos na região</div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($secaoOn('secao_destaques') && !empty($destaques)): ?>
<section class="bg-slate-50 border-y border-slate-200">
    <div class="max-w-6xl mx-auto px-4 py-20">
        <div class="grid md:grid-cols-[1fr_auto] gap-6 items-end mb-12">
            <div>
                <div class="text-xs font-semibold text-brand uppercase tracking-[0.2em] mb-3">Destaques</div>
                <h2 class="text-3xl md:text-4xl font-semibold text-slate-900 leading-tight">Mais procurados</h2>
            </div>
            <a href="<?= base_url('catalogo') ?>" class="text-sm text-slate-700 hover:text-brand inline-flex items-center gap-1.5 group">
                Ver todo o catálogo
                <svg class="h-4 w-4 group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-x-5 gap-y-10">
            <?php foreach ($destaques as $p): ?>
                <a href="<?= base_url('produto/' . $p['slug']) ?>" class="group block">
                    <div class="aspect-[4/5] bg-white border border-slate-200 mb-4 overflow-hidden">
                        <?php if (!empty($p['imagem'])): ?>
                            <img src="<?= esc(upload_url($p['imagem'])) ?>" alt="<?= esc($p['nome']) ?>" loading="lazy" decoding="async" class="w-full h-full object-cover group-hover:scale-[1.02] transition duration-500">
                        <?php endif; ?>
                    </div>
                    <h3 class="font-semibold text-slate-900 line-clamp-2 leading-snug group-hover:text-brand transition"><?= esc($p['nome']) ?></h3>
                    <div class="text-sm text-slate-500 mt-1.5 inline-flex items-center gap-1 group-hover:text-brand transition">
                        Solicitar orçamento
                        <svg class="h-3 w-3 group-hover:translate-x-1 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($secaoOn('secao_faq')): ?>
<section class="bg-slate-900 text-white">
    <div class="max-w-6xl mx-auto px-4 py-24">
        <div class="grid md:grid-cols-[1fr_2fr] gap-12 items-end mb-14">
            <div>
                <div class="text-xs font-semibold text-brand uppercase tracking-[0.2em] mb-3">Dúvidas frequentes</div>
                <h2 class="text-3xl md:text-4xl font-semibold leading-tight">Perguntas que recebemos toda semana.</h2>
            </div>
            <p class="text-white/70 leading-relaxed md:max-w-md md:justify-self-end md:text-right">
                Antes de fechar pedido, leia rápido. Nada de "fale com o consultor" — respostas diretas de quem instala.
            </p>
        </div>

        <div class="grid md:grid-cols-2 gap-x-10 gap-y-2">
            <?php foreach ($faq as $i => $q): ?>
                <details class="border-b border-slate-800 group py-5" <?= $i < 2 ? 'open' : '' ?>>
                    <summary class="flex items-start justify-between gap-4 cursor-pointer list-none">
                        <h3 class="text-lg font-semibold text-white group-hover:text-brand transition pr-4"><?= esc($q['pergunta']) ?></h3>
                        <span class="text-2xl text-white/40 group-hover:text-brand transition select-none mt-[-4px] group-open:rotate-45 inline-block transition-transform">+</span>
                    </summary>
                    <p class="text-white/70 leading-relaxed mt-3"><?= esc($q['resposta']) ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if ($secaoOn('secao_depoimentos') && !empty($depoimentos)): ?>
<section class="max-w-6xl mx-auto px-4 py-24">
    <div class="text-xs font-semibold text-brand uppercase tracking-[0.2em] mb-3">Depoimentos</div>
    <h2 class="text-3xl md:text-4xl font-semibold text-slate-900 mb-14 max-w-2xl leading-tight">
        O que nossos clientes dizem.
    </h2>

    <div class="grid md:grid-cols-<?= count($depoimentos) ?> gap-10 md:gap-12">
        <?php foreach ($depoimentos as $d): ?>
            <figure class="relative">
                <svg class="h-7 w-7 text-brand mb-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M9.983 3v7.391c0 5.704-3.731 9.57-8.983 10.609l-.995-2.151c2.432-.917 3.995-3.638 3.995-5.849h-4v-10h9.983zm14.017 0v7.391c0 5.704-3.748 9.571-9 10.609l-.996-2.151c2.433-.917 3.996-3.638 3.996-5.849h-3.983v-10h9.983z"/>
                </svg>
                <blockquote class="text-slate-800 leading-relaxed text-base md:text-lg">
                    <?= esc($d['texto']) ?>
                </blockquote>
                <?php if (!empty($d['autor'])): ?>
                    <figcaption class="mt-6 pt-5 border-t border-slate-200 text-sm">
                        <div class="font-semibold text-slate-900"><?= esc($d['autor']) ?></div>
                        <?php if (!empty($d['cidade'])): ?>
                            <div class="text-slate-500 mt-0.5"><?= esc($d['cidade']) ?></div>
                        <?php endif; ?>
                    </figcaption>
                <?php endif; ?>
            </figure>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>

<?php if ($secaoOn('secao_visita')): ?>
<section class="relative bg-slate-900 text-white overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: linear-gradient(<?= esc($cfg['cor_primaria'] ?? '#0ea5e9') ?>22 1px, transparent 1px), linear-gradient(90deg, <?= esc($cfg['cor_primaria'] ?? '#0ea5e9') ?>22 1px, transparent 1px); background-size: 48px 48px;"></div>
    </div>

    <div class="relative max-w-5xl mx-auto px-4 py-20">
        <div class="grid md:grid-cols-[1fr_auto] gap-10 items-center">
            <div>
                <div class="text-xs font-semibold text-brand uppercase tracking-[0.2em] mb-3">Visita técnica</div>
                <h2 class="text-3xl md:text-4xl font-semibold leading-tight">
                    Projeto sob medida ou parede irregular?<br class="hidden md:block">
                    <span class="text-white/70">Vamos até você.</span>
                </h2>
                <p class="text-white/70 mt-5 max-w-xl leading-relaxed">
                    Para casos onde foto e medida do cliente não bastam, marcamos uma visita gratuita. Medimos, conferimos e propomos a melhor solução.
                </p>
            </div>
            <a href="<?= base_url('orcamento-presencial') ?>" class="bg-white text-slate-900 px-7 py-3.5 rounded-md font-semibold hover:bg-slate-100 transition whitespace-nowrap inline-flex items-center gap-2 group">
                Agendar visita
                <svg class="h-4 w-4 group-hover:translate-x-0.5 transition" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<?= $this->endSection() ?>
