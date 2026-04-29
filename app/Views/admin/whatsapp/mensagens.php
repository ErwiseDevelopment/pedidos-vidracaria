<?= $this->extend('layout/admin') ?>
<?= $this->section('conteudo') ?>

<a href="<?= base_url('admin/whatsapp') ?>" class="text-sm text-slate-500 hover:text-brand mb-4 inline-flex items-center gap-1">
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
    Voltar para WhatsApp
</a>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-1.5 mb-4 inline-flex gap-1">
    <a href="<?= base_url('admin/whatsapp/mensagens?aba=cliente') ?>" class="px-4 py-2 rounded-lg text-sm font-medium inline-flex items-center gap-2 <?= $aba === 'cliente' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
        Para clientes
        <span class="text-xs px-1.5 py-0.5 rounded-full <?= $aba === 'cliente' ? 'bg-white/20' : 'bg-slate-100' ?>"><?= (int) $totais['cliente'] ?></span>
    </a>
    <a href="<?= base_url('admin/whatsapp/mensagens?aba=admin') ?>" class="px-4 py-2 rounded-lg text-sm font-medium inline-flex items-center gap-2 <?= $aba === 'admin' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' ?>">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
        Notificações internas
        <span class="text-xs px-1.5 py-0.5 rounded-full <?= $aba === 'admin' ? 'bg-white/20' : 'bg-slate-100' ?>"><?= (int) $totais['admin'] ?></span>
    </a>
</div>

<p class="text-sm text-slate-500 mb-4">
    <?php if ($aba === 'cliente'): ?>
        Mensagens enviadas aos clientes (orçamentos, visitas, pedidos).
    <?php else: ?>
        Notificações internas para os usuários da vidraçaria (novos pedidos, contas vencendo, etc.).
    <?php endif; ?>
    Últimas 200.
</p>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-slate-600 text-left text-xs font-semibold uppercase tracking-wider">
            <tr>
                <th class="px-5 py-3.5">Quando</th>
                <th class="px-5 py-3.5">Para</th>
                <th class="px-5 py-3.5">Mensagem</th>
                <th class="px-5 py-3.5">Origem</th>
                <th class="px-5 py-3.5">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            <?php if (empty($mensagens)): ?>
                <tr><td colspan="5" class="py-12 text-center text-slate-500">Nenhuma mensagem registrada ainda.</td></tr>
            <?php else: foreach ($mensagens as $m): ?>
                <tr class="hover:bg-slate-50">
                    <td class="px-5 py-3 text-xs text-slate-600 whitespace-nowrap"><?= esc(date('d/m/Y H:i', strtotime($m['created_at']))) ?></td>
                    <td class="px-5 py-3">
                        <div class="font-medium text-slate-900"><?= esc($m['destinatario_nome'] ?? $m['destinatario']) ?></div>
                        <div class="text-xs text-slate-500 font-mono"><?= esc($m['destinatario']) ?></div>
                    </td>
                    <td class="px-5 py-3">
                        <div class="text-slate-700 line-clamp-2 max-w-md whitespace-pre-line"><?= esc(mb_substr($m['texto'], 0, 200)) ?><?= mb_strlen($m['texto']) > 200 ? '…' : '' ?></div>
                        <?php if (!empty($m['gatilho'])): ?>
                            <div class="text-xs text-slate-400 mt-1">Gatilho: <?= esc($m['gatilho']) ?></div>
                        <?php endif; ?>
                    </td>
                    <td class="px-5 py-3 text-xs">
                        <span class="<?= $m['origem'] === 'manual' ? 'text-slate-700' : 'text-sky-700' ?>"><?= esc($m['origem']) ?></span>
                    </td>
                    <td class="px-5 py-3">
                        <?php if ($m['status'] === 'enviada'): ?>
                            <span class="inline-flex items-center gap-1 text-xs font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">✓ Enviada</span>
                        <?php elseif ($m['status'] === 'erro'): ?>
                            <span class="inline-flex items-center gap-1 text-xs font-medium text-red-700 bg-red-50 px-2 py-0.5 rounded-full" title="<?= esc(mb_substr((string) $m['resposta_api'], 0, 200)) ?>">✗ Erro</span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1 text-xs font-medium text-amber-700 bg-amber-50 px-2 py-0.5 rounded-full">… Fila</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>
