<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-slate-500">Administradores com acesso ao painel.</p>
    <a href="<?= base_url('admin/usuarios/criar') ?>" class="btn-brand inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold shadow-sm">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Novo usuário
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-left text-xs font-semibold uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3.5">Usuário</th>
                    <th class="px-5 py-3.5">E-mail</th>
                    <th class="px-5 py-3.5">Tipo</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-right">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            <?php if (empty($usuarios)): ?>
                <tr><td colspan="5" class="py-12 text-center text-slate-500">Nenhum usuário.</td></tr>
            <?php else: foreach ($usuarios as $u): ?>
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2.5">
                            <div class="h-9 w-9 rounded-full bg-gradient-to-br from-slate-700 to-slate-900 text-white flex items-center justify-center font-semibold text-sm flex-shrink-0">
                                <?= esc(mb_substr($u['nome'], 0, 1)) ?>
                            </div>
                            <span class="font-medium text-slate-900"><?= esc($u['nome']) ?></span>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-slate-600"><?= esc($u['email']) ?></td>
                    <td class="px-5 py-3">
                        <?php $tipoU = $u['tipo'] ?? 'admin'; ?>
                        <?php if ($tipoU === 'admin'): ?>
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-violet-700 bg-violet-50 px-2.5 py-1 rounded-full">
                                <span class="h-1.5 w-1.5 rounded-full bg-violet-500"></span>Admin
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-sky-700 bg-sky-50 px-2.5 py-1 rounded-full">
                                <span class="h-1.5 w-1.5 rounded-full bg-sky-500"></span>Vidraceiro
                            </span>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-3">
                        <?php if ($u['situacao']): ?>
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
                        <a href="<?= base_url('admin/usuarios/editar/' . $u['id']) ?>" class="text-brand hover:underline font-medium text-sm">Editar</a>
                        <form method="post" action="<?= base_url('admin/usuarios/excluir/' . $u['id']) ?>" class="inline" onsubmit="return confirm('Excluir este usuário?')">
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
