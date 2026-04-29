<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-slate-500">Grupos centralizados de opções (cor do vidro, perfil, espessura…). Editar aqui reflete em todos os produtos vinculados.</p>
    <a href="<?= base_url('admin/grupos-opcoes/criar') ?>" class="btn-brand inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold shadow-sm">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Novo grupo
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-left text-xs font-semibold uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3.5">Nome</th>
                    <th class="px-5 py-3.5">Chave</th>
                    <th class="px-5 py-3.5">Valores</th>
                    <th class="px-5 py-3.5">Vinculado a</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            <?php if (empty($grupos)): ?>
                <tr><td colspan="6" class="py-12 text-center text-slate-500">Nenhum grupo cadastrado.</td></tr>
            <?php else: foreach ($grupos as $g): ?>
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-5 py-3">
                        <div class="font-medium text-slate-900"><?= esc($g['nome']) ?></div>
                        <?php if (!empty($g['descricao'])): ?>
                            <div class="text-xs text-slate-500"><?= esc($g['descricao']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-3"><span class="font-mono text-xs text-slate-500"><?= esc($g['chave']) ?></span></td>
                    <td class="px-5 py-3"><span class="inline-flex items-center px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs font-medium"><?= (int) $g['qtd_valores'] ?> valores</span></td>
                    <td class="px-5 py-3">
                        <?php if ($g['qtd_produtos'] > 0): ?>
                            <span class="inline-flex items-center px-2 py-0.5 rounded bg-sky-50 text-sky-700 text-xs font-medium"><?= (int) $g['qtd_produtos'] ?> produto(s)</span>
                        <?php else: ?>
                            <span class="text-xs text-slate-400">não usado</span>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-3">
                        <?php if ($g['situacao']): ?>
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Ativo
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 bg-slate-100 px-2.5 py-1 rounded-full">
                                <span class="h-1.5 w-1.5 rounded-full bg-slate-400"></span>Inativo
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-3 text-right whitespace-nowrap">
                        <a href="<?= base_url('admin/grupos-opcoes/editar/' . $g['id']) ?>" class="text-brand hover:underline font-medium text-sm">Editar</a>
                        <form method="post" action="<?= base_url('admin/grupos-opcoes/excluir/' . $g['id']) ?>" class="inline" onsubmit="return confirm('Excluir este grupo?')">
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
