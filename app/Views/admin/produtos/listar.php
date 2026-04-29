<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-slate-500">Catálogo de produtos exibido no site público.</p>
    <a href="<?= base_url('admin/produtos/modelos') ?>" class="btn-brand inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold shadow-sm transition">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Novo produto
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-left text-xs font-semibold uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3.5">Produto</th>
                    <th class="px-5 py-3.5">Categoria</th>
                    <th class="px-5 py-3.5">Preço base</th>
                    <th class="px-5 py-3.5">Unidade</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            <?php if (empty($produtos)): ?>
                <tr><td colspan="6" class="py-16 text-center">
                    <div class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 mb-3">
                        <svg class="h-8 w-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                    </div>
                    <p class="text-slate-500 font-medium">Nenhum produto cadastrado</p>
                    <p class="text-xs text-slate-400 mt-1">Comece adicionando o primeiro item ao catálogo.</p>
                </td></tr>
            <?php else: foreach ($produtos as $p): ?>
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <?php if (!empty($p['imagem'])): ?>
                                <img src="<?= esc(upload_url($p['imagem'])) ?>" class="h-12 w-12 object-cover rounded-lg border border-slate-100">
                            <?php else: ?>
                                <div class="h-12 w-12 rounded-lg bg-gradient-to-br from-slate-100 to-slate-200 flex items-center justify-center">
                                    <svg class="h-5 w-5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                </div>
                            <?php endif; ?>
                            <div>
                                <div class="font-medium text-slate-900"><?= esc($p['nome']) ?></div>
                                <?php if ($p['destaque']): ?>
                                    <span class="inline-flex items-center gap-1 text-xs text-amber-600 font-medium">
                                        <svg class="h-3 w-3" fill="currentColor" viewBox="0 0 24 24"><path d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.562.562 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.562.562 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/></svg>
                                        Destaque
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-slate-600"><?= esc($categorias[$p['categoria_id']] ?? '—') ?></td>
                    <td class="px-5 py-3 font-medium"><?= moeda($p['preco_base']) ?></td>
                    <td class="px-5 py-3"><span class="text-xs uppercase font-semibold text-slate-500"><?= esc($p['unidade']) ?></span></td>
                    <td class="px-5 py-3">
                        <?php if ($p['situacao']): ?>
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Ativo
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">
                                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>
                                Inativo
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-3 text-right whitespace-nowrap">
                        <a href="<?= base_url('admin/produtos/editar/' . $p['id']) ?>" class="text-brand hover:underline font-medium text-sm">Editar</a>
                        <form method="post" action="<?= base_url('admin/produtos/excluir/' . $p['id']) ?>" class="inline" onsubmit="return confirm('Excluir este produto?')">
                            <?= csrf_field() ?>
                            <button class="text-red-600 hover:underline ml-3 font-medium text-sm">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
