<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-slate-500">Solicitações recebidas pelo site ou criadas no painel.</p>
    <?php if (is_admin()): ?>
    <a href="<?= base_url('admin/orcamentos/criar') ?>" class="btn-brand inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold shadow-sm">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
        Novo orçamento
    </a>
    <?php endif; ?>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-2 mb-4 inline-flex flex-wrap gap-1">
    <a href="<?= base_url('admin/orcamentos') ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium <?= !$statusAtivo ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">Todos</a>
    <?php foreach ([
        'pendente' => 'Pendentes', 'respondido' => 'Respondidos',
        'aprovado' => 'Aprovados', 'recusado' => 'Recusados',
        'concluido' => 'Concluídos', 'cancelado' => 'Cancelados',
    ] as $s => $rotulo): ?>
        <a href="<?= base_url('admin/orcamentos?status=' . $s) ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium <?= $statusAtivo === $s ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">
            <?= esc($rotulo) ?>
        </a>
    <?php endforeach; ?>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-left text-xs font-semibold uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3.5">Código</th>
                    <th class="px-5 py-3.5">Cliente</th>
                    <th class="px-5 py-3.5">Contato</th>
                    <th class="px-5 py-3.5">Valor</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Data</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            <?php if (empty($orcamentos)): ?>
                <tr><td colspan="6" class="py-16 text-center">
                    <div class="inline-flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 mb-3">
                        <svg class="h-8 w-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    </div>
                    <p class="text-slate-500 font-medium">Nenhum orçamento</p>
                    <p class="text-xs text-slate-400 mt-1">Os pedidos do site vão aparecer aqui.</p>
                </td></tr>
            <?php else: foreach ($orcamentos as $o): ?>
                <tr class="hover:bg-slate-50 cursor-pointer transition" onclick="location.href='<?= base_url('admin/orcamentos/' . $o['id']) ?>'">
                    <td class="px-5 py-3 font-medium text-slate-900"><?= esc($o['codigo']) ?></td>
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2.5">
                            <div class="h-8 w-8 rounded-full bg-gradient-to-br from-slate-700 to-slate-900 text-white flex items-center justify-center font-semibold text-xs flex-shrink-0">
                                <?= esc(mb_substr($o['nome'], 0, 1)) ?>
                            </div>
                            <div class="min-w-0">
                                <div class="font-medium"><?= esc($o['nome']) ?></div>
                                <?php if (!empty($o['documento'])): ?>
                                    <div class="text-xs text-slate-400 font-mono"><?= esc(mascarar_documento($o['documento'])) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-slate-600">
                        <div><?= esc($o['email']) ?></div>
                        <div class="text-xs text-slate-400"><?= esc($o['telefone']) ?></div>
                    </td>
                    <td class="px-5 py-3">
                        <span class="font-semibold"><?= moeda($o['valor_final'] ?? $o['valor_estimado']) ?></span>
                        <?php if ($o['valor_final'] === null): ?>
                            <div class="text-xs text-slate-400">estimado</div>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-3"><?= status_badge($o['status']) ?></td>
                    <td class="px-5 py-3 text-slate-500 text-xs"><?= esc(date('d/m/Y H:i', strtotime($o['created_at']))) ?></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
