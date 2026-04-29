<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-slate-500">Organize seus produtos por categoria.</p>
    <a href="<?= base_url('admin/categorias/criar') ?>" class="btn-brand inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold shadow-sm">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Nova categoria
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-left text-xs font-semibold uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3.5">Nome</th>
                    <th class="px-5 py-3.5">Slug</th>
                    <th class="px-5 py-3.5">Ordem</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            <?php if (empty($categorias)): ?>
                <tr><td colspan="5" class="py-12 text-center">
                    <p class="text-slate-500">Nenhuma categoria cadastrada.</p>
                </td></tr>
            <?php else: foreach ($categorias as $c): ?>
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-5 py-3 font-medium text-slate-900"><?= esc($c['nome']) ?></td>
                    <td class="px-5 py-3 text-slate-500 font-mono text-xs"><?= esc($c['slug']) ?></td>
                    <td class="px-5 py-3 text-slate-600"><?= (int) $c['ordem'] ?></td>
                    <td class="px-5 py-3">
                        <?php if ($c['situacao']): ?>
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Ativa
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">
                                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>Inativa
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-3 text-right whitespace-nowrap">
                        <a href="<?= base_url('admin/categorias/editar/' . $c['id']) ?>" class="text-brand hover:underline font-medium text-sm">Editar</a>
                        <form method="post" action="<?= base_url('admin/categorias/excluir/' . $c['id']) ?>" class="inline" onsubmit="return confirm('Excluir esta categoria?')">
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
