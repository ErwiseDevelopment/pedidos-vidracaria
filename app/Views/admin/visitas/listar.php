<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<p class="text-sm text-slate-500 mb-6">Solicitações de visita técnica para orçamento presencial.</p>

<?php
$baseQuery = ($apenasMinhas ?? false) ? '&meus=1' : '';
$urlSemStatus = base_url('admin/visitas') . (($apenasMinhas ?? false) ? '?meus=1' : '');
?>
<div class="flex flex-wrap items-center gap-3 mb-4">
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-2 inline-flex flex-wrap gap-1">
        <a href="<?= $urlSemStatus ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium <?= !$statusAtivo ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">Todas</a>
        <?php foreach (['pendente' => 'Pendentes', 'confirmada' => 'Confirmadas', 'realizada' => 'Realizadas', 'cancelada' => 'Canceladas'] as $s => $rotulo): ?>
            <a href="<?= base_url('admin/visitas?status=' . $s . $baseQuery) ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium <?= $statusAtivo === $s ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' ?>"><?= esc($rotulo) ?></a>
        <?php endforeach; ?>
    </div>

    <?php if (is_admin()): ?>
        <?php $statusQuery = $statusAtivo ? '?status=' . $statusAtivo : ''; ?>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-2 inline-flex gap-1">
            <a href="<?= base_url('admin/visitas' . $statusQuery) ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium <?= !($apenasMinhas ?? false) ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">Todos</a>
            <a href="<?= base_url('admin/visitas' . ($statusQuery ? $statusQuery . '&meus=1' : '?meus=1')) ?>" class="px-3 py-1.5 rounded-lg text-sm font-medium <?= ($apenasMinhas ?? false) ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">Minhas</a>
        </div>
    <?php endif; ?>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-600 text-left text-xs font-semibold uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3.5">Código</th>
                    <th class="px-5 py-3.5">Cliente</th>
                    <th class="px-5 py-3.5">Data sugerida</th>
                    <th class="px-5 py-3.5">Cidade</th>
                    <?php if (is_admin()): ?><th class="px-5 py-3.5">Responsável</th><?php endif; ?>
                    <th class="px-5 py-3.5">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
            <?php if (empty($visitas)): ?>
                <tr><td colspan="<?= is_admin() ? 6 : 5 ?>" class="py-12 text-center text-slate-500">Nenhuma visita.</td></tr>
            <?php else:
                $mapaResponsaveis = [];
                foreach ($responsaveis ?? [] as $r) $mapaResponsaveis[$r['id']] = $r['nome'];
                foreach ($visitas as $v): ?>
                <tr class="hover:bg-slate-50 cursor-pointer transition" onclick="location.href='<?= base_url('admin/visitas/' . $v['id']) ?>'">
                    <td class="px-5 py-3 font-medium text-slate-900"><?= esc($v['codigo']) ?></td>
                    <td class="px-5 py-3">
                        <div class="font-medium"><?= esc($v['nome']) ?></div>
                        <div class="text-xs text-slate-400"><?= esc($v['telefone']) ?></div>
                    </td>
                    <td class="px-5 py-3">
                        <?= esc(data_br($v['data_sugerida'])) ?>
                        <div class="text-xs text-slate-500"><?= $v['periodo'] === 'manha' ? 'Manhã' : 'Tarde' ?></div>
                    </td>
                    <td class="px-5 py-3 text-slate-600">
                        <?= esc($v['cidade'] ?? '—') ?><?php if (!empty($v['estado'])): ?>/<?= esc($v['estado']) ?><?php endif; ?>
                    </td>
                    <?php if (is_admin()): ?>
                        <td class="px-5 py-3 text-slate-600 text-xs">
                            <?php if (!empty($v['usuario_id']) && isset($mapaResponsaveis[$v['usuario_id']])): ?>
                                <?= esc($mapaResponsaveis[$v['usuario_id']]) ?>
                            <?php else: ?>
                                <span class="text-amber-600">Não atribuída</span>
                            <?php endif; ?>
                        </td>
                    <?php endif; ?>
                    <td class="px-5 py-3"><?= status_visita_badge($v['status']) ?></td>
                </tr>
            <?php endforeach; endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?= $this->endSection() ?>
