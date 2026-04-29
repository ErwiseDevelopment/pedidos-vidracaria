<?= $this->extend('layout/site') ?>
<?= $this->section('conteudo') ?>

<div class="max-w-6xl mx-auto px-4 py-12 md:py-16">
    <div class="border-b border-slate-200 pb-8 mb-10">
        <div class="text-xs font-semibold text-brand uppercase tracking-[0.2em] mb-3">
            <?= $categoriaAtiva ? 'Categoria' : ($busca ? 'Busca' : 'Catálogo') ?>
        </div>
        <h1 class="text-3xl md:text-5xl font-semibold text-slate-900 tracking-tight">
            <?= $categoriaAtiva ? esc($categoriaAtiva['nome']) : ($busca ? '"' . esc($busca) . '"' : 'Catálogo completo') ?>
        </h1>
        <p class="text-slate-600 mt-3 max-w-2xl">
            <?php if ($categoriaAtiva): ?>
                Solicite orçamento dos produtos abaixo. Cor, espessura e medidas são configuráveis no detalhe de cada item.
            <?php elseif ($busca): ?>
                <?= count($produtos) ?> produto<?= count($produtos) === 1 ? '' : 's' ?> encontrado<?= count($produtos) === 1 ? '' : 's' ?>.
            <?php else: ?>
                Todos os produtos disponíveis. Filtre por categoria ao lado para encontrar mais rápido.
            <?php endif; ?>
        </p>
    </div>

    <div class="grid md:grid-cols-[220px_1fr] gap-12">
        <aside class="md:sticky md:top-24 self-start">
            <div class="text-xs font-semibold text-slate-500 uppercase tracking-widest mb-4">Categorias</div>
            <ul class="space-y-1 text-sm border-l border-slate-200">
                <li>
                    <a href="<?= base_url('catalogo') ?>" class="block py-1.5 pl-4 -ml-px border-l-2 transition <?= !$categoriaAtiva && !$busca ? 'border-brand text-slate-900 font-semibold' : 'border-transparent text-slate-600 hover:text-slate-900 hover:border-slate-400' ?>">
                        Todos
                    </a>
                </li>
                <?php foreach ($categorias as $c): ?>
                    <li>
                        <a href="<?= base_url('catalogo?categoria=' . urlencode($c['slug'])) ?>"
                           class="block py-1.5 pl-4 -ml-px border-l-2 transition <?= $categoriaAtiva && $categoriaAtiva['id'] === $c['id'] ? 'border-brand text-slate-900 font-semibold' : 'border-transparent text-slate-600 hover:text-slate-900 hover:border-slate-400' ?>">
                            <?= esc($c['nome']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

            <form method="get" class="mt-10">
                <label class="block text-xs font-semibold text-slate-500 uppercase tracking-widest mb-2">Buscar</label>
                <div class="relative">
                    <input type="text" name="q" value="<?= esc($busca) ?>" placeholder="Nome do produto" class="w-full pl-3 pr-9 py-2 border border-slate-300 rounded-md text-sm focus:outline-none focus:border-slate-900">
                    <button class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700" aria-label="Buscar">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </button>
                </div>
            </form>
        </aside>

        <div>
            <?php if (empty($produtos)): ?>
                <div class="border border-slate-200 rounded-md p-16 text-center">
                    <div class="text-slate-400 mb-3">
                        <svg class="h-12 w-12 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    </div>
                    <div class="text-slate-700 font-medium">Nenhum produto encontrado</div>
                    <a href="<?= base_url('catalogo') ?>" class="text-sm text-brand hover:underline mt-2 inline-block">Ver todos os produtos</a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-12">
                    <?php foreach ($produtos as $p): ?>
                        <a href="<?= base_url('produto/' . $p['slug']) ?>" class="group block">
                            <div class="aspect-[4/5] bg-slate-100 mb-4 overflow-hidden border border-slate-200">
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
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
